<?php

namespace Tests\Feature;

use App\Support\ReviewClaims;
use Tests\TestCase;

class ReviewClaimsTest extends TestCase
{
    public function test_old_review_figures_become_the_one_confirmed_claim(): void
    {
        $this->assertSame('4.9 · 182+ reviews', ReviewClaims::text('4.7 · 5,200+ reviews'));
        $this->assertSame('Based on 182+ reviews', ReviewClaims::text('Based on 456 reviews'));
        $this->assertSame('<p>24 reviews</p>', ReviewClaims::text('<p>24 reviews</p>')); // a tour card's own count
        $this->assertSame(['4.9 Star', 'Rated on Google'], ReviewClaims::data(['5 Star', 'Rated on Google']));
    }

    public function test_copied_pages_carry_no_other_review_claim(): void
    {
        foreach (glob(database_path('seeders/data/source/landings/*.php')) as $file) {
            $data = require $file;
            $this->assertSame($data, ReviewClaims::data($data), basename($file));
        }
    }
}
