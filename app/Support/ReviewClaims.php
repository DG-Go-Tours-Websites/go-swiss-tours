<?php

namespace App\Support;

/**
 * One review claim everywhere: 4.9, 182+ reviews (the Google Business Profile figures confirmed by the owner,
 * 2026-12-03). The copied pages carried several different numbers; this rewrites them. Per-tour review counts on
 * package cards are not touched.
 */
class ReviewClaims
{
    public const RATING = '4.9';

    public const COUNT = '182+';

    /** Site-wide counts seen on the source pages. */
    private const OLD_COUNTS = '1,200|5,200|240|246|456|382|391|586';

    public static function text(string $s): string
    {
        return preg_replace([
            '~(?<![\d,])(?:'.self::OLD_COUNTS.')\+?(?=\s+(?:verified\s+)?reviews)~i',
            '~(?<![\d.])(?:4\.7|5\.0)(?=\s*·\s*182\+)~u',
            '~(?<![\d.])(?:4\.9|5\.0)/5\.0(?=\s+Average)~i',
            '~(?<![\d.])5 Star\b(?=(?:\s|<[^>]*>)*Rated on Google)~i',
        ], [self::COUNT, self::RATING, self::RATING.'/5.0', self::RATING.' Star'], $s) ?? $s;
    }

    /** Same, for the nested arrays in pages.data. */
    public static function data(mixed $value): mixed
    {
        if (is_string($value)) {
            return self::text($value);
        }
        if (! is_array($value)) {
            return $value;
        }
        // stat columns are stored as ['5 Star', 'Rated on Google']
        if (($value[0] ?? null) === '5 Star' && ($value[1] ?? null) === 'Rated on Google') {
            $value[0] = self::RATING.' Star';
        }

        return array_map(self::data(...), $value);
    }
}
