<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testimonials tied to a destination / tour type / travel style show on that page; everything else shows general ones. */
class TestimonialPagesTest extends TestCase
{
    use RefreshDatabase;

    private function review(string $quote, array $links = []): Testimonial
    {
        return Testimonial::forceCreate(['name' => 'Guest', 'quote' => $quote, 'is_active' => true, 'is_placeholder' => false, 'sort' => 0] + $links);
    }

    public function test_each_page_shows_its_own_reviews_and_general_pages_show_general_ones(): void
    {
        $this->seedContent();
        Testimonial::query()->delete();
        $skye = Destination::where('slug', 'zermatt')->firstOrFail();
        $type = TourType::where('is_active', true)->firstOrFail();
        $style = TravelStyle::where('is_active', true)->firstOrFail();

        $this->review('General review text.');
        $this->review('Zermatt review text.', ['destination_id' => $skye->id]);
        $this->review('Tour type review text.', ['tour_type_id' => $type->id]);
        $this->review('Style review text.', ['travel_style_id' => $style->id]);

        $this->get('/destinations/zermatt')->assertOk()->assertSee('Zermatt review text.')->assertSee('What travelers say about '.$skye->name)
            ->assertDontSee('General review text.')->assertDontSee('Style review text.');
        \App\Models\Page::where('key', 'tour-'.$type->slug)->delete(); // the copied landing page has its own reviews section
        $this->get(route('tours.show', $type->slug))->assertOk()->assertSee('Tour type review text.')->assertDontSee('General review text.')->assertDontSee('Zermatt review text.');
        $this->get(route('travel-styles.show', $style->slug))->assertOk()->assertSee('Style review text.')->assertDontSee('General review text.');

        foreach (['/', '/packages', '/destinations'] as $url) {
            $this->get($url)->assertOk()->assertSee('General review text.')->assertDontSee('Zermatt review text.')->assertDontSee('Style review text.');
        }

        // A destination with no reviews of its own falls back to the general ones, with the normal heading.
        $other = Destination::where('is_active', true)->where('id', '!=', $skye->id)->firstOrFail();
        $this->get(route('destinations.show', $other->slug))->assertOk()->assertSee('General review text.')->assertDontSee('Zermatt review text.')
            ->assertDontSee('What travelers say about '.$other->name);
    }

    public function test_general_pages_show_every_review_when_none_are_general(): void
    {
        $this->seedContent();
        Testimonial::query()->delete();
        $this->review('Only a Isle of Skye review.', ['destination_id' => Destination::where('slug', 'zermatt')->value('id')]);

        $this->get('/')->assertOk()->assertSee('Only a Isle of Skye review.');
    }

    public function test_admin_can_tie_a_review_to_a_destination_tour_type_and_style(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $skye = Destination::where('slug', 'zermatt')->firstOrFail();

        $this->actingAs($admin, 'admin')->get('/admin/testimonials/create')->assertOk()->assertSee('What is this review about?')->assertSee($skye->name);

        $this->actingAs($admin, 'admin')->post('/admin/testimonials', [
            'name' => 'Real Guest', 'quote' => 'Loved Isle of Skye.', 'destination_id' => $skye->id, 'tour_type_id' => '', 'travel_style_id' => '', 'is_active' => '1',
        ])->assertRedirect('/admin/testimonials');

        $t = Testimonial::where('name', 'Real Guest')->firstOrFail();
        $this->assertSame($skye->id, $t->destination_id);
        $this->assertNull($t->tour_type_id);
        $this->actingAs($admin, 'admin')->get('/admin/testimonials')->assertOk()->assertSee($skye->name);

        // Clearing the dropdown makes it general again.
        $this->actingAs($admin, 'admin')->put("/admin/testimonials/{$t->id}", ['name' => 'Real Guest', 'quote' => 'Loved Isle of Skye.', 'destination_id' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertNull($t->fresh()->destination_id);

        $this->actingAs($admin, 'admin')->post('/admin/testimonials', ['name' => 'X', 'quote' => 'Y', 'destination_id' => 99999])->assertSessionHasErrors('destination_id');
    }
}
