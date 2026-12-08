# Content to confirm

Everything on the site was copied from https://goswisstours.com/ (see CONTENT_SOURCES.md); nothing was invented as fact. The items below are placeholders, derived text or settings that **a human must confirm or replace before launch**.

## Business details (Admin > Site settings)
| Item | Now | Where it shows |
|---|---|---|
| Legal company name | "Go Swiss Tours" (default; confirm the registered name) | Consent text, footer, legal pages |
| Phone, email, address | copied from goswisstours.com: +1 866-217-7324 (header) and +1 978-951-2191 (footer, not used), info@goswisstours.com, Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW. Confirm which phone to use | header, footer, contact page, CTA |
| Opening hours | Mon-Fri 9:00 AM-7:00 PM, Sat 10:00 AM-4:00 PM, Sun closed (copied from the source) | Contact page (written in `pages/contact.blade.php`) |
| Google rating | ON with the source's claim: 4.9, 182+ reviews. Keep it equal to the real Google Business Profile; **change it if it differs** | home reviews, package cards |
| Notification emails | empty (no staff email is sent) | enquiry emails |
| Logo / favicon | the source's logo and favicon (the logo is upscaled 2x; the white wordmark version for dark headers was recoloured here). Upload the original vector/high-res logo | header, footer, tab |
| Google Tag Manager ID | empty (no GTM) | all pages |
| reCAPTCHA keys | Google test keys (always pass). Enter the real keys in Admin > reCAPTCHA | all forms |
| GHL token + location ID | empty (integration off) | Admin > GoHighLevel |
| Google Sheet | not connected | Admin > Google Sheets |
| Domain, hosting, GitHub repository | not set up; `APP_URL` is local | canonical, sitemap, deploy (`.deploy.env`, git-ignored) |
| Admin login | the seeded admin comes from `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD` in `.env`; use a strong password on the live site | /admin |

## Copied content with open points
| Item | Open point |
|---|---|
| Terms and Conditions, Privacy Policy | Source text copied; needs **legal review**. The consent text (`config/goswiss.php`) and `terms_version` must be bumped when they change |
| Special offer ("Save up to $1,000 on select 2026 Switzerland tours. Reserve by March 20th") | Copied as written; the dates and terms must be kept current or removed |
| Prices, "% Off" and "N People Booked This Month" | Prices and discounts come from the source cards. "People booked" counters are shown only where the source shows them: confirm they are real |
| Reviews | 9 Google reviews copied by name; the source repeats them on every page and shows relative dates ("3 days ago"), which are not copied |
| Package ratings | Only the 9 rail packages show a rating on the source; the others show none |
| One package without price | "The Ultimate Chauffeured Alps Experience" has no price on the source (shows "Get a quote") |
| Package without highlights / short text | "From Lucerne to the Matterhorn: A Swiss Alpine Escape" has no highlights on the source; "Swiss Peaks, Villages & Railways" has a short description |
| Duplicate blog posts | The source holds 3 articles twice more (slugs ending -2 and -3); all 12 posts are kept as on the source. Delete the duplicates in Admin > Blog if not wanted |
| Destinations (6) and Travel styles (8) | The source has no destination pages. The 6 destinations (St. Moritz, Zermatt, Lucerne, Lake Geneva/Montreux, Jungfrau region, Bern) come from the place names of the source's gallery and itineraries; packages are matched by place names in their itineraries. Short generic descriptions are written here ("Journeys that stop in X"): replace with real copy. The 8 Travel styles are the source's landing pages (honeymoon, luxury, small group, group, escorted, private, senior, women) |
| Hero survey | The source survey is rendered by JavaScript and could not be copied: the platform's own survey is used (time of year, way to travel, group size, nights, flights, budget, likelihood; the destination question was removed) |
| Photos | All photos are the source's own files (rights confirmed by the owner). `/photo-credits` lists them |
| Package page badges | The three hero badges ("Trusted by 10,000+ Luxury Travelers", "Rated 4.9/5 on Google & Trip Advisor", "Tailored Adventure for Over 10 Years") are copied from the source package pages; their small icons are loaded there from the sister site gonewzealandtours.com (now `public/images/site/pkg-badge-*.png`). Confirm the claims and the icons |
| Partner logos | The 9 logos on the source home page are shown; one of them is **Go Scottish Tours** (a sister brand on the source). Remove it in `partials/sections/partners.blade.php` if not wanted |
| Package page badges | "Trusted by 10,000+ Luxury Travelers", "Rated 4.8/5 on Google & Trip Advisor", "Tailored Adventure for Over 10 Years" are copied from the source package pages. They do not match the 4.9 / 182+ claim elsewhere: confirm or change in `packages/show.blade.php` |
| "People Booked This Month" and "Customer Reviews" on package cards | Copied per package from the source home page cards (12 packages); confirm they are real or clear them (Admin > Packages, or `booked_month` / `review_count`) |
| Phone number language | "Call us" uses the first phone only |

## Technical
- Run `php artisan source:import` after the first deploy (it downloads ~500 photos once).
- Sheet/GHL/GTM/reCAPTCHA stay off or in test mode until configured in the admin.
