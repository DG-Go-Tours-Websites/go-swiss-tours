<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingSectionsTest extends TestCase
{
    use RefreshDatabase;

    /** Renders every copied landing page, so a broken section view cannot go live unnoticed. */
    public function test_every_copied_landing_page_renders(): void
    {
        $files = glob(database_path('seeders/data/source/landings/*.php'));
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $data = require $file;
            $slug = basename($file, '.php');
            Page::updateOrCreate(['slug' => "t-$slug"], [
                'key' => "t-$slug", 'title' => $slug, 'template' => 'landing', 'data' => ['sections' => $data['sections']],
            ]);

            $this->get("/t-$slug")->assertOk();
        }
    }

    public function test_old_addresses_redirect_and_dead_links_are_unwrapped(): void
    {
        $this->get('/self-drive')->assertRedirect(route('tours.show', 'self-drive'));
        $this->get('/meet-the-team')->assertRedirect(route('team'));
        $this->assertSame(
            '<p>Tips and <a href="/faqs">FAQs</a></p>',
            \App\Support\DeadLinks::strip('<p><a href="/category/travel-guide/">Tips</a> and <a href="/faqs">FAQs</a></p>'),
        );
    }

    public function test_survey_image_icons_are_shown_as_images_not_as_text(): void
    {
        $step = \App\Models\QuizStep::create(['key' => 'destination', 'question' => 'Where?', 'type' => 'tiles', 'sort' => 1, 'is_active' => true]);
        $step->options()->create(['label' => 'Switzerland', 'icon' => '/images/site/flag-switzerland.png', 'sort' => 1, 'is_active' => true]);

        $view = $this->blade('<x-hero-quiz/>');

        $view->assertSee('<img src="/images/site/flag-switzerland.png"', false);
        $view->assertDontSee('>/images/site/flag-switzerland.png<', false);
    }
}
