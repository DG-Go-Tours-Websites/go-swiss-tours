<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The header copies goswisstours.com: top bar, then Home, Self Drive, Chauffeur Driven, Coach Tours, About (mega menus of photo cards). */
class MainMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_matches_goswisstours_order_and_mega_menus(): void
    {
        $this->seedContent();
        $html = $this->get('/about')->assertOk()->getContent();

        $desktop = substr($html, strpos($html, 'aria-label="Main"'), 20000);
        $order = array_map(fn ($l) => strpos($desktop, $l), ['>Home</a>', '>Self Drive</a>', '>Chauffeur Driven</a>', '>Coach Tours</a>', '>About</a>']);
        $this->assertSame($order, array_values(array_filter($order, 'is_int')), 'every item is there');
        $sorted = $order; sort($sorted);
        $this->assertSame($sorted, $order, 'in the source order');

        foreach (['mega-self', 'mega-chauffeur', 'mega-coach', 'mega-about'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        foreach (['Scotland Tours', 'England Tours', 'Wales Tours', 'Private Escorted Tours', 'Scotland and Ireland Tours', 'Meet The Team', 'Terms and Conditions'] as $card) {
            $this->assertStringContainsString($card, $html);
        }
        // top bar: contact details from Site settings and the two call-to-actions
        $this->assertStringContainsString('Get $1,000 Off', $html);
        $this->assertStringContainsString('Start Your Adventure', $html);
        $this->assertMatchesRegularExpression('#id="mobile-menu".*?>Home</a>#s', $html);
    }
}
