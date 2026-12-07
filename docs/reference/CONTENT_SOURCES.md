# Content sources (goswisstours.com)

Content mode 2 (copy an existing website). Source: https://goswisstours.com/ (WordPress + Elementor), read through its public REST API (`/wp-json/wp/v2/{package,pages,posts,tour-type,categories,media}`) and the public pages on 2026-12-07. Text is copied as written (only HTML entities and whitespace normalised). The owner confirmed they hold the rights to the source content and images. Nothing was invented; anything the source does not state is listed in CONTENT_TO_CONFIRM.md.

## How it is loaded
- `php artisan source:import` (`App\Console\Commands\SourceImport`, idempotent, `--only=packages,landings,pages,faqs,team,testimonials,posts`, `--refresh` overwrites, `--no-images` skips photos) reads `database/seeders/data/source/*` and downloads each photo once from goswisstours.com/wp-content/uploads into `storage/app/source-cache` (stored as WebP in the media library; `media.original_name` keeps the `src:YYYY/MM/file` reference).
- The data files were produced by the scripts in `scripts/source-import/` (re-run them to refresh): `extract-swiss-packages.mjs` (the package pages: the REST body of a package is almost empty because Elementor builds the page, so each page is fetched and read), `extract-swiss-prices.mjs` (price cards on the tour-type pages, /packages/ and the home page), `extract-swiss-content.mjs` (FAQs, team, testimonials, posts, content pages), `build-swiss-landings.mjs` (landing pages), `fetch-seed-images.php` (shared site photos, `database/seed-images/sources.php`).

## Pages
| Source URL | Here | Notes |
|---|---|---|
| / | / | home (layout and text copied; `home.blade.php`) |
| /self-drive/, /chauffeur-driven/, /coach-tours/, /rail-tours/ | /tours/self-drive, /tours/chauffeur-driven, /tours/coach-tours, /tours/rail-tours | landing pages (`tour-{slug}`); the old URLs 301 here |
| /honeymoon/, /luxury-tours/, /small-group-tours/, /group-tours/, /escorted-tours/, /private-tours/, /senior-tours/, /women-tours/ | same path | landing pages, also the 8 Travel styles |
| /about-us/ | /about | 301 from /about-us |
| /why-us/ | /why-us | content page |
| /meet-our-team/ | /meet-our-team | 5 people with photos (the REST `team` posts are template text from another site and are not used) |
| /testimonials/ | /testimonials | 9 Google reviews (Emily T., Michael E., Robert N., Daniel G., Rachel N., Samuel R., Jessica M., David T., Ryan C.) |
| /frequently-asked-questions/ | /faqs | 22 questions (301 from the old URL and /faq) |
| /contact-us/ | /contact | contact details only; the form is our own |
| /terms-and-conditions/, /privacy-policy/ | same | text copied; starter text needing legal review |
| /blogs/ and 12 posts | /guides, /guides/{slug} | the source serves posts at /{slug}; that redirects (301) to /guides/{slug} |
| /packages/ and /package/{slug} | /packages, /packages/{slug} | 301 from /package/{slug} |

Not copied: the Elementor pop-ups and the JS-rendered survey (our own survey and forms are used), tracking codes, API keys, test/old pages.

## Packages (38)
| Package | Source | Tour type | Days | Price (was / from) |
|---|---|---|---|---|
| Swiss Glacier & Bernina Discovery: A 9-Day Scenic Tour | https://goswisstours.com/package/swiss-glacier-bernina-discovery-a-9-day-scenic-tour/ | rail-tours | 9 | $3887 / $3337 |
| Swiss Peaks, Villages & Railways | https://goswisstours.com/package/swiss-peaks-villages-railways/ | rail-tours | 9 | $4665 / $3845 |
| The Ultimate Swiss Panorama: A 15-Day Grand Tour | https://goswisstours.com/package/the-ultimate-swiss-panorama-a-15-day-grand-tour/ | rail-tours | 15 | $4443 / $3745 |
| Swiss Rail Legends: A 10-Day Alpine Journey | https://goswisstours.com/package/swiss-rail-legends-a-10-day-alpine-journey/ | rail-tours | 10 | $5432 / $4546 |
| The Glacier Express Panorama: 5-Day Alpine Escape | https://goswisstours.com/package/the-glacier-express-panorama-5-day-alpine-escape/ | rail-tours | 5 | $2556 / $1687 |
| The Grand Swiss Rail Experience | https://goswisstours.com/package/the-grand-swiss-rail-experience/ | rail-tours | 14 | $11554 / $10091 |
| The Grand Swiss Lakes & Rail Experience | https://goswisstours.com/package/the-grand-swiss-lakes-rail-experience/ | rail-tours | 10 | $5667 / $5195 |
| Swiss Alpine Wonders: A 10-Day Scenic Rail Adventure | https://goswisstours.com/package/swiss-alpine-wonders-a-10-day-scenic-rail-adventure/ | rail-tours | 10 | $5124 / $4578 |
| Swiss Peaks & Panorama: Classic 8-Day Rail Tour | https://goswisstours.com/package/swiss-peaks-panorama-classic-8-day-rail-tour/ | rail-tours | 8 | $4266 / $3584 |
| The Grand Swiss Panorama Journey | https://goswisstours.com/package/the-grand-swiss-panorama-journey/ | rail-tours | 8 | $5748 / $4246 |
| European Alpine Legends | https://goswisstours.com/package/european-alpine-legends/ | coach-tours | 12 | $5475 / $4928 |
| Swiss Heritage & Alpine Wonders | https://goswisstours.com/package/swiss-heritage-alpine-wonders/ | coach-tours | 14 | $7700 / $6548 |
| Imperial Austria & the Swiss Alps: A 13-Day Coach Journey | https://goswisstours.com/package/imperial-austria-the-swiss-alps-a-13-day-coach-journey/ | coach-tours | 13 | $4965 / $4572 |
| Switzerland Revealed: Alpine Landscapes, Lakeside Towns & Cultural Treasures | https://goswisstours.com/package/switzerland-revealed-alpine-landscapes-lakeside-towns-cultural-treasures/ | coach-tours | 7 | $3626 / $3082 |
| Beyond the Swiss Peaks: A Journey of Culture & Scenery | https://goswisstours.com/package/beyond-the-swiss-peaks-a-journey-of-culture-scenery/ | coach-tours | 8 | $4280 / $3938 |
| Switzerland Through the Seasons: Cities, Lakes & Alpine Heritage | https://goswisstours.com/package/switzerland-through-the-seasons-cities-lakes-alpine-heritage/ | coach-tours | 9 | $4311 / $4050 |
| Grand Rail & Road | https://goswisstours.com/package/grand-rail-road/ | coach-tours | 8 | $4905 / $4660 |
| Zermatt to St. Moritz: A 9-Day Swiss Coach Journey | https://goswisstours.com/package/zermatt-to-st-moritz-a-9-day-swiss-coach-journey/ | coach-tours | 9 | $4275 / $3848 |
| Exclusive Swiss Lakes Retreat | https://goswisstours.com/package/exclusive-swiss-lakes-retreat/ | chauffeur-driven | 9 | $5518 / $4690 |
| Zurich to the Alps: First-Class Adventure | https://goswisstours.com/package/zurich-to-the-alps-first-class-adventure/ | chauffeur-driven | 6 | $4270 / $3928 |
| The Ultimate Chauffeured Alps Experience | https://goswisstours.com/package/the-ultimate-chauffeured-alps-experience/ | chauffeur-driven | 6 | none on source |
| The Ultimate Swiss Lakes Experience | https://goswisstours.com/package/the-ultimate-swiss-lakes-experience/ | chauffeur-driven | 7 | $4558 / $4284 |
| Private Lakes & Peaks | https://goswisstours.com/package/private-lakes-peaks/ | chauffeur-driven | 8 | $5096 / $4690 |
| Ultimate Chauffeured Route | https://goswisstours.com/package/ultimate-chauffeured-route/ | chauffeur-driven | 10 | $5542 / $5264 |
| Swiss Alpine Panorama: An Unforgettable Journey | https://goswisstours.com/package/swiss-alpine-panorama-an-unforgettable-journey/ | chauffeur-driven | 9 | $5082 / $4574 |
| Swiss Peaks and Valleys – Private Chauffeur Tour | https://goswisstours.com/package/swiss-peaks-and-valleys-private-chauffeur-tour/ | chauffeur-driven | 10 | $5415 / $4874 |
| Majestic Switzerland VIP Journey | https://goswisstours.com/package/majestic-switzerland-vip-journey/ | chauffeur-driven | 10 | $5128 / $4872 |
| Grand Private Switzerland Journey | https://goswisstours.com/package/grand-private-switzerland-journey/ | chauffeur-driven | 7 | $3720 / $3348 |
| Swiss Lakes, Historic Towns & Alpine Peaks: A Self-Drive Journey | https://goswisstours.com/package/swiss-lakes-historic-towns-alpine-peaks-a-self-drive-journey/ | self-drive | 9 | $2605 / $2345 |
| Scenic Swiss Self-Drive Adventure: Zurich to the Alps | https://goswisstours.com/package/scenic-swiss-self-drive-adventure-zurich-to-the-alps/ | self-drive | 6 | $2046 / $1964 |
| From Lucerne to the Matterhorn: A Swiss Alpine Escape | https://goswisstours.com/package/from-lucerne-to-the-matterhorn-a-swiss-alpine-escape/ | self-drive | 6 | $2159 / $1988 |
| The Swiss Scenic Escape: From City Streets to Mountain Peaks | https://goswisstours.com/package/the-swiss-scenic-escape-from-city-streets-to-mountain-peaks/ | self-drive | 7 | $2255 / $2142 |
| Swiss Lakes & Alpine Peaks Self-Drive Journey | https://goswisstours.com/package/swiss-lakes-alpine-peaks-self-drive-journey/ | self-drive | 8 | $2549 / $2345 |
| Switzerland by Road: An Alpine Self-Drive Experience | https://goswisstours.com/package/switzerland-by-road-an-alpine-self-drive-experience/ | self-drive | 10 | $2924 / $2632 |
| Switzerland by Scenic Roads: An Alpine Journey Through Lakes, Villages & Mountain Landscapes | https://goswisstours.com/package/switzerland-by-scenic-roads-an-alpine-journey-through-lakes-villages-mountain-landscapes/ | self-drive | 9 | $3050 / $2287 |
| Switzerland by Road: Lakes, Villages & Alpine Wonders | https://goswisstours.com/package/switzerland-by-road-lakes-villages-alpine-wonders/ | self-drive | 10 | $3105 / $2437 |
| Ultimate Switzerland Self-Drive: A 10-Day Cultural & Scenic Tour | https://goswisstours.com/package/ultimate-switzerland-self-drive-a-10-day-cultural-scenic-tour/ | self-drive | 10 | $3480 / $2436 |
| Swiss Highlights Self-Drive | https://goswisstours.com/package/swiss-highlights-self-drive/ | self-drive | 7 | $2099 / $1674 |

## Other facts taken from the source
- Contact: +1 866-217-7324 (header), +1 978-951-2191 (footer), info@goswisstours.com, Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW; hours Mon-Fri 9-7, Sat 10-4, Sun closed; Facebook https://www.facebook.com/goswisstours/.
- Hero stats 120 Switzerland locations, 89 personalized tours, 15 professional guides; "Excellent • 182+ Reviews on Google".
- Palette and fonts: Gilda Display (headings) and Lato (text) from the site's CSS; logo and favicon from the site's uploads.
- Partner logos: the 9 on the source home page (`public/images/partners/*.webp`).
- Duplicate posts kept as on the source: comfort-community-and-scenic-beauty-inside-our-switzerland-coach-experiences-2, self-drive-vs-chauffeur-driven-tours-in-switzerland-which-style-suits-you-best-3, self-drive-vs-chauffeur-driven-tours-in-switzerland-which-style-suits-you-best-2, self-drive-tours-in-switzerland-freedom-without-the-planning-stress-2.
