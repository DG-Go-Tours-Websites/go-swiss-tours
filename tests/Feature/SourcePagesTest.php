<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourType;
use App\Support\Html;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pages copied from goswisstours.com: landing pages (typed sections), content pages, source URL redirects. */
class SourcePagesTest extends TestCase
{
    use RefreshDatabase;

    private function landing(string $key, ?string $slug, array $sections): Page
    {
        return Page::updateOrCreate(['key' => $key], ['slug' => $slug, 'template' => 'landing', 'title' => 'Test landing', 'seo_title' => 'Test landing', 'meta_description' => 'Test', 'data' => ['sections' => $sections]]);
    }

    public function test_landing_page_renders_its_sections_and_packages_in_order(): void
    {
        $this->seedContent();
        [$a, $b] = Package::published()->take(2)->get()->all();
        $this->landing('landing-honeymoon', 'honeymoon', [
            ['type' => 'hero', 'title' => 'Find the best value', 'accent' => 'Switzerland Honeymoon Tours.', 'text' => 'Extraordinary experiences.', 'trust' => ['5.0 · 246+ reviews']],
            ['type' => 'packages', 'title' => 'Hand-Picked Journeys for', 'accent' => 'the Two of You.', 'packages' => [$b->slug, $a->slug, 'no-such-package']],
            ['type' => 'faq', 'items' => [['Can you make our honeymoon extra special?', 'That’s our favorite thing to do.']]],
            ['type' => 'steps', 'title' => 'Three steps to', 'accent' => 'your dream honeymoon.', 'items' => [['Share Your Vision', 'x'], ['Perfect Your Itinerary', 'y'], ['Arrive & Celebrate', 'z']]],
            ['type' => 'no-such-section'],
        ]);

        $this->get('/honeymoon')->assertOk()
            ->assertSee('<h1 id="hero-title"', false)->assertSee('Switzerland Honeymoon Tours.')->assertSee('What time of year do you want to travel?')
            ->assertSeeInOrder([$b->title, $a->title])
            ->assertSee('Can you make our honeymoon extra special?')->assertSee('"@type":"FAQPage"', false)
            ->assertSee('Step 01/03')->assertSee('Arrive &amp; Celebrate', false);
    }

    public function test_tour_type_page_uses_its_copied_landing_page(): void
    {
        $this->seedContent();
        $this->get('/tours/self-drive')->assertOk()->assertDontSee('The Open Road,');
        $this->landing('tour-self-drive', null, [['type' => 'hero', 'title' => 'The Open Road,', 'accent' => 'on a Self-Drive Tour.']]);
        $this->get('/tours/self-drive')->assertOk()->assertSee('The Open Road,')->assertSee('on a Self-Drive Tour.');
    }

    public function test_content_page_shows_its_text_headline_and_listed_packages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        Page::create(['key' => 'src-test-page', 'slug' => 'test-page', 'template' => 'content', 'title' => 'Test Tours | Packages',
            'content' => '<h2>Self-Drive Test Vacations</h2><p>Discover the timeless beauty of the test page.</p>',
            'data' => ['hero' => ['Find the best value vacation', 'Trip To Switzerland'], 'packages' => [$p->slug]]]);

        $this->get('/test-page')->assertOk()
            ->assertSee('Trip To Switzerland')->assertSee('<h1 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">Self-Drive Test Vacations</h1>', false)
            ->assertSee('Discover the timeless beauty of the test page.')->assertSee($p->title)->assertSee('More reasons to choose us')->assertSee('Contact Us');
        $this->get('/no-such-page')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/test-page'));
    }

    public function test_source_urls_redirect_to_the_copied_pages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        $post = Post::published()->first();

        $this->get('/about-us')->assertRedirect(route('about'))->assertStatus(301);
        $this->get('/contact-us')->assertRedirect(route('contact'));
        $this->get('/frequently-asked-questions')->assertRedirect(route('faqs'));
        $this->get('/meet-the-team')->assertRedirect(route('team'));
        $this->get('/blogs')->assertRedirect(route('blog.index'));
        $this->get('/selfdrive')->assertRedirect(route('tours.show', 'self-drive'));
        $this->get('/coach-tours')->assertRedirect(route('tours.show', 'coach-tours'));
        $this->get('/package/'.$p->slug)->assertRedirect(route('packages.show', $p->slug));
        $this->get('/2026/02/05/'.$post->slug)->assertRedirect(route('blog.show', $post->slug));
        $this->get('/admin')->assertRedirect(); // the /{slug} page route never shadows the admin
    }

    public function test_package_outside_switzerland_renders_without_a_destination(): void
    {
        $this->seedContent();
        $pkg = Package::create(['tour_type_id' => TourType::first()->id, 'destination_id' => null, 'region' => 'switzerland', 'title' => 'Icons of Switzerland (6 Days)',
            'slug' => 'icons-of-switzerland', 'nights' => 5, 'is_published' => true, 'description' => '<p>Zurich and the Alps.</p>',
            'itinerary' => [['title' => 'HISTORIC ZURICH', 'body' => 'Grossmünster.', 'images' => []]],
            'overnights' => [['place' => 'Zurich', 'nights' => 5]], 'inclusions' => ['Daily Breakfast'], 'highlights' => ['Walk the old town.']]);

        $this->get($pkg->url())->assertOk()->assertSee('Icons of Switzerland (6 Days)')->assertSee('Day 1: HISTORIC ZURICH')
            ->assertSee('Zurich – 5 Nights')->assertSee('Daily Breakfast')->assertSee('Walk the old town.')->assertSee('Get a quote for this trip');
        $this->get('/packages')->assertOk()->assertSee('Icons of Switzerland');
    }

    public function test_sanitiser_keeps_site_hosted_images_only(): void
    {
        $html = Html::clean('<figure><img src="/storage/media/x-1280.webp" alt="A loch" width="1280" height="720" onerror="alert(1)"></figure><img src="https://evil.example/x.png">');
        $this->assertStringContainsString('<img src="/storage/media/x-1280.webp" alt="A loch" width="1280" height="720">', $html);
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }
}
