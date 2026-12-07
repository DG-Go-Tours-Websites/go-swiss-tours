<?php

// Photos used by the design (home page, header, destinations, travel styles). Every one is an upload on goswisstours.com
// (the owner confirmed the rights to the source content and images, 2026-12-07). stem => [path under /wp-content/uploads/, alt text].
// `php scripts/source-import/fetch-seed-images.php` downloads them to database/seed-images/{stem}.jpg and writes credits.json;
// ImageSeeder / `php artisan images:import-seed` import them into the media library. Page, package and post photos
// are imported by `php artisan source:import` instead ("src:" references).
return [
    'gst-hero' => ['2026/04/hero-image-11.webp', 'Swiss Alps landscape behind the Go Swiss Tours home page'],
    'gst-about-1' => ['2026/01/about-us-pic.jpg', 'Switzerland scenery from the Go Swiss Tours about section'],
    'gst-about-2' => ['2026/01/about-us-1-1.png', 'Swiss town and mountains from the Go Swiss Tours about section'],
    'gst-about-3' => ['2026/04/swiss-hero-1.webp', 'Alpine view in Switzerland'],
    'gst-type-self-drive' => ['2026/07/self-drive-tours-6a5dd25536c0a.webp', 'A car on a Swiss mountain road, for Self Drive tours'],
    'gst-type-chauffeur' => ['2026/07/chauffeur-driven-tours-6a5dd253d9db0.webp', 'A chauffeur-driven car in Switzerland, for Chauffeur Driven tours'],
    'gst-type-coach' => ['2026/07/coach-tours-6a5dd253d9eba.webp', 'A touring coach in Switzerland, for Coach Tours'],
    'gst-type-rail' => ['2026/08/Featured-Image-10.webp', 'A scenic Swiss railway, for Rail Tours'],
    'gst-band-adventure' => ['2025/09/bg.webp', 'Swiss mountain landscape behind the Embark on Your Next Adventure section'],
    'gst-mega-whyus' => ['2026/03/Hero-Image-16.webp', 'Why choose Go Swiss Tours'],
    'gst-mega-team' => ['2025/10/team-4.webp', 'The Go Swiss Tours team'],
    'gst-mega-testimonial' => ['2026/02/hero-image-15.webp', 'Go Swiss Tours travelers on a trip in Switzerland'],
    'gst-mega-blog' => ['2026/02/hero-image-14.webp', 'The Go Swiss Tours travel blog'],
    'place-st-moritz' => ['2025/09/St.-Moritz-scaled.webp', 'St. Moritz and its lake in the Swiss Alps'],
    'place-zermatt' => ['2025/09/Matterhorn-Zermatt-1.webp', 'The Matterhorn above Zermatt'],
    'place-lucerne' => ['2025/09/Lucerne-1.webp', 'Lucerne and Lake Lucerne'],
    'place-montreux' => ['2025/09/Lake-Geneva-Montreux-1.webp', 'Lake Geneva at Montreux'],
    'place-jungfrau' => ['2025/09/Jungfraubahn-Jungfrau.webp', 'The Jungfraubahn railway in the Jungfrau region'],
    'place-bern' => ['2025/09/Bern-Old-Town.webp', 'The old town of Bern'],
    'place-wengen' => ['2025/09/wengen-switzerland-6a5ddc5a8f41f.webp', 'Wengen in the Bernese Oberland'],
    'style-honeymoon' => ['2026/03/lakes-peaks-route-69cbae9172485.webp', 'A scenic lakes and peaks route for honeymoon tours'],
    'style-luxury' => ['2026/03/private-swiss-highlights-69cbb928a52eb.webp', 'Private Swiss highlights for luxury tours'],
    'style-small-group' => ['2026/03/hero-image-23.webp', 'A Swiss landscape for small group tours'],
    'style-group' => ['2026/03/hero-image-24.webp', 'A Swiss landscape for group tours'],
    'style-escorted' => ['2026/03/hero-image-25.webp', 'A Swiss landscape for escorted tours'],
    'style-private' => ['2026/03/exclusive-lakes-retreat-69cbb925ec0ce-1.webp', 'An exclusive Swiss lakes retreat for private tours'],
    'style-senior' => ['2026/03/hero-image-27.webp', 'A Swiss landscape for senior tours'],
    'style-women' => ['2026/03/hero-image-28.webp', 'A Swiss landscape for women tours'],
];
