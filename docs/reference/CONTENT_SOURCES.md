# Content sources (goscottishtours.com)

Content mode 2 (copy an existing website). Source: https://goscottishtours.com/ (WordPress + Elementor), read through its public REST API and pages on 2026-11-30. Text is copied as written (only HTML entities, whitespace and page-builder markup were normalised). Photos are reused with the owner's confirmation (2026-11-30: the company holds the rights). Extracted data: `database/seeders/data/source/{packages,posts,pages}.json`; scripts: `scripts/source-import/*.mjs`.

Decisions (owner, 2026-11-30): copy all 46 packages (incl. Ireland, England, Wales, Britain), all 94 blog posts, skip the 151 `pmt_package` custom client itineraries. Then (same day): copy the design and content of all internal pages too.

## How the internal pages were copied (2026-11-30)
The header and footer stay the new goscottishtours.com home-page design on every page (the source's older inner pages still use its previous header/footer). Page bodies were rebuilt in this codebase in three templates:
- **Landing pages** (the source's new design: hero + survey, stats band, intro, package grid, "Want a fully customized...", dark "Why travellers choose...", With us vs Doing it yourself, FAQ, reviews, features, three journeys, how it works, organizer discount, early-bird): `selfdrive`, `chauffeur-driven`, `coach-tours` (shown at `/tours/{type}`, page keys `tour-*`) and `/honeymoon`, `/luxury-tours`, `/private-tours`, `/escorted-tours`, `/group-tours`, `/small-group-tours`, `/scotland-coach-tours`, `/scotland-and-ireland-tours`. The copy was transcribed section by section into `database/seeders/data/source/landings/{slug}.php` (one typed section per block; photos as `src:YYYY/MM/file`). View: `landing/show.blade.php` + `landing/sections/{type}.blade.php`.
- **Content pages** (the source's older layout: survey hero "Find the best value vacation / Trip to Scotland", text column + "More reasons to choose us" sidebar, packages, testimonials, Contact Us Today): England, Wales, England/Wales chauffeur driven, Private Escorted, Large/Small Group, Discover Scotland, the older itinerary pages (Signature Scotland, Scottish Dream ...), Solo / Senior / Women tours, the two $1,000-off deal pages, the Ireland golf/guide pages. Extracted with `php scripts/source-import/extract-page-content.php` into `page-content.json` (main column only; hero, sidebar, testimonial carousels, Google widget, "Contact Us Today" and buttons are dropped because the site renders them) and served at `/{slug}` by `pages/content.blade.php` (layout `layouts/inner.blade.php`).
- **Own pages restyled to the source layout**: About (text from /about-us), Contact (/contact-us), FAQs (the 15 questions from /frequently-asked-questions), Testimonials (/testimonial: Google reviews + cards), Meet Our Team (/travel-agents: 12 consultants with their "See more" bios), Terms, Privacy, Blog index (/blogs) and posts, package pages (/package/*: day accordion with two photos per day, Highlights / Overnights / Package Includes tabs; day photos re-read per day by `extract-day-images.mjs`).
- Source URLs redirect (301) here: `/about-us`, `/contact-us`, `/frequently-asked-questions`, `/testimonial`, `/guest-reviews-ratings`, `/travel-agents`, `/blogs`, `/selfdrive`, `/chauffeur-driven`, `/coach-tours`, `/package/{slug}`, `/YYYY/MM/DD/{post}`.
- `php artisan source:import` loads all of it (and downloads the photos once into `storage/app/source-cache`). Not copied: the Elementor pop-ups (quote forms are our own), test/old/thank-you pages, the "N people booked this month" counters, the per-package "5.0 · N customer reviews" lines, the Google Maps iframe (a link instead).

## Packages (47)
| Package | Source | Tour type | Days | Price (was / from) |
|---|---|---|---|---|
| Icons of England | https://goscottishtours.com/package/icons-of-england/ | coach-tours, england, wales | 6 | none on source |
| A Grand British Journey | https://goscottishtours.com/package/a-grand-british-journey/ | coach-tours, england, wales | 13 | none on source |
| Royal England | https://goscottishtours.com/package/royal-england/ | coach-tours, england, wales | 8 | none on source |
| Timeless England | https://goscottishtours.com/package/timeless-england-3/ | coach-tours, england, wales | 9 | none on source |
| An Immersive English Escape | https://goscottishtours.com/package/an-immersive-english-escape/ | coach-tours, england, wales | 14 | none on source |
| Timeless Britain | https://goscottishtours.com/package/timeless-britain/ | coach-tours, england, wales | 10 | none on source |
| Grand Tour of Britain & Ireland | https://goscottishtours.com/package/grand-tour-of-britain-ireland/ | coach-tours, england, wales | 14 | none on source |
| Scenic Britain: Castles, Countryside & Culture | https://goscottishtours.com/package/scenic-britain-castles-countryside-culture/ | coach-tours, england, wales | 7 | none on source |
| A Journey Through Britain | https://goscottishtours.com/package/a-journey-through-britain/ | coach-tours, england, wales | 9 | none on source |
| Scottish Explorer | https://goscottishtours.com/package/scottish-explorer/ | coach-tours, scotland-tours | 5 | none on source |
| Scottish Dreamscape | https://goscottishtours.com/package/scottish-dreamscape/ | coach-tours, scotland-tours | 8 | none on source |
| Isles & Glens of Scotland | https://goscottishtours.com/package/isles-glens-of-scotland/ | coach-tours, scotland-tours | 12 | none on source |
| Scotland Day Tours | https://goscottishtours.com/package/scotland-day-tours/ | coach-tours, scotland-tours | 6 | none on source |
| Journey through Scotland & Ireland | https://goscottishtours.com/package/journey-through-scotland-ireland/ | coach-tours, scotland-and-ireland-tours | 11 | none on source |
| Scotland & Ireland Highlights | https://goscottishtours.com/package/scotland-ireland-highlights/ | coach-tours, scotland-and-ireland-tours | 10 | none on source |
| Scottish & Irish Treasures | https://goscottishtours.com/package/scottish-irish-treasures/ | coach-tours, scotland-and-ireland-tours | 15 | none on source |
| Scotland & Ireland Explorer | https://goscottishtours.com/package/scotland-ireland-explorer/ | coach-tours, scotland-and-ireland-tours | 7 | none on source |
| Legends of Scotland & Ireland | https://goscottishtours.com/package/legends-of-scotland-ireland/ | coach-tours, scotland-and-ireland-tours | 13 | none on source |
| The Emerald & Highland Experience (added 2026-12-04) | https://goscottishtours.com/package/the-emerald-highland-experience/ | coach-tours, scotland-and-ireland-tours | 13 | none on source |
| Wales Uncovered (5 Days) | https://goscottishtours.com/package/wales-uncovered/ | self-drive, wales | 5 | none on source |
| Chauffeured Tour through the Heart of Wales (5 Days) | https://goscottishtours.com/package/chauffeured-tour-through-the-heart-of-wales/ | chauffeur-driven, wales-chauffeur-driven, wales | 5 | none on source |
| Wonders of Wales: A Chauffeured Journey (10 Days) | https://goscottishtours.com/package/wonders-of-wales-a-chauffeured-journey/ | chauffeur-driven, wales, wales-chauffeur-driven | 10 | none on source |
| Chauffeured Charm: Oxford, Cotswolds and Bath (9 Days) | https://goscottishtours.com/package/chauffeured-charm-oxford-cotswolds-and-bath/ | chauffeur-driven, england, england-chauffeur-driven | 9 | none on source |
| Majestic North: Chauffeured Landscapes of Yorkshire & the Lakes (11 Days) | https://goscottishtours.com/package/majestic-north-chauffeured-landscapes-of-yorkshire-the-lakes/ | chauffeur-driven, england, england-chauffeur-driven | 11 | none on source |
| Grand Chauffeured Journey Through England, Scotland & Wales (12 Days) | https://goscottishtours.com/package/grand-chauffeured-journey-through-england-scotland-wales/ | chauffeur-driven, england, england-chauffeur-driven | 12 | none on source |
| Discover Pembrokeshire & South Wales (10 Days) | https://goscottishtours.com/package/discover-pembrokeshire-south-wales/ | self-drive, wales | 10 | none on source |
| Timeless England (9 Days) | https://goscottishtours.com/package/timeless-england/ | england, self-drive | 9 | none on source |
| Historic & Scenic England (11 Days) | https://goscottishtours.com/package/historic-scenic-england/ | england, self-drive | 11 | none on source |
| Highlights of Britain (12 Days) | https://goscottishtours.com/package/highlights-of-britain/ | england, self-drive | 12 | none on source |
| Chauffeured The Outlander Scotland (Private) (7 Days) | https://goscottishtours.com/package/chauffeured-the-outlander-scotland-private/ | chauffeur-driven | 7 | none on source |
| Chauffeured Signature Scotland & The Orkney Islands (Private) (12 Days) | https://goscottishtours.com/package/chauffeured-signature-scotland-the-orkney-islands-private/ | chauffeur-driven | 12 | none on source |
| Chauffeured Essential Scotland (Private) (7 Days) | https://goscottishtours.com/package/chauffeured-essential-scotland-private/ | chauffeur-driven | 7 | none on source |
| Chauffeured Essential Scotland – Express (Private) (5 Days) | https://goscottishtours.com/package/chauffeured-essential-scotland-express-private/ | chauffeur-driven | 5 | $3293 / $2799 |
| Chauffeured Best of Scotland (Private) (14 Days) | https://goscottishtours.com/package/chauffeured-best-of-scotland-private/ | chauffeur-driven | 14 | $6234 / $5299 |
| Chauffeured Best of Scotland at Leisure (Private) (14 Days) | https://goscottishtours.com/package/chauffeured-best-of-scotland-at-leisure-private/ | chauffeur-driven | 14 | $7646 / $6499 |
| Chauffeured Signature Scotland at Leisure (Private) (14 Days) | https://goscottishtours.com/package/chauffeured-signature-scotland-at-leisure-private/ | chauffeur-driven | 14 | $5411 / $4599 |
| Chauffeured Scottish Highlands and Skye (Private) (8 Days) | https://goscottishtours.com/package/chauffeured-scottish-highlands-and-skye-private/ | chauffeur-driven | 8 | $1149 / $2799 |
| Chauffeured Signature Scotland (Private) (10 Days) | https://goscottishtours.com/package/chauffeured-signature-scotland-private/ | chauffeur-driven | 10 | $4116 / $3499 |
| The Outlander Scotland (7 Days) | https://goscottishtours.com/package/the-outlander-scotland-self-drive/ | scotland-tours, self-drive | 7 | $1149 / $999 |
| Signature Scotland & The Orkney Islands (12 Days) | https://goscottishtours.com/package/signature-scotland-the-orkney-islands-self-drive/ | scotland-tours, self-drive | 12 | $1839 / $1599 |
| Essential Scotland (7 Days) | https://goscottishtours.com/package/essential-scotland-self-drive/ | self-drive | 7 | none on source |
| Essential Scotland – Express (5 Days) | https://goscottishtours.com/package/essential-scotland-express-self-drive/ | scotland-tours, self-drive | 5 | $579 / $499 |
| Best of Scotland (14 Days) | https://goscottishtours.com/package/best-of-scotland-self-drive/ | self-drive | 14 | $2299 / $1999 |
| Best of Scotland at Leisure (17 Days) | https://goscottishtours.com/package/best-of-scotland-at-leisure-self-drive/ | self-drive | 17 | $2759 / $2399 |
| Signature Scotland at Leisure (14 Days) | https://goscottishtours.com/package/signature-scotland-at-leisure-self-drive/ | scotland-tours, self-drive | 14 | $2069 / $1799 |
| Scottish Highlands and Skye (10 Days) | https://goscottishtours.com/package/scottish-highlands-and-skye-self-drive/ | scotland-tours, self-drive | 10 | $1149 / $999 |
| Signature Scotland (10 Days) | https://goscottishtours.com/package/signature-scotland-self-drive/ | scotland-tours, self-drive | 10 | $1379 / $1199 |

## Pages (68)
| Page | Source | Words | Copy? |
|---|---|---|---|
| About Us | https://goscottishtours.com/about-us/ | 723 | yes |
| Best of Scotland at Leisure – chauffeur driven | https://goscottishtours.com/best-of-scotland-at-leisure-chauffeur-driven/ | 2501 | yes |
| Best of Scotland – chauffeur driven | https://goscottishtours.com/best-of-scotland-chauffeur-driven/ | 1900 | yes |
| Blogs | https://goscottishtours.com/blogs/ | 577 | yes |
| Chauffeur Driven | https://goscottishtours.com/chauffeur-driven/ | 1873 | yes |
| Coach Tours | https://goscottishtours.com/coach-tours/ | 1118 | yes |
| Coach Tours | https://goscottishtours.com/coach-tours-old/ | 1196 | no (test, old, thank-you or internal page) |
| Contact Us | https://goscottishtours.com/contact-us/ | 423 | yes |
| Directory | https://goscottishtours.com/directory/ | 1 | no (test, old, thank-you or internal page) |
| Discover Scotland | https://goscottishtours.com/discover-scotland/ | 2435 | yes |
| England | https://goscottishtours.com/england/ | 801 | yes |
| England – Chauffeur Driven | https://goscottishtours.com/england-chauffeur-driven/ | 773 | yes |
| Escorted Tours | https://goscottishtours.com/escorted-tours/ | 1743 | yes |
| Escorted Tours Old | https://goscottishtours.com/escorted-tours-old/ | 1570 | no (test, old, thank-you or internal page) |
| Frequently Asked Questions | https://goscottishtours.com/frequently-asked-questions/ | 1028 | yes |
| Go Irish Golf | https://goscottishtours.com/go-irish-golf/ | 1133 | yes |
| Golf Courses | https://goscottishtours.com/golf-courses/ | 304 | yes |
| Group Payment | https://goscottishtours.com/group-payment/ | 897 | no (test, old, thank-you or internal page) |
| Group Tours | https://goscottishtours.com/group-tours/ | 1991 | yes |
| Group Trips | https://goscottishtours.com/group-trips/ | 1053 | yes |
| Guest Reviews &amp; Ratings | https://goscottishtours.com/guest-reviews-ratings/ | 202 | yes |
| Signature Scotland – Selfdrive | https://goscottishtours.com/haunted-ireland-chauffuer-driven/ | 1248 | yes |
| Home | https://goscottishtours.com/home-old/ | 1907 | no (test, old, thank-you or internal page) |
| Home | https://goscottishtours.com/ | 1799 | no (test, old, thank-you or internal page) |
| Honeymoon | https://goscottishtours.com/honeymoon/ | 2066 | yes |
| Large Group | https://goscottishtours.com/large-group/ | 2994 | yes |
| Luxury Tours | https://goscottishtours.com/luxury-tours/ | 1819 | yes |
| PMT Packages | https://goscottishtours.com/pmt-packages/ | 801 | no (test, old, thank-you or internal page) |
| Privacy Policy | https://goscottishtours.com/privacy-policy/ | 883 | yes |
| Chauffeur Driven | https://goscottishtours.com/private-escorted/ | 1575 | yes |
| Private Tours | https://goscottishtours.com/private-tours/ | 1869 | yes |
| sample itinerary Landing Page | https://goscottishtours.com/sample-itinerary-landing-page/ | 3632 | no (test, old, thank-you or internal page) |
| Scotland and Ireland Tours | https://goscottishtours.com/scotland-and-ireland-tours/ | 2001 | yes |
| Scotland and Ireland Tours | https://goscottishtours.com/scotland-and-ireland-tours-old/ | 326 | no (test, old, thank-you or internal page) |
| Scotland Coach Tour | https://goscottishtours.com/scotland-coach-tours/ | 2334 | yes |
| Scotland Tour | https://goscottishtours.com/scotland-tour-old/ | 542 | no (test, old, thank-you or internal page) |
| Scottish Clans &amp; Castles | https://goscottishtours.com/scottish-clans-castles/ | 1095 | yes |
| Scottish Dream | https://goscottishtours.com/scottish-dream/ | 996 | yes |
| Scottish Highlands and Skye-Private – chauffeur driven | https://goscottishtours.com/scottish-highlands-and-skye-private-chauffeur-driven/ | 1404 | yes |
| Scottish Isles &amp; Glens | https://goscottishtours.com/scottish-isles-glens/ | 1161 | yes |
| Scottish Supreme | https://goscottishtours.com/scottish-supreme/ | 463 | yes |
| Self Drive | https://goscottishtours.com/self-drive-old/ | 1572 | no (test, old, thank-you or internal page) |
| Selfdrive | https://goscottishtours.com/selfdrive/ | 1913 | yes |
| Signature Scotland | https://goscottishtours.com/signature-scotland/ | 1665 | yes |
| Signature Scotland at Leisure – chauffeur driven | https://goscottishtours.com/signature-scotland-at-leisure-chauffeur-driven/ | 2022 | yes |
| Signature Scotland – chauffeur driven | https://goscottishtours.com/signature-scotland-chauffeur-driven/ | 1665 | yes |
| Signature Scotland & The Orkney Islands – chauffeur driven | https://goscottishtours.com/signature-scotland-the-orkney-islands/ | 1095 | yes |
| Simple itinerary | https://goscottishtours.com/simple-itinerary/ | 1284 | no (test, old, thank-you or internal page) |
| Small Group | https://goscottishtours.com/small-group/ | 196 | yes |
| Small Group Tours | https://goscottishtours.com/small-group-tours/ | 1915 | yes |
| Solo Tours | https://goscottishtours.com/solo-tours/ | 1808 | yes |
| Terms and Conditions | https://goscottishtours.com/terms-and-conditions/ | 1393 | yes |
| Test | https://goscottishtours.com/test/ | 253 | no (test, old, thank-you or internal page) |
| Test | https://goscottishtours.com/test-3/ | 1 | no (test, old, thank-you or internal page) |
| Test Page | https://goscottishtours.com/test-page/ | 344 | no (test, old, thank-you or internal page) |
| Testimonial | https://goscottishtours.com/testimonial/ | 1065 | yes |
| Thank you | https://goscottishtours.com/thank-you/ | 181 | no (test, old, thank-you or internal page) |
| Thank you – checklist | https://goscottishtours.com/thank-you-checklist/ | 194 | no (test, old, thank-you or internal page) |
| Thank you for magazine copy | https://goscottishtours.com/thank-you-for-magazine-copy/ | 238 | no (test, old, thank-you or internal page) |
| The Best All-Inclusive Scotland Deals – Unbeatable Value, Zero Hassle | https://goscottishtours.com/the-best-all-inclusive-scotland-deals-unbeatable-value-zero-hassle/ | 1958 | yes |
| The Outlander Scotland – chauffeur driven | https://goscottishtours.com/the-outlander-scotland/ | 1169 | yes |
| The Ultimate Scotland Group Adventure – Limited Spots Available! | https://goscottishtours.com/the-ultimate-scotland-group-adventure-limited-spots-available/ | 2457 | yes |
| Things to do | https://goscottishtours.com/things-to-do/ | 1236 | yes |
| Tours for Senior | https://goscottishtours.com/tours-for-senior/ | 2037 | yes |
| Tours for Women | https://goscottishtours.com/tours-for-women/ | 1955 | yes |
| Travel Agents | https://goscottishtours.com/travel-agents/ | 1265 | yes |
| Wales | https://goscottishtours.com/wales/ | 580 | yes |
| Wales – Chauffeur Driven | https://goscottishtours.com/wales-chauffeur-driven/ | 676 | yes |

## Blog posts (94)
| Post | Source | Date | Category |
|---|---|---|---|
| What to Expect on a Small-Group Scotland Tour | https://goscottishtours.com/2026/02/05/what-to-expect-on-a-small-group-scotland-tour/ | 2026-02-05 | Escorted/Private Tours |
| Why Escorted Tours Make Scotland Easier | https://goscottishtours.com/2026/02/05/why-escorted-tours-make-scotland-easier/ | 2026-02-05 | Escorted/Private Tours |
| Top 5 Tour Styles for Women Traveling in Scotland | https://goscottishtours.com/2025/05/27/top-5-tour-styles-for-women-traveling-in-scotland/ | 2025-05-27 | Tours for Women |
| Why Scotland Is the Ultimate Destination for Women Travelers | https://goscottishtours.com/2025/05/27/why-scotland-is-the-ultimate-destination-for-women-travelers/ | 2025-05-27 | Tours for Women |
| Top 5 Solo Tour Styles in Scotland: Which One Fits You Best? | https://goscottishtours.com/2025/05/26/top-5-solo-tour-styles-in-scotland-which-one-fits-you-best/ | 2025-05-26 | Solo Tours |
| Why Scotland Is the Perfect Destination for Solo Travelers | https://goscottishtours.com/2025/05/26/why-scotland-is-the-perfect-destination-for-solo-travelers/ | 2025-05-26 | Solo Tours |
| Top 5 Tour Styles for Seniors Traveling in Scotland | https://goscottishtours.com/2025/05/23/top-5-tour-styles-for-seniors-traveling-in-scotland/ | 2025-05-23 | Tours for Senior |
| Why Scotland Is the Ultimate Destination for Senior Travelers | https://goscottishtours.com/2025/05/23/why-scotland-is-the-ultimate-destination-for-senior-travelers/ | 2025-05-23 | Tours for Senior |
| How Irish Bachelor Parties are Celebrated: A Guide from GoIrishTours | https://goscottishtours.com/2024/03/15/irish-bachelor-parties/ | 2024-03-15 | BLOG |
| Ireland Stag Party planner | https://goscottishtours.com/2023/07/13/ireland-stag-party-planner/ | 2023-07-13 | Uncategorized |
| The Ultimate Guide to Planning an Unforgettable Bachelor Party in Ireland | https://goscottishtours.com/2023/04/27/bachelors-party-in-ireland/ | 2023-04-27 | Uncategorized |
| 11 Day Driftwood Discover Ireland Tour | https://goscottishtours.com/2020/07/01/11-day-driftwood-discover-ireland-tour/ | 2020-07-01 | Coach - Small Group Tours |
| Scenery and Photo Opportunities | https://goscottishtours.com/2019/04/01/scenery-photo-opportunities/ | 2019-04-01 | Uncategorized |
| National Parks and Nature | https://goscottishtours.com/2019/04/01/national-parks-nature/ | 2019-04-01 | BLOG |
| Culture, Arts and Music | https://goscottishtours.com/2019/04/01/culture-arts-music/ | 2019-04-01 | BLOG |
| Castles and Gardens | https://goscottishtours.com/2019/04/01/castles-and-gardens/ | 2019-04-01 | BLOG |
| Spiritual and Religious Sites | https://goscottishtours.com/2019/03/29/spiritual-religious-sites/ | 2019-03-29 | BLOG |
| History & Folklore | https://goscottishtours.com/2019/03/29/history-folklore/ | 2019-03-29 | BLOG |
| Hidden Gems and Curios | https://goscottishtours.com/2019/03/29/hidden-gems-curios/ | 2019-03-29 | BLOG |
| Haunted Hotspots | https://goscottishtours.com/2019/03/29/haunted-hotspots/ | 2019-03-29 | BLOG |
| Food & Drink | https://goscottishtours.com/2019/03/12/food-drink/ | 2019-03-12 | BLOG |
| Best of Britain 9 to 10 Days | https://goscottishtours.com/2018/05/31/best-britain-9-10-days/ | 2018-05-31 | Coach - Britain Tour |
| Scenic Britain 11 Days Tour | https://goscottishtours.com/2018/05/31/scenic-britain-11-days-tour/ | 2018-05-31 | COACH |
| Taste of Wales 9 Days Tour | https://goscottishtours.com/2018/05/31/taste-wales-9-days-tour/ | 2018-05-31 | Coach - Britain Tour |
| Great British Cities 9 Days Tour | https://goscottishtours.com/2018/05/31/great-british-cities-9-days-tour/ | 2018-05-31 | Coach - Britain Tour |
| Rockin' Britain 8 Days Tour | https://goscottishtours.com/2018/05/31/rockin-britain-8-days-tour/ | 2018-05-31 | Coach - Britain Tour |
| English Knights and Wizards 8 Days Tour | https://goscottishtours.com/2018/05/31/english-knights-wizards-8-days-tour/ | 2018-05-31 | Coach - Britain Tour |
| British and Irish Grandeur 14 Days Tour | https://goscottishtours.com/2018/05/30/british-irish-grandeur-14-15-days-tour/ | 2018-05-30 | Coach – Ireland and Britain |
| Grand Tour of Britain & Ireland 23 Days Tour | https://goscottishtours.com/2018/05/30/grand-tour-britain-ireland/ | 2018-05-30 | Coach – Ireland and Britain |
| Essence of Britain and Ireland 11 Days | https://goscottishtours.com/2018/05/30/essence-britain-ireland-10-11-days/ | 2018-05-30 | Coach – Ireland and Britain |
| Taste of Britain & Ireland 14 Days Tour | https://goscottishtours.com/2018/05/30/taste-britain-irland-14-days-tour/ | 2018-05-30 | Coach – Ireland and Britain |
| Scottish Isles and Glens 12 Days | https://goscottishtours.com/2018/05/28/scottish-isles-glens-12-13-days/ | 2018-05-28 | COACH |
| Scottish Clans and Castles- 10 to 11 Days | https://goscottishtours.com/2018/05/28/scottish-clans-castles-2/ | 2018-05-28 | COACH |
| Wild Irish Rover – 8 Days Tour Package (Clockwise) | https://goscottishtours.com/2018/05/25/wild-irish-rover-8-days-tour-package-clockwise-2/ | 2018-05-25 | Coach - Small Group Tours |
| Wild Irish Rover – 8 Days Tour Package (Anti-Clockwise) | https://goscottishtours.com/2018/05/24/wild-irish-rover-8-days-tour-package-anti-clockwise/ | 2018-05-24 | Coach - Small Group Tours |
| 6 Day Driftwood Ancient Ireland Tour | https://goscottishtours.com/2018/05/24/ancient-ireland-6-days/ | 2018-05-24 | Coach - Small Group Tours |
| The Outer Hebrides: Scotland’s Gaelic West – 11 Days | https://goscottishtours.com/2018/05/23/outer-hebrides-scotlands-gaelic-west/ | 2018-05-23 | COACH |
| Scottish Dream 8 Days | https://goscottishtours.com/2018/05/23/scottish-dream-8-days/ | 2018-05-23 | COACH |
| Scottish Supreme 8 Days | https://goscottishtours.com/2018/05/22/scottish-supreme-8-days/ | 2018-05-22 | COACH |
| Taste of Scotland 5 Days | https://goscottishtours.com/2018/05/22/taste-scotland-5-6-days/ | 2018-05-22 | COACH |
| Scottish and Irish Dream 13 to 14 Days | https://goscottishtours.com/2018/05/22/scottish-irish-dream-13-14-days/ | 2018-05-22 | COACH |
| The Scots Irish Tour 11 Days | https://goscottishtours.com/2018/05/21/scots-irish-tour-11-days/ | 2018-05-21 | COACH |
| Taste of Scotland and Ireland 10 to 11 Days | https://goscottishtours.com/2018/05/18/taste-scotland-ireland-10-11-days/ | 2018-05-18 | COACH |
| Irish and Scottish Sampler 8 to 9 Days | https://goscottishtours.com/2018/05/18/irish-scottish-sampler-8-9-days/ | 2018-05-18 | COACH |
| Scottish and Irish Gold 15 to 16 Days | https://goscottishtours.com/2018/05/17/scottish-irish-gold-14-16-days/ | 2018-05-17 | COACH |
| Irish Classic 2018 | https://goscottishtours.com/2017/07/05/irish-classic-2018/ | 2017-07-05 | COACH |
| Jewels Of Ireland (14 – 15 Days Tour Package) | https://goscottishtours.com/2017/06/26/jewels-of-ireland/ | 2017-06-26 | COACH |
| Irish Odyssey (12 Days Tour Package) | https://goscottishtours.com/2017/06/26/irish-odyssey/ | 2017-06-26 | COACH |
| Elegant Ireland (10 Days Tour Package) | https://goscottishtours.com/2017/06/26/elegant-ireland/ | 2017-06-26 | COACH |
| Irish Supreme (9 Days Tour Package) | https://goscottishtours.com/2017/06/23/irish-supreme/ | 2017-06-23 | COACH |
| Irish Gold (8 – 9 Days Tour Package) | https://goscottishtours.com/2017/06/23/irish-gold/ | 2017-06-23 | COACH |
| The Irish Pub Tour (8 – 9 Days Tour Package) | https://goscottishtours.com/2017/06/23/the-irish-pub-tour/ | 2017-06-23 | COACH |
| Irish Adventure (8 – 9 Days Tour Package) | https://goscottishtours.com/2017/06/19/irish-adventure/ | 2017-06-19 | COACH |
| Mystical Ireland (8 Days Tour Package) | https://goscottishtours.com/2017/06/19/mystical-ireland/ | 2017-06-19 | COACH |
| Irish Heritage and Dromoland Castle (7 – 8 Days Package Tour) | https://goscottishtours.com/2017/06/15/irish-heritage-dromoland-castle/ | 2017-06-15 | COACH |
| Best of Ireland South (6 – 7 Days Tour Package) | https://goscottishtours.com/2017/06/15/best-of-ireland-south/ | 2017-06-15 | COACH |
| The Scots Irish Tour (14 Nights) | https://goscottishtours.com/2016/12/12/scots-irish-tour/ | 2016-12-12 | COACH |
| Taste of Scotland & Ireland (10 Nights) | https://goscottishtours.com/2016/12/09/taste-scotland-ireland/ | 2016-12-09 | COACH |
| Scottish & Irish Gold (14 Nights) | https://goscottishtours.com/2016/12/09/scottish-irish-gold/ | 2016-12-09 | COACH |
| Scottish & Irish Dream (12 Nights) | https://goscottishtours.com/2016/12/08/scottish-irish-dream/ | 2016-12-08 | COACH |
| Irish and Scottish Sample (8 Nights) | https://goscottishtours.com/2016/12/08/irish-and-scottish-sample/ | 2016-12-08 | COACH |
| More Reason To Choose Us | https://goscottishtours.com/2016/07/11/reason-choose-us/ | 2016-07-11 | Uncategorized |
| Irish Legends Tour (10 Days Tour Package) | https://goscottishtours.com/2016/06/21/coach-irish-legends-tour/ | 2016-06-21 | COACH |
| Taste of Ireland (5 – 7 Days Package Tour) | https://goscottishtours.com/2016/06/21/coach-taste-of-ireland/ | 2016-06-21 | COACH |
| Live in Luxury Chauffeur (10 Nights) | https://goscottishtours.com/2016/06/17/chauffeur-driven-live-in-luxury/ | 2016-06-17 | ESCORTED |
| The Top 5 Historical Places in Ireland | https://goscottishtours.com/2016/06/07/historical-places-in-ireland-3/ | 2016-06-07 | BLOG |
| Touring Ireland: Our Six National Parks | https://goscottishtours.com/2016/06/07/touring-ireland-six-national-parks-3/ | 2016-06-07 | activities |
| The Nine Best Castle Tours In Ireland | https://goscottishtours.com/2016/06/03/nine-best-castle-tours-in-ireland/ | 2016-06-03 | activities |
| Your Family Trip To Ireland: 5 Fun Days Out | https://goscottishtours.com/2016/06/03/family-trip-to-ireland-5-fun-days-1/ | 2016-06-03 | activities |
| Contact | https://goscottishtours.com/2016/03/09/contact/ | 2016-03-09 | Uncategorized |
| Why Should You Chose Ireland Chapter 1 | https://goscottishtours.com/2015/12/15/why-should-you-chose-ireland-chapter-1sssss/ | 2015-12-15 | weddings |
| Southern Gem – 6 Nights | https://goscottishtours.com/2015/11/26/coach-southern-gem/ | 2015-11-26 | COACH |
| Irish Spirit Tour (8 – 9 Days Tour Package) | https://goscottishtours.com/2015/11/26/coach-irish-spirit-tour/ | 2015-11-26 | COACH |
| Northern Welcome Tour (9 Days Tour Package) | https://goscottishtours.com/2015/11/26/coach-northern-welcome-tour/ | 2015-11-26 | COACH |
| Irish Explorer Tour (9 – 10 Days Tour Package) | https://goscottishtours.com/2015/11/26/coach-irish-explorer-tour/ | 2015-11-26 | COACH |
| 11 Night Historical Ireland | https://goscottishtours.com/2015/11/26/chauffeur-driven-historical-ireland/ | 2015-11-26 | ESCORTED |
| Wild Atlantic Way (12 Night) | https://goscottishtours.com/2015/11/26/chauffeur-driven-wild-atlantic-way/ | 2015-11-26 | ESCORTED |
| The Full Circle Chauffeur (14 nights) | https://goscottishtours.com/2015/11/26/chauffeur-driven-the-full-circle/ | 2015-11-26 | ESCORTED |
| 9 NIGHT RELAXED PACED | https://goscottishtours.com/2015/11/26/chauffeur-driven-relaxed-pace-tour/ | 2015-11-26 | ESCORTED |
| 7 Night Southern Loop | https://goscottishtours.com/2015/11/25/chauffeur-driven-southern-loop/ | 2015-11-25 | ESCORTED |
| 6 Night Honeymoon | https://goscottishtours.com/2015/11/25/chauffeur-driven-honeymoon/ | 2015-11-25 | ESCORTED |
| 5 Night Chauffeur Short Break Away | https://goscottishtours.com/2015/11/25/chauffeur-driven-short-break-away/ | 2015-11-25 | ESCORTED |
| Haunted Ireland 8 Day Tour | https://goscottishtours.com/2015/11/24/chauffeur-driven-haunted-ireland/ | 2015-11-24 | ESCORTED |
| Haunted Ireland (8 Days Tour) | https://goscottishtours.com/2015/10/06/self-drive-haunted-ireland/ | 2015-10-06 | SELFDRIVE |
| Wild Atlantic Way (13 Days Tour Package) | https://goscottishtours.com/2014/11/25/coach-wild-atlantic-way/ | 2014-11-25 | COACH |
| Irish Classic Tour (13 Days) | https://goscottishtours.com/2014/11/25/coach-irish-classic-tour/ | 2014-11-25 | COACH |
| Live in Luxury Self Drive (10 Nights) | https://goscottishtours.com/2014/10/31/self-drive-live-in-luxury/ | 2014-10-31 | SELFDRIVE |
| WILD ATLANTIC WAY (12 NIGHT) | https://goscottishtours.com/2014/10/31/self-drive-wild-atlantic-way/ | 2014-10-31 | SELFDRIVE |
| 11 NIGHT HISTORICAL IRELAND | https://goscottishtours.com/2014/10/31/self-drive-historical-ireland/ | 2014-10-31 | SELFDRIVE |
| The Full Circle Self Drive (14 nights) | https://goscottishtours.com/2014/10/31/self-drive-the-full-circle/ | 2014-10-31 | SELFDRIVE |
| 9 NIGHT RELAXED PACE TOUR | https://goscottishtours.com/2014/10/31/self-drive-relaxed-pace-tour/ | 2014-10-31 | SELFDRIVE |
| 6 NIGHTS HONEYMOON | https://goscottishtours.com/2014/10/31/self-drive-honeymoon/ | 2014-10-31 | SELFDRIVE |
| 5 Night Self Drive Short Break Away | https://goscottishtours.com/2014/10/31/self-drive-short-break-away/ | 2014-10-31 | SELFDRIVE |
| 7 NIGHT SOUTHERN LOOP | https://goscottishtours.com/2014/10/13/self-drive-southern-loop/ | 2014-10-13 | SELFDRIVE |

## Source data issues to check (copied as they are)
- Every package page ends with a "Contact Us Today" block that talks about **Go Irish Tours** and Ireland: not copied.
- `Chauffeured Scottish Highlands and Skye (Private) (8 Days)`: listing shows "From $1149 $2799" (sale price above the old price).
- `Scottish Highlands and Skye (8 Days)` (self drive): the page lists a 10-day itinerary; corrected here to "(10 Days)", 9 nights (owner, 2026-12-02, migration `2026_12_02_000001`).
- Claims on the source that need confirming before ads: "5.0 · 1,200+ reviews", per-package "5.0 · N customer reviews", "Fully protected", "Financial Protection", "Price Guarantee", "Over 12 Years Experience", "Get $1,000 OFF".
- Blog posts `contact` and `why-should-you-chose-ireland-chapter-1sssss` are near-empty test posts on the source.
