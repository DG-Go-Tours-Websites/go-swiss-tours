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
 * Imports the content copied from goswisstours.com (owner's own site, copied 2026-11-30) from
 * database/seeders/data/source/*: the 46 packages, the new-design landing pages (landings/*.php), the older
 * content pages (page-content.json), FAQs, team, testimonials and the 94 blog posts. Photos referenced as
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
        {--refresh : Overwrite rows that already exist}
        {--no-images : Do not download photos (rows are imported without them)}';

    protected $description = 'Import the pages, packages, posts, team and reviews copied from goswisstours.com';

    private const SOURCE = 'https://goswisstours.com/wp-content/uploads/';

    private const DATA = 'database/seeders/data/source/';

    /** Source slugs of the three tour-type landing pages => our tour type slug. */
    public const TOUR_LANDINGS = ['selfdrive' => 'self-drive', 'chauffeur-driven' => 'chauffeur-driven', 'coach-tours' => 'coach-tours'];

    /** Source pages rendered by our own structured pages (content goes into those, not into a copy). */
    private const SPECIAL = ['about-us' => 'about', 'terms-and-conditions' => 'terms', 'privacy-policy' => 'privacy'];

    private const SKIP = ['contact-us', 'testimonial', 'guest-reviews-ratings', 'travel-agents', 'frequently-asked-questions'];

    private array $media = [];

    public function __construct(private ImageService $images)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $only = array_filter(explode(',', (string) $this->option('only')));
        $run = fn (string $part) => ! $only || in_array($part, $only, true);

        // one import at a time (the first full run takes a while: ~1,100 photos are downloaded and encoded)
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
        $types = TourType::pluck('id', 'slug');
        $dests = Destination::all();
        $styles = TravelStyle::pluck('id', 'slug');
        $created = 0;

        foreach ($this->json('packages.json') as $i => $p) {
            $existing = Package::withTrashed()->where('slug', $p['slug'])->first();
            if ($existing && ! $this->option('refresh')) {
                continue;
            }
            $typeSlug = collect(['chauffeur-driven', 'self-drive', 'coach-tours'])->first(fn ($t) => in_array($t, $p['tour_type'], true)) ?? 'coach-tours';
            $text = $p['title'].' '.$p['slug'].' '.implode(' ', array_column($p['itinerary'], 'title'));
            $region = match (true) {
                in_array('scotland-and-ireland-tours', $p['tour_type'], true) || str_contains($p['slug'], 'ireland') => 'scotland-ireland',
                (bool) preg_match('/britain|british|england-scotland-wales|england, scotland/i', $text) => 'britain',
                (bool) preg_match('/wales|pembrokeshire/i', $p['title'].' '.$p['slug']) => 'wales',
                (bool) preg_match('/england|cotswolds|yorkshire|oxford/i', $p['title'].' '.$p['slug']) => 'england',
                default => 'scotland',
            };

            // Scottish destinations the itinerary visits, in route order
            $route = mb_strtolower(implode(' ', array_map(fn ($d) => $d['title'].' '.$d['body'], $p['itinerary'])));
            $keys = ['edinburgh' => ['edinburgh'], 'isle-of-skye' => ['skye'], 'loch-ness' => ['loch ness', 'inverness'],
                'glencoe' => ['glencoe', 'glen coe', 'fort william'], 'st-andrews' => ['st andrews', 'st. andrews', 'fife']];
            $hits = [];
            foreach ($dests as $d) {
                $pos = collect($keys[$d->slug] ?? [mb_strtolower($d->name)])->map(fn ($k) => mb_strpos($route, $k))->filter(fn ($x) => $x !== false)->min();
                if ($pos !== null && in_array($region, ['scotland', 'scotland-ireland', 'britain'], true)) {
                    $hits[$d->id] = $pos;
                }
            }
            asort($hits);

            $paras = array_values(array_filter(array_map('trim', preg_split('/\n{1,}/', (string) $p['description']))));
            $itinerary = array_map(fn ($d) => ['title' => $d['title'], 'body' => $d['body'], 'images' => array_values(array_filter(array_map(fn ($s) => $this->image($this->ref($s), "{$p['title']}, day {$d['n']}"), array_slice($d['images'] ?? [], 0, 2))))], $p['itinerary']);

            $attrs = [
                'tour_type_id' => $types[$typeSlug], 'destination_id' => array_key_first($hits), 'region' => $region,
                'slug' => $p['slug'], 'title' => $p['title'], 'nights' => max(1, ($p['days_in_title'] ?: count($p['itinerary'])) - 1),
                'price_from' => $p['price_from'], 'price_was' => $p['price_was'], 'currency' => 'USD',
                'summary' => Str::limit($paras[0] ?? '', 480), 'description' => implode('', array_map(fn ($x) => '<p>'.e($x).'</p>', $paras)),
                'highlights' => $p['highlights'], 'itinerary' => $itinerary, 'overnights' => $p['overnights'],
                'inclusions' => $p['includes'], 'exclusions' => [],
                'is_published' => true, 'is_sample' => false, 'is_featured' => false, 'sort' => 100 + $i,
                'seo_title' => preg_replace('/\s*\(\d+ Days?\)\s*$/i', '', $p['title']).' | Go Swiss Tours',
                'meta_description' => Str::limit($paras[0] ?? $p['title'], 155), 'source_url' => $p['url'],
            ];
            $pkg = $existing ?? new Package();
            $pkg->fill($attrs)->save();
            $existing?->trashed() && $existing->restore();

            $pkg->featuredDestinations()->sync(array_slice(array_keys($hits), 1));
            $pkg->travelStyles()->sync(array_values(array_filter([
                preg_match('/leisure|slow/i', $p['title']) ? ($styles['slow'] ?? null) : null,
                $typeSlug === 'chauffeur-driven' ? ($styles['luxury'] ?? null) : null,
                preg_match('/whisky|distiller/i', $route) ? ($styles['whisky-food'] ?? null) : null,
                preg_match('/castle|histor|heritage|clan/i', $route) ? ($styles['cultural-heritage'] ?? null) : null,
                preg_match('/hike|hiking|walk|kayak|adventure/i', $route) ? ($styles['adventure'] ?? null) : null,
                $region === 'scotland' ? ($styles['scenic'] ?? null) : null,
            ])));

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

        // the SAMPLE starter packages give way to the real catalogue
        $hidden = Package::where('is_sample', true)->where('is_published', true)->update(['is_published' => false]);
        $this->info("  $created packages imported, $hidden sample packages unpublished");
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
                'data' => ['sections' => $this->resolve($data['sections']), 'source' => "https://goswisstours.com/$slug/"],
                'content' => null, 'noindex' => false,
            ]);
            $this->line("  $slug");
        }
    }

    private function pages(): void
    {
        $this->info('Content pages');
        foreach ($this->json('page-content.json')['pages'] as $p) {
            if (in_array($p['slug'], self::SKIP, true)) {
                continue;
            }
            $body = $this->html($p['body']);
            if ($key = self::SPECIAL[$p['slug']] ?? null) {
                $page = Page::where('key', $key)->first();
                // replace only the starter text (it carries [CONFIRM...] notes), never an edited page
                if ($page && ($this->option('refresh') || str_contains((string) $page->content, '[CONFIRM'))) {
                    $page->update(['content' => $body]);
                    $this->line("  {$p['slug']} -> $key");
                }

                continue;
            }
            $key = 'src-'.$p['slug'];
            if (Page::where('key', $key)->exists() && ! $this->option('refresh')) {
                continue;
            }
            $hero = $p['hero'] ?: ['Find the best value vacation', 'Trip To Scotland'];
            Page::updateOrCreate(['key' => $key], [
                'slug' => $p['slug'], 'template' => 'content', 'title' => $p['title'], 'content' => $body,
                'data' => ['hero' => $hero, 'packages' => $p['packages'], 'source' => $p['url']],
                'seo_title' => $p['title'].' | Go Swiss Tours',
                'meta_description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('</', ' </', (string) $body)))), 155),
                'noindex' => false,
            ]);
            $this->line("  {$p['slug']}");
        }
    }

    private function faqs(): void
    {
        $this->info('FAQs (general, from /frequently-asked-questions)');
        $page = collect($this->json('page-content.json')['pages'])->firstWhere('slug', 'frequently-asked-questions');
        preg_match_all('~<h3>\s*\d+\.\s*(.*?)</h3>(.*?)(?=<h3>|$)~s', $page['body'], $m, PREG_SET_ORDER);
        $general = fn () => Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id');
        if ($general()->where('question', html_entity_decode(trim($m[0][1] ?? ''), ENT_QUOTES))->exists() && ! $this->option('refresh')) {
            return;
        }
        $general()->update(['is_active' => false]);
        foreach ($m as $n => [, $q, $a]) {
            $q = html_entity_decode(trim(strip_tags($q)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $a = trim(str_starts_with(trim($a), '<') ? $a : '<p>'.$a.'</p>');
            Faq::updateOrCreate(['question' => $q, 'package_id' => null, 'tour_type_id' => null, 'destination_id' => null, 'travel_style_id' => null],
                ['answer' => Html::clean($a), 'sort' => $n + 1, 'is_active' => true]);
        }
        $this->line('  '.count($m).' questions');
    }

    private function team(): void
    {
        $this->info('Team (from /travel-agents)');
        $team = $this->json('page-content.json')['team'];
        if (TeamMember::where('name', $team[0]['name'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        TeamMember::where('name', 'like', '[PLACEHOLDER%')->update(['is_active' => false]);
        foreach ($team as $n => $t) {
            TeamMember::updateOrCreate(['name' => $t['name']], [
                'role' => str_contains($t['intro'], 'Senior Travel Consultant') ? 'Senior Travel Consultant' : 'Travel Consultant',
                'bio' => Str::limit($t['intro'], 400), 'profile' => Html::clean($t['bio']) ?: null,
                'image' => $this->image($t['photo'], "{$t['name']}, travel consultant at Go Swiss Tours"),
                'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.count($team).' people');
    }

    private function testimonials(): void
    {
        $this->info('Testimonials');
        $list = collect($this->json('page-content.json')['testimonials'])->unique('name')->values();
        if (Testimonial::where('name', $list[0]['name'] ?? '')->where('is_placeholder', false)->exists() && ! $this->option('refresh')) {
            return;
        }
        Testimonial::where('is_placeholder', true)->update(['is_active' => false]);
        foreach ($list as $n => $t) {
            Testimonial::updateOrCreate(['name' => $t['name'], 'is_placeholder' => false], [
                'quote' => $t['text'], 'source' => $t['date'] ?: null, 'photo' => $this->image($t['photo'], $t['name']),
                'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.$list->count().' reviews');
    }

    private function posts(): void
    {
        $this->info('Blog posts');
        $map = fn (string $c) => match (true) {
            (bool) preg_match('/self ?drive/i', $c) => 'Self Drive',
            (bool) preg_match('/escorted|private|chauffeur/i', $c) => 'Chauffeur Driven',
            (bool) preg_match('/coach/i', $c) => 'Coach Tours',
            default => null,
        };
        $n = 0;
        $source = $this->json('posts.json');
        $firstRun = ! Post::whereIn('slug', array_column($source, 'slug'))->exists();
        foreach ($source as $p) {
            if (Post::where('slug', $p['slug'])->exists() && ! $this->option('refresh')) {
                continue;
            }
            Post::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => Str::limit(trim((string) $p['excerpt']), 480), 'category' => $map((string) $p['category']),
                'body' => DeadLinks::strip(Html::clean($p['body'])), 'image' => $this->image($this->ref($p['image']['url'] ?? null), ($p['image']['alt'] ?? '') ?: $p['title']),
                'is_published' => true, 'published_at' => $p['date'], 'seo_title' => $p['title'],
                'meta_description' => Str::limit(trim((string) $p['excerpt']), 155), 'noindex' => false,
            ]);
            $n++;
        }
        // the blog becomes the copied one: the starter guides written for the skeleton are unpublished (first import only,
        // so posts added in the admin later are never touched)
        if ($firstRun && $n) {
            $hidden = Post::whereNotIn('slug', array_column($source, 'slug'))->where('is_published', true)->update(['is_published' => false]);
            $this->line("  $hidden starter guides unpublished");
        }
        $this->line("  $n posts");
    }
}
