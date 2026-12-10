<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * General FAQs, reviews, team and travel guides copied from goswisstours.com (database/seeders/data/source/swiss-content.json,
 * made by scripts/source-import/extract-swiss-content.mjs). Text only: `php artisan source:import` adds the photos.
 * Only fills what is missing, so admin edits survive. Safe to run again.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('seeders/data/source/swiss-content.json');
        if (! is_file($file)) {
            return;
        }
        $c = json_decode(file_get_contents($file), true);

        $general = fn () => Faq::withTrashed()->whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id');
        if (! $general()->exists()) {
            foreach ($c['faqs'] as $i => $f) {
                Faq::create(['question' => $f['q'], 'answer' => '<p>'.e($f['a']).'</p>', 'group' => $f['group'] ?? null, 'sort' => $i + 1, 'is_active' => true]);
            }
        }

        if (! Testimonial::withTrashed()->exists()) {
            foreach ($c['testimonials'] as $i => $t) {
                Testimonial::create(['name' => $t['name'], 'quote' => $t['quote'], 'source' => $t['source'], 'is_placeholder' => false, 'is_active' => true, 'sort' => $i + 1]);
            }
        }

        if (! TeamMember::withTrashed()->exists()) {
            foreach ($c['team'] as $i => $t) {
                TeamMember::create(['name' => $t['name'], 'role' => $t['role'], 'bio' => $t['bio'], 'sort' => $i + 1, 'is_active' => true]);
            }
        }

        foreach ($c['posts'] as $p) {
            Post::withTrashed()->firstOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => Str::limit(trim((string) $p['excerpt']), 480), 'body' => $p['body'], 'category' => $this->category((string) $p['category']),
                'is_published' => true, 'published_at' => $p['date'], 'seo_title' => $p['title'], 'meta_description' => Str::limit(trim((string) $p['excerpt']), 155),
            ]);
        }
    }

    /** Source blog category -> our Post::CATEGORIES value (null = uncategorised). */
    public static function category(string $c): ?string
    {
        return match (true) {
            (bool) preg_match('/self ?-?drive/i', $c) => 'Self Drive',
            (bool) preg_match('/chauffeur/i', $c) => 'Chauffeur Driven',
            (bool) preg_match('/coach/i', $c) => 'Coach Tours',
            (bool) preg_match('/rail/i', $c) => 'Rail Tours',
            (bool) preg_match('/travel ?guide/i', $c) => 'Travel Guide',
            default => null,
        };
    }
}
