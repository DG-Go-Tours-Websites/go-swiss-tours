<?php

namespace App\Console\Commands;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use App\Services\ImageService;
use App\Support\DeadLinks;
use App\Support\Html;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Imports the content copied from goswisstours.com (owner's own site, copied 2026-12-07) from
 * database/seeders/data/source/*: the 38 packages (packages.json), the landing pages (landings/*.php: four tour types and
 * eight special-interest pages) and swiss-content.json (content pages, FAQs, team, testimonials and the 12 blog posts). Photos referenced as
 * "src:YYYY/MM/file" are downloaded once from goswisstours.com/wp-content/uploads (cached in
 * storage/app/source-cache) and stored in the media library; Media.original_name keeps the "src:" reference.
 *
 * Idempotent: rows that already exist are left alone (admin edits survive) unless --refresh is given.
 * Placeholder rows (SAMPLE packages, PLACEHOLDER testimonials and team cards, starter About/Terms/Privacy text)
 * are switched off or replaced.
 */
class SourceImport extends Command
{
    protected $signature = 'source:import
        {--only= : Comma list of parts: packages,landings,pages,faqs,team,testimonials,posts}
        {--slug= : With --only=pages: comma list of page slugs to import (e.g. terms-and-conditions,privacy-policy); the others are left alone}
        {--refresh : Overwrite rows that already exist}
        {--no-images : Do not download photos (rows are imported without them)}';

    protected $description = 'Import the pages, packages, posts, team and reviews copied from goswisstours.com';

    private const SOURCE = 'https://goswisstours.com/wp-content/uploads/';

    private const DATA = 'database/seeders/data/source/';

    /** Source slugs of the three tour-type landing pages => our tour type slug. */
    public const TOUR_LANDINGS = ['selfdrive' => 'self-drive', 'chauffeur-driven' => 'chauffeur-driven', 'coach-tours' => 'coach-tours', 'rail-tours' => 'rail-tours'];

    /** Source pages rendered by our own structured pages (content goes into those, not into a copy). */
    private const SPECIAL = ['about-us' => 'about', 'terms-and-conditions' => 'terms', 'privacy-policy' => 'privacy'];

    /** Source pages that are not copied as content pages (the platform has its own contact page). */

    private const SKIP = ['contact-us'];

    private array $media = [];

    public function __construct(private ImageService $images)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $only = array_filter(explode(',', (string) $this->option('only')));
        $run = fn (string $part) => ! $only || in_array($part, $only, true);

        // one import at a time (the first full run takes a while: ~500 photos are downloaded and encoded)
        $lock = \Illuminate\Support\Facades\Cache::lock('source-import:'.implode(',', $only ?: ['all']), 3 * 3600);
        if (! $lock->get()) {
            $this->warn('An import of these parts is already running.');

            return self::SUCCESS;
        }

        // order matters: landings and pages list packages by slug. The lock is released even if a part fails.
        try {
            $run('packages') && $this->packages();
            $run('landings') && $this->landings();
            $run('pages') && $this->pages();
            $run('faqs') && $this->faqs();
            $run('team') && $this->team();
            $run('testimonials') && $this->testimonials();
            $run('posts') && $this->posts();
        } finally {
            $lock->release();
        }

        return self::SUCCESS;
    }

    // ---------------------------------------------------------------- photos

    /** "src:2026/05/file.webp" -> media path (downloaded and stored once). Anything else is returned unchanged. */
    public function image(?string $ref, string $alt = ''): ?string
    {
        if (! $ref || ! str_starts_with($ref, 'src:')) {
            return $ref;
        }
        if (array_key_exists($ref, $this->media)) {
            return $this->media[$ref];
        }
        if ($m = Media::where('original_name', $ref)->first()) {
            return $this->media[$ref] = $m->path;
        }
        if ($this->option('no-images')) {
            return $this->media[$ref] = null;
        }

        $rel = substr($ref, 4);
        $local = storage_path('app/source-cache/'.$rel);
        if (! is_file($local) || ! filesize($local)) {
            // @mkdir: two imports running side by side can create the same folder at once (crashed the first live import)
            is_dir(dirname($local)) || @mkdir(dirname($local), 0755, true) || is_dir(dirname($local));
            $url = self::SOURCE.implode('/', array_map('rawurlencode', explode('/', $rel)));
            try {
                $res = Http::timeout(90)->withHeaders(['User-Agent' => 'Mozilla/5.0 (GST content import)'])->sink($local)->get($url);
                clearstatcache(true, $local);
                if (! $res->successful() || ! filesize($local)) {
                    @unlink($local);
                    $this->warn("  photo missing on the source ({$res->status()}, ".(int) @filesize($local)." bytes): $rel");

                    return $this->media[$ref] = null;
                }
            } catch (\Throwable $e) {
                @unlink($local);
                $this->warn("  photo download failed: $rel ({$e->getMessage()})");

                return $this->media[$ref] = null;
            }
        }

        try {
            $alt = $alt ?: Str::headline(preg_replace(['/-\d+x\d+$/', '/-scaled$/', '/[-_]\d+$/', '/[-_][a-f0-9]{13}$/'], '', pathinfo($rel, PATHINFO_FILENAME)));
            $m = $this->images->store($local, Str::limit($alt, 250, ''), $ref);
        } catch (\Throwable $e) {
            $this->warn("  photo not readable: $rel ({$e->getMessage()})");

            return $this->media[$ref] = null;
        }

        return $this->media[$ref] = $m->path;
    }

    /** Replace every "src:" string in a nested array with its media path. */
    private function resolve(array $data): array
    {
        array_walk_recursive($data, function (&$v) {
            if (is_string($v) && str_starts_with($v, 'src:')) {
                $v = $this->image($v);
            }
        });

        return $data;
    }

    /** Rich text: <img src="src:..."> -> site-hosted responsive image, then the usual sanitiser. */
    private function html(string $html): ?string
    {
        $html = preg_replace_callback('~<img src="(src:[^"]+)" alt="([^"]*)">~', function ($m) {
            $media = Media::forPath($this->image($m[1], html_entity_decode($m[2]))) ?? Media::where('path', $this->image($m[1]))->first();
            if (! $media) {
                return '';
            }
            $w = collect($media->widths)->filter(fn ($x) => $x <= 1280)->max() ?? min($media->widths);
            $h = (int) round($media->height * $w / $media->width);

            return '<img src="/storage/'.$media->path.'-'.$w.'.webp" alt="'.e($media->alt).'" width="'.$w.'" height="'.$h.'" loading="lazy">';
        }, $html);
        $html = preg_replace('~<figure>\s*</figure>~', '', $html);

        return Html::clean($html);
    }

    private function json(string $file): array
    {
        return json_decode(File::get(base_path(self::DATA.$file)), true);
    }

    // ---------------------------------------------------------------- packages

    private function packages(): void
    {
        $this->info('Packages');
        $types = TourType::withTrashed()->pluck('id', 'slug');
        $dests = Destination::all();
        $swiss = require database_path('seeders/data/swiss.php');
        $keys = collect($swiss['destinations'])->map(fn ($d) => $d[6]);
        $styleIds = TravelStyle::withTrashed()->pluck('id', 'slug');
        $styleMembers = $this->styleMembers($swiss['styles']);
        $created = 0;
        $tabs = File::exists(base_path(self::DATA.'package-tabs.json')) ? $this->json('package-tabs.json') : [];

        foreach ($this->json('packages.json') as $i => $p) {
            $existing = Package::withTrashed()->where('slug', $p['slug'])->first();
            $tab = $this->packageTabs($tabs[$p['slug']] ?? null, $p['title']);
            if ($existing && ! $this->option('refresh')) {
                // tab data added later (tagline, Tour Highlights per day, Overnights, grouped includes, map): fill what is still empty
                $existing->update(array_filter($tab, fn ($v, $k) => $v !== null && $v !== [] && blank($existing->{$k}), ARRAY_FILTER_USE_BOTH));
                // fill in card figures added to the data later (People Booked This Month, Customer Reviews); admin values are kept
                $fill = array_filter([
                    'booked_month' => $existing->booked_month === null ? ($p['booked_month'] ?? null) : null,
                    'review_count' => $existing->review_count === null && ! ($p['rating'] ?? null) ? ($p['home_reviews'] ?? null) : null,
                ], fn ($v) => $v !== null);
                $fill && $existing->update($fill);

                continue;
            }
            $typeSlug = collect(['self-drive', 'chauffeur-driven', 'coach-tours', 'rail-tours'])->first(fn ($t) => in_array($t, $p['tour_type'], true)) ?? 'coach-tours';

            // destinations the itinerary visits, in route order (names matched as whole words, e.g. "Bern" is not "Bernina")
            $route = mb_strtolower(implode(' ', array_map(fn ($d) => $d['title'].' '.$d['body'], $p['itinerary'])).' '.$p['description']);
            $hits = [];
            foreach ($dests as $d) {
                $pos = collect($keys[$d->slug] ?? [mb_strtolower($d->name)])->map(fn ($k) => preg_match('/(?<![a-z])'.preg_quote($k, '/').'(?![a-z])/u', $route, $m, PREG_OFFSET_CAPTURE) ? $m[0][1] : null)->filter(fn ($x) => $x !== null)->min();
                if ($pos !== null) {
                    $hits[$d->id] = $pos;
                }
            }
            asort($hits);

            $paras = array_values(array_filter(array_map('trim', preg_split('/\n{1,}/', (string) $p['description']))));
            $itinerary = array_map(fn ($d) => ['title' => $d['title'], 'body' => $d['body'], 'images' => array_values(array_filter(array_map(fn ($s) => $this->image($this->ref($s), "{$p['title']}, day {$d['n']}"), array_slice($d['images'] ?? [], 0, 2))))], $p['itinerary']);
            $note = trim((string) ($p['accommodation_note'] ?? ''));

            $attrs = [
                'tour_type_id' => $types[$typeSlug], 'destination_id' => array_key_first($hits), 'region' => 'switzerland',
                'slug' => $p['slug'], 'title' => $p['title'], 'nights' => max(1, ($p['days_in_title'] ?: count($p['itinerary'])) - 1),
                'price_from' => $p['price_from'], 'price_was' => $p['price_was'], 'currency' => 'USD',
                'rating' => $p['rating'] ?? null, 'review_count' => ($p['rating'] ?? null) ? ($p['review_count'] ?? null) : ($p['home_reviews'] ?? null), 'booked_month' => $p['booked_month'] ?? null,
                'summary' => Str::limit($paras[0] ?? '', 480), 'description' => implode('', array_map(fn ($x) => '<p>'.e($x).'</p>', $paras)).($note ? '<p>'.e($note).'</p>' : ''),
                'highlights' => $p['highlights'], 'itinerary' => $itinerary, 'overnights' => $p['overnights'],
                'inclusions' => $p['includes'], 'exclusions' => [],
                'is_published' => true, 'is_sample' => false, 'is_featured' => false, 'sort' => 100 + $i,
                ...$tab,
                'seo_title' => preg_replace('/\s*\(\d+ Days?\)\s*$/i', '', $p['title']).' | Go Swiss Tours',
                'meta_description' => Str::limit($paras[0] ?? $p['title'], 155), 'source_url' => $p['url'],
            ];
            $pkg = $existing ?? new Package();
            $pkg->fill($attrs)->save();
            $existing?->trashed() && $existing->restore();

            $pkg->featuredDestinations()->sync(array_slice(array_keys($hits), 1));
            // travel styles: the special-interest pages (honeymoon, luxury ...) list their packages
            $pkg->travelStyles()->sync(array_values(array_filter(array_map(
                fn ($style) => in_array($p['slug'], $styleMembers[$style] ?? [], true) ? ($styleIds[$style] ?? null) : null,
                array_keys($styleMembers)
            ))));

            // cover first, then one photo per day for the gallery
            $pkg->images()->delete();
            $photos = array_values(array_unique(array_filter([$this->ref($p['cover'] ?? null), ...array_map(fn ($d) => $this->ref($d['images'][0] ?? null), $p['itinerary'])])));
            foreach (array_slice($photos, 0, 12) as $n => $ref) {
                if ($path = $this->image($ref, $p['title'])) {
                    $pkg->images()->create(['path' => $path, 'alt' => Media::where('path', $path)->value('alt') ?: $p['title'], 'sort' => $n]);
                }
            }
            $created++;
            $this->line("  {$p['slug']}");
        }

        // the SAMPLE starter packages (none are seeded for Swiss) would give way to the real catalogue
        $hidden = Package::where('is_sample', true)->where('is_published', true)->update(['is_published' => false]);
        $this->info("  $created packages imported, $hidden sample packages unpublished");
    }

    /** travel style slug => package slugs listed on that style's landing page (the special-interest pages of the source). */
    private function styleMembers(array $styles): array
    {
        $out = [];
        foreach ($styles as $slug => $s) {
            $file = base_path(self::DATA.'landings/'.$s[5].'.php');
            if (! is_file($file)) {
                continue;
            }
            $sections = (require $file)['sections'] ?? [];
            $out[$slug] = collect($sections)->firstWhere('type', 'packages')['packages'] ?? [];
        }

        return $out;
    }

    /** package-tabs.json entry (scripts/source-import/extract-package-tabs.mjs) -> package columns; photos are downloaded once. */
    private function packageTabs(?array $t, string $title): array
    {
        if (! $t) {
            return [];
        }
        $days = array_map(fn ($d) => ['title' => $d['title'], 'items' => $d['items'],
            'images' => array_values(array_filter(array_map(fn ($u) => $this->image($this->ref($u), "{$title}, ".mb_strtolower($d['title'] ?: 'tour highlights')), array_slice($d['images'], 0, 2))))], $t['highlights'] ?? []);

        return [
            'tagline' => ($t['tagline'] ?? '') ?: null,
            'day_highlights' => $days ?: null,
            'accommodations' => ($t['accommodations'] ?? []) ?: null,
            'accommodation_note' => ($t['accommodation_note'] ?? '') ?: null,
            'inclusion_groups' => ($t['includes'] ?? []) ?: null,
            'map_image' => empty($t['map']) ? null : $this->image($this->ref($t['map']), "Route map: {$title}"),
            'route_title' => (($t['route'] ?? []) && ($t['route_title'] ?? '')) ? $t['route_title'] : null,
            'route' => ($t['route'] ?? []) ?: null,
        ];
    }

    /** Full upload URL -> "src:" reference. */
    private function ref(?string $url): ?string
    {
        return $url && preg_match('~wp-content/uploads/(.+)$~', $url, $m) ? 'src:'.rawurldecode($m[1]) : null;
    }

    // ---------------------------------------------------------------- pages

    private function landings(): void
    {
        $this->info('Landing pages');
        foreach (File::files(base_path(self::DATA.'landings')) as $file) {
            $slug = $file->getFilenameWithoutExtension();
            $data = require $file->getPathname();
            $tour = self::TOUR_LANDINGS[$slug] ?? null;
            $key = $tour ? "tour-$tour" : "landing-$slug";
            if (Page::where('key', $key)->exists() && ! $this->option('refresh')) {
                continue;
            }
            Page::updateOrCreate(['key' => $key], [
                'slug' => $tour ? null : $slug, 'template' => 'landing', 'title' => $data['title'],
                'seo_title' => $data['seo_title'], 'meta_description' => $data['meta_description'],
                'data' => ['sections' => $this->resolve($data['sections']), 'source' => 'https://goswisstours.com/'.($slug === 'selfdrive' ? 'self-drive' : $slug).'/'],
                'content' => null, 'noindex' => false,
            ]);
            $this->line("  $slug");
        }
    }

    private function pages(): void
    {
        $this->info('Content pages');
        foreach ($this->json('swiss-content.json')['pages'] as $slug => $p) {
            if (in_array($slug, self::SKIP, true) || ($this->option('slug') && ! in_array($slug, explode(',', (string) $this->option('slug')), true))) {
                continue;
            }
            $body = $this->html($p['body']);
            if ($key = self::SPECIAL[$slug] ?? null) {
                $page = Page::where('key', $key)->first();
                // replace only the starter text (it carries [CONFIRM...] notes or is short), never an edited page
                if ($page && ($this->option('refresh') || str_contains((string) $page->content, '[CONFIRM') || mb_strlen(strip_tags((string) $page->content)) < 200)) {
                    $page->update(['content' => $body]);
                    $this->line("  $slug -> $key");
                }

                continue;
            }
            $key = 'src-'.$slug;
            if (Page::where('key', $key)->exists() && ! $this->option('refresh')) {
                continue;
            }
            Page::updateOrCreate(['key' => $key], [
                'slug' => $slug, 'template' => 'content', 'title' => Str::title(mb_strtolower($p['title'])), 'content' => $body,
                'data' => ['hero' => ['Find the best value vacation', 'Trip to Switzerland'], 'packages' => [], 'source' => $p['url']],
                'seo_title' => Str::title(mb_strtolower($p['title'])).' | Go Swiss Tours',
                'meta_description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('</', ' </', (string) $body)))), 155),
                'noindex' => false,
            ]);
            $this->line("  $slug");
        }
    }

    private function faqs(): void
    {
        $this->info('FAQs (general, from /frequently-asked-questions)');
        $faqs = $this->json('swiss-content.json')['faqs'];
        $general = fn () => Faq::withTrashed()->whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id');
        if ($general()->where('question', $faqs[0]['q'] ?? '')->exists() && ! $this->option('refresh')) {
            // already imported (or seeded by ContentSeeder): only fill in the FAQs page group headings that are still empty
            foreach ($faqs as $f) {
                if (! empty($f['group'])) {
                    $general()->where('question', $f['q'])->whereNull('group')->get()->each(fn ($faq) => $faq->update(['group' => $f['group']]));
                }
            }

            return;
        }
        $general()->update(['is_active' => false]);
        foreach ($faqs as $n => $f) {
            Faq::withTrashed()->updateOrCreate(['question' => $f['q'], 'package_id' => null, 'tour_type_id' => null, 'destination_id' => null, 'travel_style_id' => null],
                ['answer' => Html::clean('<p>'.e($f['a']).'</p>'), 'group' => $f['group'] ?? null, 'sort' => $n + 1, 'is_active' => true]);
        }
        $this->line('  '.count($faqs).' questions');
    }

    private function team(): void
    {
        $this->info('Team (from /meet-our-team)');
        $team = $this->json('swiss-content.json')['team'];
        foreach ($team as $n => $t) {
            $member = TeamMember::withTrashed()->firstOrNew(['name' => $t['name']]);
            if ($member->exists && ! $this->option('refresh') && $member->image) {
                continue;
            }
            $member->fill([
                'role' => $t['role'], 'bio' => Str::limit($t['bio'], 400),
                'image' => $this->image($this->ref($t['photo']), "{$t['name']}, {$t['role']} at Go Swiss Tours") ?? $member->image,
                'sort' => $n + 1, 'is_active' => true,
            ])->save();
        }
        // the platform's starter rows ([PLACEHOLDER: ...]) are hidden once the real team is in
        TeamMember::where('name', 'like', '[PLACEHOLDER%')->update(['is_active' => false]);
        $this->line('  '.count($team).' people');
    }

    private function testimonials(): void
    {
        $this->info('Testimonials');
        foreach ($this->json('swiss-content.json')['testimonials'] as $n => $t) {
            $r = Testimonial::withTrashed()->firstOrNew(['name' => $t['name'], 'is_placeholder' => false]);
            if ($r->exists && ! $this->option('refresh') && $r->photo) {
                continue;
            }
            // tour_type (slug): a review shown only on that tour type page (e.g. the three rail reviews of goswisstours.com/rail-tours)
            $type = empty($t['tour_type']) ? null : \App\Models\TourType::withTrashed()->where('slug', $t['tour_type'])->value('id');
            $r->fill(['quote' => $t['quote'], 'source' => $t['source'], 'photo' => $this->image($this->ref($t['photo']), $t['name']) ?? $r->photo, 'sort' => $n + 1, 'is_active' => true, 'tour_type_id' => $type ?? $r->tour_type_id])->save();
        }
    }

    private function posts(): void
    {
        $this->info('Blog posts');
        $n = 0;
        foreach ($this->json('swiss-content.json')['posts'] as $p) {
            $post = Post::withTrashed()->firstOrNew(['slug' => $p['slug']]);
            if ($post->exists && ! $this->option('refresh') && $post->image) {
                continue;
            }
            $post->fill([
                'title' => $p['title'], 'excerpt' => Str::limit(trim((string) $p['excerpt']), 480), 'category' => \Database\Seeders\ContentSeeder::category((string) $p['category']),
                'body' => DeadLinks::strip(Html::clean($p['body'])), 'image' => $this->image($this->ref($p['image']['url'] ?? null), ($p['image']['alt'] ?? '') ?: $p['title']) ?? $post->image,
                'is_published' => true, 'published_at' => $p['date'], 'seo_title' => $p['title'],
                'meta_description' => Str::limit(trim((string) $p['excerpt']), 155), 'noindex' => false,
            ])->save();
            $n++;
        }
        $this->line("  $n posts");
    }
}
