<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Models\TravelStyle;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The Scotland starter catalogue (database/seeders/data/scotland.php) is complete and stays marked as SAMPLE. */
class PackageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_has_the_tour_types_destinations_styles_and_sample_packages(): void
    {
        $this->seedContent();

        $this->assertSame(['self-drive', 'chauffeur-driven', 'coach-tours'], TourType::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(['edinburgh', 'isle-of-skye', 'loch-ness', 'glencoe', 'st-andrews'], Destination::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(6, TravelStyle::count());
        $this->assertGreaterThanOrEqual(9, Package::count());

        foreach (Package::all() as $p) {
            $this->assertTrue($p->is_sample, "{$p->slug} must stay a SAMPLE until confirmed");
            $this->assertCount(4, $p->highlightItems(), $p->slug);
            $this->assertCount($p->nights + 1, $p->itinerary, "{$p->slug}: one day per night plus departure");
            $this->assertNotEmpty($p->inclusions);
            $this->assertNotEmpty($p->travelStyles, $p->slug);
            $this->assertNull($p->rating, 'never invent ratings');
            $this->assertStringNotContainsStringIgnoringCase('germany', json_encode($p->toArray()));
        }
    }

    public function test_package_page_shows_overview_highlights_itinerary_and_inclusions(): void
    {
        $this->seedContent();
        $p = Package::where('slug', 'isle-of-skye-and-west-highlands-self-drive')->firstOrFail();

        $this->get($p->url())->assertOk()->assertSee($p->title)->assertSee('The Fairy Pools')->assertSee('Day 3: Trotternish')
            ->assertSee('Rental car');
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        $this->seedContent();
        $p = Package::firstOrFail();
        $p->update(['title' => 'Edited in the admin']);

        $this->seed(CatalogSeeder::class);
        $this->assertSame('Edited in the admin', $p->fresh()->title);
    }
}
