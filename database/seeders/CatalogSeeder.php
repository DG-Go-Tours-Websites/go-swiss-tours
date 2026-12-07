<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Database\Seeder;

/**
 * Tour types, destinations, travel styles and the clearly-marked SAMPLE packages for Scotland, from
 * database/seeders/data/scotland.php. Photos are linked by stem when ImageSeeder has imported them (not in tests).
 * Only creates rows whose slug does not exist yet, so admin edits are never overwritten.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/scotland.php');
        $img = fn (?string $stem) => ImageSeeder::path($stem);

        $i = 0;
        foreach ($data['tour_types'] as $slug => [$name, $icon, $summary, $desc, $expect, $inclusions, $stem]) {
            TourType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'summary' => $summary, 'description' => "<p>{$desc}</p>",
                'highlights' => $expect, 'inclusions' => $inclusions, 'image' => $img($stem), 'sort' => $i++,
                'seo_title' => preg_replace('/\s+Tours$/i', '', $name).' Tours of Scotland',
                'meta_description' => "{$name} vacations in Scotland for US travelers. {$summary}",
            ]);
        }

        $i = 0;
        foreach ($data['destinations'] as $slug => [$name, $tagline, $summary, $desc, $places, $stem]) {
            Destination::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tagline, 'summary' => $summary, 'description' => "<p>{$desc}</p>", 'places' => $places,
                'image' => $img($stem), 'sort' => $i++, 'is_active' => true,
                'seo_title' => "{$name} Vacations and Tours", 'meta_description' => "Plan a trip to {$name}, Scotland. {$summary}",
            ]);
        }

        $i = 0;
        foreach ($data['styles'] as $slug => [$name, $tagline, $summary, $expect, $stem]) {
            TravelStyle::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tagline, 'summary' => $summary, 'highlights' => $expect,
                'image' => $img($stem), 'sort' => ++$i, 'is_active' => true, 'seo_title' => "{$name} Tours of Scotland",
            ]);
        }

        $sort = (int) Package::withTrashed()->max('sort');
        foreach ($data['packages'] as $slug => [$title, $type, $dest, $nights, $price, $featured, $alsoOn, $styles, $gallery, $summary, $hlStems, $days]) {
            if (Package::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }
            $tour = TourType::where('slug', $type)->firstOrFail();
            $destination = Destination::where('slug', $dest)->firstOrFail();
            $package = Package::create([
                'slug' => $slug, 'tour_type_id' => $tour->id, 'destination_id' => $destination->id,
                'title' => $title, 'nights' => $nights, 'price_from' => $price, 'currency' => 'USD',
                'summary' => $summary,
                'description' => '<p>'.e($summary).'</p><p>'.e($this->typeText($type)).'</p>'
                    .'<p>This is a sample itinerary to start from. Dates, hotels, pace and price can all be changed to suit you.</p>',
                'highlights' => array_map(fn ($s) => ['title' => $data['hl'][$s][0], 'text' => $data['hl'][$s][1], 'image' => $img($s)], $hlStems),
                'itinerary' => array_map(fn ($d, $n) => ['title' => 'Day '.($n + 1).': '.$d[0], 'body' => $d[1]], $days, array_keys($days)),
                'inclusions' => $this->inclusions($type, $nights),
                'exclusions' => ['International flights', 'Travel insurance', 'Meals and entrance fees not listed as included'],
                'is_published' => true, 'is_featured' => $featured, 'is_sample' => true, 'sort' => ++$sort,
                'seo_title' => $title,
                'meta_description' => "{$nights}-night ".strtolower($tour->name)." trip around {$destination->name}, Scotland. Sample itinerary: request a free, tailored quote.",
            ]);

            foreach ($gallery as $n => $stem) {
                if ($path = $img($stem)) {
                    PackageImage::create(['package_id' => $package->id, 'path' => $path, 'alt' => \App\Models\Media::where('path', $path)->value('alt'), 'sort' => $n]);
                }
            }
            if ($cover = $package->images()->first()) {
                $package->update(['og_image' => $cover->path]);
            }
            $package->featuredDestinations()->syncWithoutDetaching(Destination::whereIn('slug', $alsoOn)->pluck('id'));
            $package->travelStyles()->syncWithoutDetaching(TravelStyle::whereIn('slug', $styles)->pluck('id'));
        }
    }

    private function typeText(string $type): string
    {
        return match ($type) {
            'self-drive' => 'You drive at your own pace with the stays booked and the route planned for you. Scotland drives on the left, and many Highland and island roads are single track with passing places, so every day has suggested stops and realistic driving times.',
            'chauffeur-driven' => 'A private driver takes care of the roads, parking and timings, so you can simply enjoy the views. Your driver meets you on arrival and shapes each day around your pace.',
            default => 'Travel in a small group with a tour leader who handles the route, the luggage and the hotel check-ins, with free time in every town.',
        };
    }

    /** SAMPLE inclusions: to be confirmed per package (CONTENT_TO_CONFIRM.md). */
    private function inclusions(string $type, int $nights): array
    {
        return match ($type) {
            'self-drive' => ["[SAMPLE] {$nights} nights in hotels or B&Bs with breakfast", '[SAMPLE] Rental car', '[SAMPLE] Route plan with day-by-day notes', '[SAMPLE] Local tips for stops and restaurants'],
            'chauffeur-driven' => ["[SAMPLE] {$nights} nights in hand-picked hotels with breakfast", '[SAMPLE] Private driver and vehicle on touring days', '[SAMPLE] Arrival and departure transfers'],
            default => ["[SAMPLE] {$nights} nights in hotels with breakfast", '[SAMPLE] Small-group coach travel', '[SAMPLE] Tour leader'],
        };
    }
}
