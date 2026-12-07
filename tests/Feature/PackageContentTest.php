<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The copied catalogue (database/seeders/data/swiss.php + source/packages.json) is complete. */
class PackageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_has_the_tour_types_destinations_styles_and_all_38_packages(): void
    {
        $this->seedContent();

        $this->assertSame(['self-drive', 'chauffeur-driven', 'coach-tours', 'rail-tours'], TourType::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(['st-moritz', 'zermatt', 'lucerne', 'lake-geneva-montreux', 'jungfrau-region', 'bern'], Destination::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(['honeymoon', 'luxury', 'small-group', 'group', 'escorted', 'private', 'senior', 'women'], TravelStyle::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(38, Package::count());
        $this->assertSame(['chauffeur-driven' => 10, 'coach-tours' => 8, 'rail-tours' => 10, 'self-drive' => 10],
            Package::with('tourType')->get()->groupBy('tourType.slug')->map->count()->sortKeys()->all());

        foreach (Package::all() as $p) {
            $this->assertNotEmpty($p->itinerary, $p->slug);
            $this->assertNotEmpty($p->inclusions, $p->slug);
            $this->assertStringNotContainsStringIgnoringCase('scot', json_encode($p->toArray()), $p->slug);
        }
    }

    public function test_package_page_shows_overview_itinerary_and_inclusions(): void
    {
        $this->seedContent();
        $p = Package::where('slug', 'swiss-highlights-self-drive')->firstOrFail();

        $this->get($p->url())->assertOk()->assertSee($p->title)->assertSee('Day 1')->assertSee($p->itinerary[0]['title'], false);
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        $this->seedContent();
        $p = Package::firstOrFail();
        $p->update(['title' => 'Edited in the admin']);

        $this->seedContent();
        $this->assertSame('Edited in the admin', $p->fresh()->title);
    }
}
