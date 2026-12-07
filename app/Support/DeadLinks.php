<?php

namespace App\Support;

/** Blog posts copied from goswisstours.com link to pages that do not exist here: keep the words, drop the link. */
class DeadLinks
{
    private const PATHS = [
        'category/[a-z0-9-]+', '\d{4}/\d{2}/\d{2}',
    ];

    public static function strip(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $dead = '(?:wp-content/[^"]*|(?:'.implode('|', self::PATHS).')/?(?:[?#][^"]*)?)';

        return preg_replace('~<a\b[^>]*?\bhref="(?:https?://(?:www\.)?goswisstours\.com)?/'.$dead.'"[^>]*>(.*?)</a>~is', '$1', $html);
    }
}
