# Design system

Hand-built with Tailwind CSS v4. **Every brand-specific value lives in one place: the `@theme` block in `resources/css/app.css`.** Re-skinning = editing that block (plus the logo and the seeded copy).

## Tokens (`resources/css/app.css`)
| Token | Value | Use |
|---|---|---|
| `--color-brand-navy` | `#072F47` loch navy (goscottishtours.com) | text, header/footer, hero overlay, dark sections |
| `--color-brand-red` | `#CB4C46` CTA red (goscottishtours.com "Get instant quote") | primary buttons (white text 4.5:1) |
| `--color-brand-gold` | `#FFB000` gold | secondary buttons, badges, accents, map outline (navy text) |
| `--color-brand-blue` | `#046CAC` Atlantic blue | links, focus ring on fields, section rule |
| `--color-brand-sky` / `-light` | `#E7F6FF` / `#F1FAFF` pale sky | cards' borders, chips, light panels |
| `--color-brand-mist` | `#F4F8FB` | section background |
| `--color-brand-orange` | `#E65C00` | focus ring, small accents. Never small text (fails contrast) |
| derived | `navy-dark #061A29`, `navy-soft #08466D`, `red-dark #A93B36` (link/eyebrow text), `gold-dark`, `ink #0B2438` (heading/body text) | hovers and text-on-light |
| `--font-display` | Inter (variable, self-hosted, weight 700 for headings) | headings |
| `--font-sans` | Inter (variable, self-hosted) | body |
| `--radius-card`, `--shadow-card`, `--breakpoint-xs` | | cards |

Utilities are generated automatically: `bg-brand-red`, `text-brand-navy`, `border-brand-orange`, `font-display`, etc.

## Component classes (`@layer components`)
`.btn` + `.btn-primary | .btn-gold | .btn-outline | .btn-outline-light`, `.btn-sm`; `.field-label`, `.field-input`, `.field-error`; `.card` (lifts + image zoom on hover); `.eyebrow` (small caps label with leading rule, add `centered` for a trailing rule); `.flag-rule` (thin navy-red-gold Germany accent under headings); `.step-num` (large 01/02/03 numerals); buttons are small uppercase with a 4px radius; `.container-x` (max-width + 16/24px gutters); `.prose-ggt` (rich text).

## Blade components (`resources/views/components`)
| Component | Purpose |
|---|---|
| `<x-button href variant size>` | link or button |
| `<x-section-heading title eyebrow intro light>` | section H2 with `.eyebrow` label (editorial style, inspired by gobritaintrips.com) |
| `<x-video-bg src poster>` | muted looping `<video>` from `public/videos/`; renders nothing if the file is missing; paused for reduced-motion. Section heading also takes `emphasis` (italic second line) |
| `<x-faq-item question open>` | native `<details>` accordion (no JS, crawlable) |
| `<x-form-field name label type options :bag>` | label + input/select/textarea + server and Alpine errors |
| `<x-enquiry-form form-id form-name :package :extras :modal :quiz>` | the shared enquiry form (consent, reCAPTCHA, honeypot) |
| `<x-hero-quiz>` | data-driven multi-step quiz card (not used on the home hero at the moment; the hero is a full-screen video with a "Where to next?" destination dropdown) |
| `<x-package-card :package :level>` | package tile with Get-a-Quote |
| `<x-picture :path alt sizes priority hires>` (default src 1920px, `hires` 2560px; srcset offers all widths up to 3840px) | responsive WebP `<img>` from the Media table, placeholder if missing |
| `<x-icon name>` | inline SVG icon set (add paths in the component) |
| Modal | `partials/modal.blade.php`, opened with `$store.modal.show({form, packageId, title, subtitle, prefill})` |
| Admin | `<x-admin.field>`, `<x-admin.rich>` (Trix), `<x-admin.image>` |

## Heading scale (set once in `@layer base` of `app.css`; do not override per page)
| Level | Size (mobile / desktop) | Use |
|---|---|---|
| Home hero H1 | 36px / 72px, weight 500, last words gold italic + underline | only the home hero |
| Page H1 | 36px / 48px | inner pages, thank-you, 404 |
| Section H2 | 34px / 44px, weight 600, italic `emphasis` second line optional | every home section (via `<x-section-heading>` or a plain `<h2>`) |
| Card / feature H3 | 24px | cards, steps, feature blocks |
| Content H2 on tour/package/destination pages | `text-2xl sm:text-3xl`; card-title H2s use `text-2xl` | in-page subsections |
Avoid `!text-*` overrides on headings; change the base scale instead.

## Layout rules
Mobile first; sections use `py-16 sm:py-20`; content in `.container-x`; side gutters never below 16px; nothing wider than the viewport (verified at 360/768/1280). Motion respects `prefers-reduced-motion`. Focus ring is tangerine 3px on every focusable element.

## Re-skinning for another GoTour brand
1. Change the colour/font tokens in `@theme`. If you change fonts: `npm i @fontsource-variable/<font>`, update the two `@font-face` blocks and the preload list in `App\Support\Seo::fontPreloads()`.
2. Check contrast of text-on-colour pairs (AA 4.5:1 normal, 3:1 large). Keep one dark colour for text, one strong action colour for buttons.
3. Admin > Site settings: brand name, legal company name, logo, favicon, default SEO.
4. Change seeders (`CatalogSeeder`, `QuizSeeder`, `ContentSeeder`, `PagesSeeder`) and `config/goscottish.php` defaults; replace `database/seed-images/` + `credits.json`, update `ImageSeeder` mapping and the destinations in the hero quiz question.
5. The `.flag-rule` under section headings (blue + red) and the decorative country map (`components/scotland-map.blade.php`, generated from Natural Earth 1:50m map units) are brand-specific: swap them for another country.
6. Run `npm run build` and `php artisan test`.
