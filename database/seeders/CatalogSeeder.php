<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Database\Seeder;

/**
 * Tour types, destinations and travel styles for Go Swiss Tours, from database/seeders/data/swiss.php (text from
 * goswisstours.com). The packages themselves are imported by `php artisan source:import`. Photos are linked by stem when
 * ImageSeeder has imported them (not in tests). Only creates rows whose slug does not exist yet, so admin edits survive.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/swiss.php');
        $img = fn (?string $stem) => ImageSeeder::path($stem);

        $i = 0;
        foreach ($data['tour_types'] as $slug => [$name, $icon, $summary, $desc, $expect, $inclusions, $stem]) {
            TourType::withTrashed()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'summary' => $summary, 'description' => "<p>{$desc}</p>",
                'highlights' => $expect, 'inclusions' => $inclusions, 'image' => $img($stem), 'sort' => $i++,
                'seo_title' => "{$name} in Switzerland",
                'meta_description' => \Illuminate\Support\Str::limit($summary.' '.$desc, 155, ''),
            ]);
        }

        $i = 0;
        foreach ($data['destinations'] as $slug => [$name, $tagline, $summary, $desc, $places, $stem]) {
            Destination::withTrashed()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tagline, 'summary' => $summary, 'description' => "<p>{$desc}</p>", 'places' => $places,
                'image' => $img($stem), 'sort' => $i++, 'is_active' => true,
                'seo_title' => "{$name} Tours", 'meta_description' => "Plan a trip to {$name}, Switzerland. {$summary}",
            ]);
        }

        $i = 0;
        foreach ($data['styles'] as $slug => [$name, $tagline, $summary, $expect, $stem]) {
            TravelStyle::withTrashed()->firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tagline, 'summary' => $summary, 'highlights' => $expect,
                'image' => $img($stem), 'sort' => ++$i, 'is_active' => true, 'seo_title' => "{$name} Tours of Switzerland",
            ]);
        }
    }
}
