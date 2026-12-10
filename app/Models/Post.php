<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use \App\Concerns\LogsActivity;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    public const CATEGORIES = ['Travel Guide', 'Self Drive', 'Chauffeur Driven', 'Coach Tours', 'Rail Tours'];

    protected $guarded = [];

    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime', 'noindex' => 'boolean'];

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->where('published_at', '<=', now())->orderByDesc('published_at');
    }

    /** "Our Articles" cards: the newest posts of $category (home: Travel Guide; tour type pages: their own category, as goswisstours.com shows); else the newest posts. */
    public static function featuredArticles(int $n = 3, string $category = 'Travel Guide')
    {
        $guides = static::published()->where('category', $category)->take($n)->get();

        return $guides->count() >= $n ? $guides : static::published()->take($n)->get();
    }
}
