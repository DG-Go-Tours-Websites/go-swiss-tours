# SEO and launch checklist

## Built in (verify, don't rebuild)
- Fully server-rendered HTML, one `<h1>` per page (a test enforces it), semantic landmarks (`header`, `nav`, `main`, `footer`), skip link, descriptive link text.
- Unique `<title>` and meta description per page (edit in Admin), canonical URL, Open Graph + Twitter cards, per-page `noindex` toggle.
- JSON-LD: `TravelAgency` (all pages), `BreadcrumbList`, `FAQPage` (tour type, destination and travel style pages when they have FAQs of their own, `/faqs` and packages with FAQs; the home page shows no FAQs so it has none), `TouristTrip` (packages; **no price Offer is emitted while a package is flagged Sample**), `Article` (guides).
- `/sitemap.xml` auto-generated (excludes drafts, noindex, thank-you, admin); `/robots.txt` blocks `/admin`, `/thank-you`, `/enquiry` and lists the sitemap. Filtered package listings (`?type=`/`?destination=`) are `noindex`.
- Images: WebP, `srcset`, width/height set (no layout shift), lazy below the fold, hero preloaded, alt text mandatory in admin. Fonts self-hosted, `font-display: swap`, preloaded. About 30 KB gzipped JS and 15 KB CSS (brotli) on public pages. reCAPTCHA loads only when a form is used.
- Security headers, HTTPS HSTS header when served over HTTPS, `.htaccess` compression and long caching for `/build`.

## Lighthouse (Go Swiss Tours, latest run 2026-12-09, Lighthouse 12, Chrome headless, mobile)
**Nothing below 95.** Local copy behind `scripts/lighthouse-proxy.mjs` (the live host answers Lighthouse with 403, see below), after the 2026-12-09 fixes. Best of two warm runs; the package page is `/packages/swiss-glacier-bernina-discovery-a-9-day-scenic-tour`.

| Page | Size | Perf | A11y | Best practices | SEO | LCP |
|---|---|---|---|---|---|---|
| `/` | Mobile | 99-100 | 100 | 100** | 100 | 1.2-1.3 s |
| `/packages/swiss-glacier-bernina-discovery-a-9-day-scenic-tour` | Mobile | 96-98 | 100 | 100** | 100 | 2.3 s |

** 96 through the proxy (CORS noise for assets linked to `APP_URL`), 100 when tested against `php artisan serve` directly (both pages). First run before the fixes: home 100 / 96 / 92 / 92, package 92 / 97 / 96 / 100.

**Fixed on 2026-12-09 (everything that scored under 95):**
- Home SEO 92: the 18 package-card links read only "More Info" (Lighthouse `link-text`). Now `More Info<span class="sr-only"> about {title}</span>` (`gst-package-card`; safe in the carousels because `[data-track]` is `position: relative`).
- Home best practices 92 (image-aspect-ratio): the header logo's width/height attributes (260x68) did not match the image; now 189x72 (footer 262x100). The logo is also served as `public/images/site/logo.webp` (13 KB instead of a 37 KB PNG, which Lighthouse flagged as oversized); `logo.png` stays as the original file but is no longer referenced.
- Home accessibility 96 (contrast): the crossed-out price `#a3a3a3` is now `#6b7280` (4.8:1) and the grey More Info `#7f858d` is `#5f656d`.
- Package accessibility 97 (`definition-list`): the Duration / Price / People Going `<dl>` held `<img>`s directly (dividers, icons). The dividers are now background-image divs and the icon lives inside the `<dt>`.
- Package performance 91-92 (simulated LCP 3.0 s, the hero photo): the hero `sizes` is now `(max-width: 639px) 50vw, 100vw` (preload `imagesizes` too), so phones fetch the 480px file (45 KB) instead of the 768px one (103 KB); the photo sits under a 35% dark layer and covers a tall box, so it looks the same. LCP 2.3 s.

### Home page mobile performance (2026-12-09, reported 89 on a hosted test)
The host adds about 0.7 s to the first byte, so the proxy run for this fix used `LH_DELAY_HTML=700 LH_DELAY_STATIC=60 node scripts/lighthouse-proxy.mjs` (the proxy now rewrites `:8000` links to `:8001`, so fonts/scripts are same-origin like the live site; before this the local numbers hid the real LCP). Reproduced: 86-93. After the fixes: **93-98, average 96** (LCP 1.2-1.4 s, TBT 150-240 ms, Speed Index about 3.0 s which is mostly the 0.7 s first byte), accessibility / best practices / SEO 100.
- **LCP was a late repaint** (4.4 s): the server-rendered first survey question was hidden when Alpine started and replaced by an identical live copy, which counted as a new, later LCP element. Now the server-rendered tiles are real buttons (`data-label`, `pick()`) and stay on screen; Alpine's version only appears after the first answer (`touched`). Only when the first step is a tiles step; other types keep the old swap (`hero-survey.blade.php`, `$ssrLive`).
- **Photos below the fold no longer load at start**: `<x-picture defer>` renders `data-src`/`data-srcset` and `initDeferImages` (app.js) loads a photo when it is within 500 px (80 px sideways, the peeking card). Used for the home package cards, the three "Perfect Way" cards and the tour row photos: about 17 photos (1.3 MB) fewer at load, and fewer re-layouts while they arrived. Photos in hidden blocks never load.
- **`.cv-auto`** (`content-visibility: auto`, 900 px size hint) on the home sections below the hero: style and layout work at load dropped from about 1.3 s to 0.9 s (Lighthouse CPU slowdown).
- Mobile hero photo: `sizes="700px"` picks the 1280 px file (154 KB) instead of 1920 px (255 KB); under the 71% overlay there is no visible difference (a 768 px file did not improve the score, so it was not used).
- Found while testing: a Blade slip in `picture.blade.php` once rendered the "[Image placeholder]" div next to every photo (94 on the home page); the `@else` must stay.
- Not changed: the 0.7 s first byte is the host (Hostinger, PHP + MySQL, no page cache). A full-page cache for guests would help most; not done because pages carry per-visitor tracking cookies and CSRF tokens.

**How it was measured.** The live host (Hostinger CDN) answers Lighthouse with `403`, so the live site cannot be audited with it (use PageSpeed Insights or Chrome DevTools on the live site instead). The numbers above are from a local copy behind `scripts/lighthouse-proxy.mjs`, which serves `public/` files directly with brotli and the production cache headers (`php artisan serve` alone is single-threaded and uncompressed: it scored 77 and 86 on mobile purely because of that). Best practices reads 96 if you test through the proxy because assets are linked to `APP_URL` (:8000) and Chrome logs CORS errors; test `php artisan serve` directly for that category, or set `APP_URL=http://127.0.0.1:8001`.
```
php artisan serve                      # terminal 1
node scripts/lighthouse-proxy.mjs      # terminal 2 (project root)
npx lighthouse http://127.0.0.1:8001/ --preset=desktop --view      # or omit --preset for mobile
```
MySQL must be running (XAMPP) for the local copy to render. Run each mobile test a couple of times and ignore a first run straight after editing a Blade file (view recompile makes FCP spike to about 4.5 s).

**What was fixed (everything that scored under 90 or lost points):**
- Accessibility (home 96): the "Itineraries" and counter blocks were `<dl>`s with the `<dd>` before the `<dt>`. Now `<dt>` then `<dd>`, shown value-over-label with `flex-col-reverse`.
- SEO (home 92): 21 "More info" links had no descriptive text. They now read "Explore Self Drive" (tour types) and "View details" (packages).
- Header logo link: `aria-label` ("Go Swiss Tours home") did not contain the visible text; it is now the plain brand name.
- Signature cards: image `sizes` match the new mobile carousel width.
- Package page: preload for the first gallery photo.
- Gotcha found on the way: do **not** put `sr-only` (absolutely positioned) text inside the home page carousels. It made Chrome report an off-screen card photo as the LCP element and the mobile score fell to 61-88. Use visible descriptive text or `aria-label` for names instead (but Lighthouse `link-text` only reads visible text).

**Not covered:** other pages (about, contact, guides, tour types) were not re-run this time; the 2026-11-11 results were 97-98 for `/contact` and 95-96 for `/packages`. The photos are served with 7-day cache headers (`/build` is immutable for a year); long-lived caching for `/storage` is a possible later gain.

## Before launch
- [ ] Replace every `[CONFIRM: ...]`, SAMPLE and PLACEHOLDER item (CONTENT_TO_CONFIRM.md).
- [ ] Real **reCAPTCHA keys** (domain registered), test keys removed.
- [ ] Legal company name confirmed (default "Go Swiss Tours"; it appears in the consent text).
- [ ] Terms and Privacy **reviewed by a lawyer**; bump the terms version.
- [ ] Phone/email/address set; notification emails set and a real enquiry email received.
- [ ] GTM ID set; conversion fires once on `/thank-you` (Tag Assistant). GHL: `ghl:setup`, `ghl:test`, one live enquiry appears with UTMs.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, HTTPS forced, `www`/non-www redirect chosen, canonical host matches.
- [ ] Search Console: verify domain, submit `sitemap.xml`; check Coverage/Enhancements for structured data.
- [ ] Rich Results Test on `/faqs` (FAQ) and one package.
- [ ] Titles <= 60-70 chars, descriptions 120-160 chars, unique; share image set; favicon set.
- [ ] Every image has meaningful alt text; photo credits page still linked (CC BY).
- [ ] Mobile check at 360, 768, 1280: no horizontal scroll, tap targets, sticky header, modal, quiz.
- [ ] Keyboard-only pass through the quiz and forms (focus visible); contrast AA (palette is checked: tangerine is never used for small text on white).
- [ ] Google Ads: message match (H1/sub-heading edited per campaign in Admin > Pages > Home), click-to-call number shown, final URL with UTM suffix, auto-tagging on.
- [ ] 404 page, `/robots.txt`, `/sitemap.xml` open on the live domain.
- [ ] Cookie/consent banner needs for your target markets reviewed (US ads only is lighter; EU/UK visitors need more). Not built.
