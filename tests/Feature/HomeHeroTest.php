<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_has_one_h1_and_the_quote_quiz_in_the_hero(): void
    {
        $this->seedContent();

        $home = $this->get('/')->assertOk()->assertSee('Authentic Scotland Experiences')->assertSee('Trip to Scotland')->getContent();
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $home));
        $this->assertStringContainsString('id="quiz-title"', $home);   // the quote quiz sits in the hero
    }

    public function test_the_go_germany_snapshot_pages_are_not_part_of_this_site(): void
    {
        foreach (['/test-home', '/hero-old', '/home-old-2', '/hero-section'] as $url) {
            $this->get($url)->assertNotFound();
        }
        $this->assertStringNotContainsString('hero-old', $this->get('/robots.txt')->getContent());
    }
}
