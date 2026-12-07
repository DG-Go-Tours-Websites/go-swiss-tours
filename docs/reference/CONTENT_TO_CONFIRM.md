# Content to confirm

Nothing below was invented as fact. Each item is a placeholder (`[CONFIRM: ...]`, SAMPLE, PLACEHOLDER) or draft copy that **a human must confirm or replace before launch**. Edit in the admin unless noted. Search the site for `[CONFIRM`, `SAMPLE` and `PLACEHOLDER` to find every one.

## Business details (Admin > Site settings)
| Item | Now | Where it shows |
|---|---|---|
| Legal company name | "Go Scottish Tours" (default; confirm the registered name) | Consent text, footer, legal pages |
| Google rating badge | OFF and empty. Only turn on with the **real** rating from the Google Business Profile | Home hero |
| Phone and display format | empty (hidden everywhere). goscottishtours.com shows +1 866-217-7652: confirm before using | footer, contact page, CTA |
| Public email | empty (hidden). goscottishtours.com shows info@goscottishtours.com: confirm | footer, contact page |
| Address, hours, social links | empty (hidden) | footer, contact, structured data |
| Notification emails | empty (no staff email sent) | enquiry emails |
| Logo / favicon | compass mark + "Go Scottish / TOURS" wordmark in the brand colours. Upload the real logo | header, footer, tab |
| Google Tag Manager ID | empty (no GTM) | all pages |
| reCAPTCHA keys | Google test keys | all forms |
| GHL token + location ID | empty (integration off) | Admin > GoHighLevel |
| Google Sheet | not connected | Admin > Google Sheets |
| Domain, hosting, GitHub repository | not set up; `APP_URL` local | canonical, sitemap, deploy |

## Copied from goscottishtours.com: claims to confirm before ads
The home page now copies goscottishtours.com word for word, including these claims: "5.0 · 1,200+ reviews" (hero), "4.9 Excellent Rated, 207+ verified reviews" and "4.8/4.9 Excellent reviews on Google" (badges), "Best Price Guaranteed", "No Hidden Fees", "7 Days a Week Support", "Fully protected", counters 214 Scottish locations / 149 Scotland tours / 12 personal advisors / 7 days support, "25% off your individual spot" (organizer discount), "Get $1,000 off", early-bird "save up to 25%" and "before our February window closes", "25% deposit secures your dates · Cancel anytime". The "N people booked this month" lines on the source cards were not copied (they look like auto-generated urgency). The 3 Google reviews are shown as on the source.

## Inner pages copied from goscottishtours.com (2026-11-30, `php artisan source:import`)
Copied word for word from the owner's site (design rebuilt in this codebase, photos are the company's own). Before running ads on them, confirm:
- **Regulated / financial claims**: "ATOL Protected" (Luxury tours page), "fully bonded UK tour operator, regulated and guaranteed", "Fully protected", "Financial Protection", "Price Guarantee", "No Hidden Surcharges", "Over 12 Years Experience" (sidebar on every inner page). Remove any that are not literally true.
- **Numbers**: review counts per page ("5.0 · 1,200+", "Based on 456 reviews", "5.0 · 246+", "4.7 · 5,200+", "240+ Five-Star Travelers", "169+ Group Travelers"), counters (214 Scottish / 448 Scottish & Irish locations, 149 tours, 16 personal advisors), "Mercedes E/S/V-Class and Range Rover Vogue, all under three years old" (Chauffeur page), "maximum of just 12 guests" (Small group page).
- **Offers**: organizer discount (the source says 50% on some pages and 25% on others, sometimes both in one block: Scotland Coach Tours, Scotland & Ireland), "save up to 25%" early-bird, honeymoon discount. Align the numbers with what is actually offered.
- **Landing-page reviews** (Emma & Chris, James Whitlock, Richard Holloway, Sarah & James ... three per landing page, in `database/seeders/data/source/landings/*.php`): copied as shown on the source; confirm they are real, permissioned reviews or replace them. The Google reviews list (`google-reviews.php`) is copied from the source's Trustindex widget.
- **Testimonial cards** (Olivia Davis, Michael Reynolds, Jessica Wilson ... 19, Admin > Testimonials): copied from the source; the same three appear on several source pages with different dates and spellings.
- **Team** (12 travel consultants, Admin > Team): names, photos and bios from /travel-agents. The source links several people to someone else's email address, so no personal emails are shown.
- **Ireland / England content on a Scotland site**: Go Irish Golf, Golf Courses, Group Trips, Things to Do, Haunted Ireland (chauffeur), the Scotland & Ireland and England/Wales packages and many 2014-2019 blog posts are about Ireland or the rest of Britain (several mention Go Irish Tours). Copied because the owner asked for everything; unpublish what should not be on this site (Admin > Pages / Packages / Posts).
- **Source issues kept as they are**: "Custom Private Tours ... a fully tailored Irish experience" (Escorted / Group / Small group pages), the Scotland Coach Tours grid lists some self-drive itineraries, some package titles say "(8 Days)" with a 10-day itinerary.
- **Missing photos**: some photos are empty files on goscottishtours.com itself (most 2014-2019 blog images, a few gallery photos); those posts show no image and the Luxury gallery falls back to the home page photos.
- **Terms and Privacy**: now the text from goscottishtours.com (replacing the starter templates). Still needs legal review for this site, and the consent text / `terms_version` rule still applies.

## Copy and claims (review wording)
- **Home hero**: "Find the Best Value Vacation Trip to Scotland" (wording from goscottishtours.com) and the badges "Free, no-obligation quote", "Private tours", "Local Scotland experts": confirm each is true.
- **Home "promises" row and "Why choose us"**: "No hidden fees", "Clear, honest pricing", "Locally crafted itineraries", "Real support", "A real person replies", "Built around you": these are claims; confirm each one before running ads, or remove it.
- **Tour type inclusions** ("Rental Car / Chauffeur-Guided / Coach-Guided", "Exclusive Tours", "3-4 Star Hotels", "Curated Activity"): copied from the sister site; confirm they are true for Scotland (Admin > Tour types > Inclusions).
- **Testimonials**: the 3 PLACEHOLDER entries are switched off; the cards copied from goscottishtours.com replace them (see the section above). Tie each to the destination, tour type or travel style it is about (Admin > Testimonials).
- **General FAQs**: the 15 questions from goscottishtours.com/frequently-asked-questions replace the 6 starter ones (switched off, not deleted). Check the answers (e.g. "changes allowed up to 60 days before travel", rail tours).
- **Tour type FAQs** (5 each): `[CONFIRM]` on driver requirements and minimum age, car hire, driver arrangements, vehicle size, group size, guides, departure dates, single supplement, inclusions.
- **Destination and travel style FAQs** (5 per page): travel facts are general (places, seasons, distances); answers that depend on what we offer carry `[CONFIRM: ...]`: day trips and entrance tickets, ferry tickets, booking lead times for Skye, Loch Ness cruises, the Jacobite steam train, Old Course tee times, luxury hotel standard and services, castle hotels, private guides, airport transfers, distillery tours, genealogy help, heritage passes, luggage transfers, guided walks. Please also sanity-check the place facts.
- **About page**: now the goscottishtours.com About text ("one of Scotland’s premier tour operators", "Established by passionate locals"): confirm the claims.
- **Destination and tour type descriptions**: short general descriptions written from general knowledge; have someone who knows the trips add real detail.
- **Travel guides** (7, unpublished by `source:import`: the blog is now the 94 copied posts): written from general travel knowledge (driving on the left, Skye in four days, self drive vs chauffeur, Speyside whisky, Edinburgh in two days, the West Highlands, best time to visit). Review before launch.
- **Home "Early bird offer"** (25% off, month = 3 months ahead, automatic): confirm the offer terms (who qualifies, booking deadline, exclusions) and that the discount is real before running ads.

## Packages
The 46 real packages from goscottishtours.com are imported (Scotland, England, Wales, Britain, Scotland & Ireland). **Prices** (current "from" price + crossed-out old price, shown with a "% OFF" badge) were copied on 2026-12-01 from the package cards on the source listing pages (the package pages show none), migration `2026_12_01_000002`. Confirm them before ads: the discounts run up to 58% (Royal England $3,595 vs $8,498), and "Chauffeured Scottish Highlands and Skye" lists an old price ($1,149) below its price ($2,799) on the source, so no discount is shown for it. Per-package "5.0 · N customer reviews" lines were not copied. The 13 SAMPLE packages below are unpublished (kept in the admin).

### The 13 SAMPLE packages (unpublished)
Routes and stops are real places, but names, durations (4 to 9 nights), hotels, inclusions (`[SAMPLE] ...`) and "from" prices ($1,190 to $2,990) are **illustrative placeholders**. Every package has `is_sample` on, so the site shows a SAMPLE note and no price is emitted in structured data. No ratings are set. Replace with the real tours in Admin > Packages (or tell Claude the real itineraries).

## Meet Our Team
Six placeholder cards (Admin > Team) need real names, roles, bios and photos; the intro text (Admin > Pages > Meet Our Team) has a `[CONFIRM]` line for the real team story. Do not publish placeholders.

## Contact page
Intro paragraph, address, support email, phone, operating hours and "reply within 24 hours" are placeholders until set in Admin > Site settings and Admin > Pages.

## Legal (starter templates only)
Terms and Conditions and Privacy Policy contain `[CONFIRM: ...]` blocks (pricing/deposit terms, cancellation, liability and governing law, processors and partners, retention and user rights, cookie/consent requirements). They need review by a lawyer for the company that will trade as Go Scottish Tours. The consent wording is the same legally reviewed text as the sister site: confirm it is approved for this company, and bump the terms version if anything changes.

## Images
37 Wikimedia Commons photos (CC0, public domain, CC BY and CC BY-SA; credits on `/photo-credits`, list in IMAGE_CREDITS.md). Confirm you accept Commons as a source. The photos on goscottishtours.com can be used instead **only if the company holds the rights** to them: confirm first. No background videos yet (optional `public/videos/hero.mp4`, `banner.mp4`, `adventure.mp4`).

## Tracking and ops
- New GHL sub-account/location, new Google Sheet + Apps Script, new reCAPTCHA keys for the new domain, new GTM container and Google Ads conversion, new notification email.
- Cookie banner/consent management for non-US visitors: not built.
- Hostinger plan features (SSH, document root, cron) confirmed against the real plan; `.deploy.env` for this site.
