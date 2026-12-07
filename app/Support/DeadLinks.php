<?php

namespace App\Support;

/** Blog posts copied from goswisstours.com link to pages that do not exist here: keep the words, drop the link. */
class DeadLinks
{
    private const PATHS = [
        'best-of-ireland-south', 'chauffeur-driven-haunted-ireland', 'chauffeur-driven-the-full-circle', 'chauffeur-driven-wild-atlantic-way',
        'coach-irish-classic-tour', 'coach-northern-welcome-tour', 'irelands-spiritual-tour', 'irish-gold',
        'self-drive-haunted-ireland', 'self-drive-historical-ireland', 'self-drive-honeymoon', 'self-drive-live-in-luxury',
        'self-drive-relaxed-pace-tour', 'self-drive-short-break-away', 'self-drive-the-full-circle', 'self-drive-wild-atlantic-way',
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
