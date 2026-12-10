<?php

namespace App\Http\Controllers\Admin;

use App\Support\History\Versions;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\TourType;
use App\Services\ImageService;
use Illuminate\Http\Request;

class PackageController extends AdminController
{
    public function index(Request $request)
    {
        $view = $request->input('view') === 'trash' && $request->user('admin')->isAdministrator() ? 'trash' : 'all';
        $types = TourType::orderBy('sort')->get();
        $type = $types->firstWhere('slug', $request->input('type'));   // optional filter: show one tour type only
        $typeCounts = Package::query()->when($view === 'trash', fn ($q) => $q->onlyTrashed())->selectRaw('tour_type_id, count(*) as n')->groupBy('tour_type_id')->pluck('n', 'tour_type_id');
        $packages = Package::with(['tourType', 'destination'])
            ->when($view === 'trash', fn ($q) => $q->onlyTrashed())
            ->when($type, fn ($q) => $q->where('tour_type_id', $type->id))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->input('q').'%'))
            ->orderBy('sort')->orderBy('title')->get();
        $trashCount = Package::onlyTrashed()->count();

        return view('admin.packages.index', compact('packages', 'view', 'trashCount', 'types', 'type', 'typeCounts'));
    }

    public function create()
    {
        return view('admin.packages.form', $this->formData(new Package(['currency' => 'USD', 'nights' => 5, 'is_published' => false, 'sort' => 0])));
    }

    public function store(Request $request)
    {
        $package = new Package();
        $this->save($request, $package);

        return redirect()->route('admin.packages.edit', $package)->with('status', 'Package created. Add gallery images below.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.form', $this->formData($package->load(['images', 'faqs'])));
    }

    public function update(Request $request, Package $package)
    {
        $this->save($request, $package);

        return redirect()->route('admin.packages.edit', $package)->with('status', 'Package saved.');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')->with('status', 'Package moved to the Trash. An administrator can restore it.');
    }

    /** Bulk actions on the ticked packages: trash, restore, publish, unpublish, sample, unsample, feature, unfeature. */
    public function bulk(Request $request, string $action)
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'min:1'], 'ids.*' => ['integer']], ['ids.required' => 'Tick at least one package first.'])['ids'];
        $packages = Package::withTrashed()->whereIn('id', $ids);

        $changes = [
            'publish' => ['is_published' => true], 'unpublish' => ['is_published' => false],
            'sample' => ['is_sample' => true], 'unsample' => ['is_sample' => false],
            'feature' => ['is_featured' => true], 'unfeature' => ['is_featured' => false],
        ];
        if ($action === 'trash') {
            $count = Package::whereIn('id', $ids)->get()->each->delete()->count();
            $done = 'moved to trash';
        } elseif ($action === 'restore') {
            abort_unless($request->user('admin')->isAdministrator(), 403, 'Only administrators can restore.');
            $count = $packages->onlyTrashed()->get()->each(fn (Package $p) => \App\Support\History\Restorer::untrash($p))->count();
            $done = 'restored';
        } else {
            $count = Package::whereIn('id', $ids)->get()->each->update($changes[$action])->count();   // one by one, so each change is recorded in the History
            $done = ['publish' => 'published', 'unpublish' => 'unpublished', 'sample' => 'marked as sample', 'unsample' => 'marked as not sample', 'feature' => 'featured on the home page', 'unfeature' => 'unfeatured'][$action];
        }

        return back()->with('status', $count.' '.($count === 1 ? 'package' : 'packages').' '.$done.'.');
    }

    public function toggle(Package $package, string $field)
    {
        $package->update([$field => ! $package->$field]);

        return back()->with('status', $field === 'is_published' ? ($package->is_published ? 'Package published.' : 'Package unpublished.') : ($package->is_featured ? 'Package featured on the home page.' : 'Package removed from featured.'));
    }

    public function duplicate(Package $package)
    {
        $copy = $package->replicate();
        $copy->title = $package->title.' (copy)';
        $copy->slug = $this->slug(Package::class, $package->slug.'-copy', 'package-copy');
        $copy->is_published = false;
        $copy->is_featured = false;
        Versions::save($copy, fn () => $this->copyInto($package, $copy));

        return redirect()->route('admin.packages.edit', $copy)->with('status', 'Duplicated as an unpublished draft.');
    }

    private function copyInto(Package $package, Package $copy): void
    {
        $copy->save();
        $copy->travelStyles()->sync($package->travelStyles()->pluck('travel_styles.id'));
        $copy->featuredDestinations()->sync($package->featuredDestinations()->pluck('destinations.id'));
        foreach ($package->images as $img) {
            PackageImage::create(['package_id' => $copy->id, 'path' => $img->path, 'alt' => $img->alt, 'sort' => $img->sort]);
        }
        foreach ($package->faqs as $faq) {
            Faq::create(['package_id' => $copy->id, 'question' => $faq->question, 'answer' => $faq->answer, 'sort' => $faq->sort]);
        }
    }

    public function reorder(Request $request)
    {
        foreach ((array) $request->input('sort', []) as $id => $n) {
            Package::whereKey($id)->update(['sort' => (int) $n]);
        }
        \App\Models\ActivityLog::record('updated', null, null, 'Changed the order of the packages');

        return back()->with('status', 'Order saved.');
    }

    /** Package Includes as editable text: group headings end in a colon, one item per line. */
    public static function groupsText(Package $package): string
    {
        if (! $package->inclusion_groups) {
            return implode(PHP_EOL, $package->inclusions ?? []);
        }

        return collect($package->inclusion_groups)->map(fn ($g) => implode(PHP_EOL, array_merge($g['heading'] !== '' ? [rtrim($g['heading'], ':').':'] : [], $g['items'])))->implode(PHP_EOL.PHP_EOL);
    }

    /** Text -> [['heading' => .., 'items' => [..]]]: a line ending in a colon starts a group. */
    public static function parseGroups(?string $text): array
    {
        $groups = [];
        foreach (array_filter(array_map('trim', preg_split('/\R/', (string) $text))) as $line) {
            if (str_ends_with($line, ':') && mb_strlen($line) <= 80) {
                $groups[] = ['heading' => rtrim($line, ': '), 'items' => []];
            } else {
                $groups || $groups[] = ['heading' => '', 'items' => []];
                $groups[array_key_last($groups)]['items'][] = $line;
            }
        }

        return array_values(array_filter($groups, fn ($g) => $g['items']));
    }

    /** Tour Highlights per day as editable text: blocks separated by an empty line, first line = day title. */
    public static function daysText(Package $package): string
    {
        return collect($package->day_highlights ?? [])->map(fn ($d) => implode(PHP_EOL, array_merge([$d['title'] ?: 'Tour Highlights'], $d['items'] ?? [])))->implode(PHP_EOL.PHP_EOL);
    }

    /** Text -> day highlights; each day keeps its photos while its title is unchanged. */
    public static function parseDays(?string $text, array $old): array
    {
        $photos = collect($old)->mapWithKeys(fn ($d) => [$d['title'] => $d['images'] ?? []]);

        return collect(preg_split('/\R\s*\R/', trim((string) $text)))
            ->map(fn ($block) => array_values(array_filter(array_map('trim', preg_split('/\R/', $block)))))
            ->filter()
            ->map(fn ($l) => ['title' => $l[0], 'items' => array_slice($l, 1), 'images' => $photos[$l[0]] ?? []])
            ->values()->all();
    }

    private function formData(Package $package): array
    {
        return [
            'package' => $package, 'types' => TourType::orderBy('sort')->pluck('name', 'id')->all(),
            'destinations' => ['' => 'None'] + Destination::orderBy('sort')->pluck('name', 'id')->all(),
            'styles' => \App\Models\TravelStyle::orderBy('sort')->pluck('name', 'id')->all(),
            'styleIds' => $package->exists ? $package->travelStyles()->pluck('travel_styles.id')->all() : [],
            'mediaOptions' => \App\Models\Media::orderBy('alt')->get()->map(fn ($m) => ['path' => $m->path, 'alt' => $m->alt ?: $m->path, 'thumb' => $m->url(480)])->all(),
            'featuredDestIds' => $package->exists ? $package->featuredDestinations()->pluck('destinations.id')->all() : [],
        ];
    }

    private function save(Request $request, Package $package): void
    {
        $this->stripBrandFromSeoTitle($request);
        $data = $request->validate(self::rules($request->all()));

        Versions::save($package, fn () => $this->persist($request, $package, $data));
    }

    /** Validation rules of the package form (also used when restoring an earlier version). */
    public static function rules(array $input): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'tour_type_id' => ['required', \Illuminate\Validation\Rule::exists('tour_types', 'id')->whereNull('deleted_at')],
            'destination_id' => ['nullable', \Illuminate\Validation\Rule::exists('destinations', 'id')->whereNull('deleted_at')],
            'travel_styles' => ['nullable', 'array'],
            'travel_styles.*' => ['integer', \Illuminate\Validation\Rule::exists('travel_styles', 'id')->whereNull('deleted_at')],
            'featured_destinations' => ['nullable', 'array'],
            'featured_destinations.*' => ['integer', \Illuminate\Validation\Rule::exists('destinations', 'id')->whereNull('deleted_at')],
            'nights' => ['required', 'integer', 'min:1', 'max:60'],
            'price_from' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'price_was' => ['nullable', 'numeric', 'min:0', 'max:1000000', function ($attr, $value, $fail) use ($input) {
                $current = $input['price_from'] ?? null;
                if (filled($value) && (! is_numeric($current) || (float) $value <= (float) $current)) {
                    $fail('The From price is the old price shown crossed out, so it must be higher than the current price (and the current price must be filled in). To show a discount, put the higher price here and the lower price in Current price per person. Otherwise leave this empty.');
                }
            }],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'review_count' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'currency' => ['required', 'in:USD,EUR,GBP,CAD,AUD'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:50000'],
            'highlights' => ['nullable', 'array', 'max:12'],
            'highlights.*.title' => ['nullable', 'string', 'max:150'],
            'highlights.*.text' => ['nullable', 'string', 'max:500'],
            'highlights.*.image' => ['nullable', 'string', 'max:255', \Illuminate\Validation\Rule::exists('media', 'path')->whereNull('deleted_at')],
            'inclusions' => ['nullable', 'string', 'max:8000'],
            'tagline' => ['nullable', 'string', 'max:500'],
            'accommodations' => ['nullable', 'string', 'max:5000'],
            'accommodation_note' => ['nullable', 'string', 'max:1000'],
            'day_highlights' => ['nullable', 'string', 'max:20000'],
            'map_image' => ['nullable', 'string', 'max:255', \Illuminate\Validation\Rule::exists('media', 'path')->whereNull('deleted_at')],
            'route_title' => ['nullable', 'string', 'max:1000'],
            'route' => ['nullable', 'string', 'max:2000'],
            'exclusions' => ['nullable', 'string', 'max:5000'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'itinerary' => ['nullable', 'array', 'max:60'],
            'itinerary.*.title' => ['nullable', 'string', 'max:150'],
            'itinerary.*.body' => ['nullable', 'string', 'max:3000'],
            'faqs' => ['nullable', 'array', 'max:30'],
            'faqs.*.question' => ['nullable', 'string', 'max:250'],
            'faqs.*.answer' => ['nullable', 'string', 'max:3000'],
            'images' => ['nullable', 'array'],
            'images.*.alt' => ['required', 'string', 'max:200'],
            'images.*.sort' => ['nullable', 'integer'],
            'new_images' => ['nullable', 'array', 'max:6'],
            'new_images.*.file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=400,min_height=300'],
            'new_images.*.alt' => ['required_with:new_images.*.file', 'nullable', 'string', 'max:200'],
        ];
    }

    private function persist(Request $request, Package $package, array $data): void
    {

        $package->fill([
            'title' => $data['title'],
            'slug' => $this->slug(Package::class, $data['slug'] ?? null, $data['title'], $package->id),
            'tour_type_id' => $data['tour_type_id'], 'destination_id' => $data['destination_id'],
            'nights' => $data['nights'], 'price_from' => $data['price_from'] ?? null, 'price_was' => $data['price_was'] ?? null, 'rating' => $data['rating'] ?? null, 'review_count' => $data['review_count'] ?? null, 'currency' => $data['currency'],
            'summary' => $data['summary'] ?? null,
            'description' => $this->clean($data['description'] ?? null),
            'highlights' => collect($data['highlights'] ?? [])->filter(fn ($h) => filled($h['title'] ?? null))
                ->map(fn ($h) => ['title' => trim($h['title']), 'text' => trim((string) ($h['text'] ?? '')), 'image' => ($h['image'] ?? null) ?: null])->values()->all(),
            'inclusions' => collect($groups = self::parseGroups($data['inclusions'] ?? ''))->pluck('items')->flatten()->all(),
            'inclusion_groups' => collect($groups)->contains(fn ($g) => $g['heading'] !== '') ? $groups : null,
            'tagline' => $data['tagline'] ?? null,
            'accommodations' => $this->lines($data['accommodations'] ?? '') ?: null,
            'accommodation_note' => $data['accommodation_note'] ?? null,
            'day_highlights' => self::parseDays($data['day_highlights'] ?? '', $package->day_highlights ?? []) ?: null,
            'map_image' => ($data['map_image'] ?? null) ?: null,
            'route_title' => $data['route_title'] ?? null,
            'route' => $this->lines($data['route'] ?? '') ?: null,
            'exclusions' => $this->lines($data['exclusions'] ?? ''),
            // day photos (copied from goswisstours.com) are not edited in the form: keep them when the day keeps its title
            'itinerary' => collect($data['itinerary'] ?? [])->filter(fn ($d) => filled($d['title'] ?? null))
                ->map(fn ($d) => array_filter(['title' => $d['title'], 'body' => $d['body'] ?? '',
                    'images' => collect($package->itinerary ?? [])->firstWhere('title', $d['title'])['images'] ?? null], fn ($v) => $v !== null))->values()->all(),
            'is_published' => $request->boolean('is_published'), 'is_featured' => $request->boolean('is_featured'),
            'is_sample' => $request->boolean('is_sample'), 'noindex' => $request->boolean('noindex'),
            'sort' => $data['sort'] ?? 0,
            'seo_title' => $data['seo_title'] ?? null, 'meta_description' => $data['meta_description'] ?? null,
            'og_image' => $data['og_image'] ?? null,
        ])->save();

        // links to styles and destinations that are in the Trash are kept, so restoring those brings the package back
        $package->travelStyles()->sync(array_merge($data['travel_styles'] ?? [], $package->travelStyles()->onlyTrashed()->pluck('travel_styles.id')->all()));
        // the main destination is always listed, so only the extra ones are stored
        $featured = array_merge($data['featured_destinations'] ?? [], $package->featuredDestinations()->onlyTrashed()->pluck('destinations.id')->all());
        $package->featuredDestinations()->sync(array_values(array_diff(array_map('intval', $featured), [(int) $package->destination_id])));

        // FAQs: replaced wholesale
        $package->faqs()->forceDelete(); // part of the package's own History snapshot, not the Trash
        foreach (collect($data['faqs'] ?? [])->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null))->values() as $i => $f) {
            Faq::create(['package_id' => $package->id, 'question' => $f['question'], 'answer' => $f['answer'], 'sort' => $i]);
        }

        // Existing gallery images: alt, order, delete
        foreach ($package->images()->get() as $img) {
            $row = $request->input("images.{$img->id}");
            if (! $row || ! empty($row['delete'])) {
                $img->delete();

                continue;
            }
            $img->update(['alt' => $row['alt'], 'sort' => (int) ($row['sort'] ?? 0)]);
        }
        // New uploads
        $next = (int) $package->images()->max('sort') + 1;
        foreach ($request->file('new_images', []) as $i => $row) {
            if (! isset($row['file'])) {
                continue;
            }
            $media = app(ImageService::class)->store($row['file'], (string) $request->input("new_images.{$i}.alt"));
            PackageImage::create(['package_id' => $package->id, 'path' => $media->path, 'alt' => $media->alt, 'sort' => $next++]);
        }
    }
}
