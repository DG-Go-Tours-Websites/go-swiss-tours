// Builds database/seeders/data/source/landings/{slug}.php (typed sections, see resources/views/landing/sections/*) from the
// goswisstours.com pages: the four tour-type pages (self-drive, chauffeur-driven, coach-tours, rail-tours) and the eight
// special-interest pages (honeymoon, luxury, small-group, group, escorted, private, senior, women). Text is copied as written;
// only the order and the section types are ours. Images are "src:YYYY/MM/file" references downloaded by `source:import`.
// Usage: node scripts/source-import/build-swiss-landings.mjs <out-dir> [only-slug ...]
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const [outDir, ...only] = process.argv.slice(2);
mkdirSync(outDir, { recursive: true });
const UA = { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131' };
const ent = (s) => s.replace(/&#8217;|&#039;|&#39;/g, '’').replace(/&#8216;/g, '‘').replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#8212;/g, '—')
  .replace(/&#8230;/g, '…').replace(/&#038;|&amp;/g, '&').replace(/&nbsp;|&#160;/g, ' ');
const lined = (h) => ent(h.replace(/<(script|style)[\s\S]*?<\/\1>/g, '').replace(/<img[^>]*src="([^"]+)"[^>]*>/g, '\n[IMG $1]\n').replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<(p|div|br|section|li)[^>]*>/g, '\n').replace(/<[^>]+>/g, ''))
  .replace(/[ \t]+/g, ' ').split('\n').map((l) => l.trim()).filter(Boolean)
  .reduce((a, l) => { if (a.at(-1) === '##') a[a.length - 1] = `## ${l}`; else a.push(l); return a; }, []).filter((l) => l !== '##');
const dedupe = (a) => a.filter((x, i) => a.indexOf(x) === i);
const ref = (u) => (u && /wp-content\/uploads\/(.+)$/.exec(u) ? `src:${/wp-content\/uploads\/(.+)$/.exec(u)[1].replace(/-\d+x\d+(\.\w+)$/, '$1')}` : null);
const h = (l) => (l ?? '').replace(/^## /, '').trim();
const isH = (l) => (l ?? '').startsWith('## ');

// PHP literal
const php = (v, ind = 0) => {
  const pad = '    '.repeat(ind + 1), end = '    '.repeat(ind);
  if (v === null || v === undefined) return 'null';
  if (typeof v === 'string') return `'${v.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
  if (typeof v === 'number' || typeof v === 'boolean') return String(v);
  if (Array.isArray(v)) return v.every((x) => typeof x !== 'object' || x === null) && v.join('').length < 90 ? `[${v.map((x) => php(x)).join(', ')}]` : `[\n${v.map((x) => `${pad}${php(x, ind + 1)},`).join('\n')}\n${end}]`;
  return `[\n${Object.entries(v).map(([k, x]) => `${pad}'${k}' => ${php(x, ind + 1)},`).join('\n')}\n${end}]`;
};

const pages = await (await fetch('https://goswisstours.com/wp-json/wp/v2/pages?per_page=100', { headers: UA })).json();
const upload = (slug) => (pages.find((p) => p.slug === slug)?.content.rendered.match(/https:\/\/goswisstours\.com\/wp-content\/uploads\/[^"'\s)]+/g) ?? []);
const SEO = {};

// the package slugs a page lists, in order (cards show the package title; map through packages.json titles)
import { readFileSync } from 'node:fs';
const pkgs = JSON.parse(readFileSync(new URL('../../database/seeders/data/source/packages.json', import.meta.url), 'utf8'));
const norm = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
const bySlug = Object.fromEntries(pkgs.map((p) => [norm(p.title), p.slug]));
const cardSlugs = (ls) => dedupe(ls.filter((l, i) => isH(l) && /^## \$/.test(ls[i + 1] ?? '') && bySlug[norm(h(l))]).map((l) => bySlug[norm(h(l))]));

// ---------------------------------------------------------------- tour-type pages
const TOUR = {
  'self-drive': { key: 'self-drive', hero: 'src:2026/04/hero-image-11.webp', label: 'Self Drive Tours' },
  'chauffeur-driven': { key: 'chauffeur-driven', hero: 'src:2026/04/hero-image-11.webp', label: 'Chauffeur Driven Tours' },
  'coach-tours': { key: 'coach-tours', hero: 'src:2026/04/hero-image-11.webp', label: 'Coach Tours' },
  'rail-tours': { key: 'rail-tours', hero: 'src:2026/04/hero-image-11.webp', label: 'Rail Tours' },
};

function tourPage(slug) {
  const page = pages.find((p) => p.slug === slug);
  const ls = lined(page.content.rendered);
  const first = ls.findIndex((l) => /^## /.test(l));
  // hero: "## FIND THE BEST VALUE SELF DRIVE" / "## Trip TO Switzerland" (rail: "## FIND THE BEST VALUE" / "## Rail Tours in Switzerland")
  const t1 = h(ls[first]), t2 = h(ls[first + 1]);
  // four value props: "## " then lines
  const notice = ls.findIndex((l) => /Notice: JavaScript/.test(l));
  const heads = []; // headings after the survey notice: four value props, then the intro
  for (let i = notice + 1; i < ls.length; i++) if (isH(ls[i])) heads.push(i);
  const props = heads.slice(0, 4).map((i) => [h(ls[i]), ls.slice(i + 1, heads[heads.indexOf(i) + 1]).filter((x) => !isH(x) && !/^\[IMG/.test(x)).join(' ')]);
  const intro = heads.slice(4).find((i) => !isH(ls[i + 1] ?? '##') && (ls[i + 1] ?? '').length > 80 && !/Special Offers|Why Choose/.test(ls[i]));
  const slugs = dedupe([...cardSlugs(ls), ...pkgs.filter((p) => p.tour_type.includes(slug)).map((p) => p.slug)]);
  const offer = ls.findIndex((l) => /Special Offers for All Travelers/.test(l));
  const sections = [
    { type: 'hero', image: TOUR[slug].hero, eyebrow: 'Switzerland · Explore Switzerland', title: t1.replace(/\s+/g, ' '), accent: t2, text: h(ls[intro + 1]).slice(0, 0) || ls[intro + 1],
      trust: ['4.9 · 182+ Reviews', 'Trusted Expertise', '24/7 Support'] },
    { type: 'stats', items: props.length === 4 ? props : [['Best Value', 'Quality and transparent pricing for all tours.'], ['Trusted Expertise', 'Switzerland travel specialists crafting seamless journeys.'], ['Expert Guides', 'Knowledgeable guides showcasing Switzerland.'], ['24/7 Support', 'Dedicated support for your Switzerland journey.']],
      pills: ['120 Switzerland Locations', '89 Personalized Tours', '15 Professional Guides'] },
    { type: 'intro', image: pickImage(slug), eyebrow: TOUR[slug].label, title: h(ls[intro]), accent: null, paras: [ls[intro + 1]], checks: [], button: 'Get Quote Now' },
    { type: 'packages', eyebrow: TOUR[slug].label, title: `${TOUR[slug].label} Packages`, accent: null, text: null, packages: slugs },
  ];
  if (offer >= 0) sections.push({ type: 'discount', eyebrow: 'Special Offers', title: h(ls[offer]), accent: null, text: ls[offer + 1], button: h(ls[offer + 2]).replace(/^## /, '') || 'Get Offer Now!' });
  const seo = { title: `${TOUR[slug].label} in Switzerland`, meta: ls[intro + 1].slice(0, 155) };
  return { title: `${TOUR[slug].label} in Switzerland`, seo_title: `${seo.title} | Go Swiss Tours`, meta_description: seo.meta, sections };
}

function pickImage(slug) {
  const ups = upload(slug).map((u) => u.replace(/-\d+x\d+(\.\w+)$/, '$1').replace(/-scaled(\.\w+)$/, '$1'));
  const want = { 'self-drive': /Your-Switzerland-Your-Way/, 'chauffeur-driven': /Travel-in-Luxury/, 'coach-tours': /untitled-design-55|hero-image-23/, 'rail-tours': /Featured-Image-10/ }[slug];
  return ref(ups.find((u) => want.test(u)) ?? ups.find((u) => /hero-image/.test(u)) ?? null);
}

// ---------------------------------------------------------------- special-interest pages
const SPECIAL = ['honeymoon', 'luxury-tours', 'small-group-tours', 'group-tours', 'escorted-tours', 'private-tours', 'senior-tours', 'women-tours'];

function specialPage(slug) {
  const page = pages.find((p) => p.slug === slug);
  const ls = lined(page.content.rendered).filter((l) => !/^\[IMG/.test(l) || /uploads/.test(l));
  const txt = ls.filter((l) => !/^\[IMG/.test(l));
  const n = txt.findIndex((l) => /Notice: JavaScript/.test(l));
  const heads = txt.slice(0, n).filter(isH);
  const eyebrow = h(heads[0]), title = h(heads[1]);
  const heroText = txt.slice(0, n).filter((l) => !isH(l) && !/Get Quote Now/.test(l)).pop() ?? '';
  const afterN = txt.slice(n + 1);
  const trust = afterN.filter((l) => !isH(l)).slice(0, 3);
  const statStart = afterN.findIndex((l) => isH(l) && /\d/.test(l));
  const stats = afterN.slice(statStart, statStart + 4).map(h);

  // generic helpers on the text after the stats
  const rest = afterN.slice(statStart + 4);
  const pairs = (from, count) => { // "## Title" / "text" pairs starting at index from (deduped)
    const out = [];
    for (let i = from; i < rest.length && out.length < count; i++) if (isH(rest[i]) && rest[i + 1] && !isH(rest[i + 1])) out.push([h(rest[i]), rest[i + 1]]);
    return out;
  };
  // intro block: "## eyebrow", "## title", text
  const i0 = rest.findIndex((l) => isH(l));
  const intro = { eyebrow: h(rest[i0]), title: h(rest[i0 + 1]), text: rest[i0 + 2] };
  const introItems = dedupe(pairs(i0 + 3, 3).map((x) => JSON.stringify(x))).map((x) => JSON.parse(x));

  // the "cards" block (variants) ends where the package discount badges begin
  const pk = rest.findIndex((l) => /^\d+% Off$/.test(l));
  const pkHead = [rest[pk - 3], rest[pk - 2], rest[pk - 1]]; // eyebrow, title, text (text is a plain line)
  const slugs = cardSlugs(rest);

  // after the package cards: custom block, features, why, compare, faq, gallery, reviews, final ask
  const lastCard = rest.map((l, i) => (/^Curated Activity$/.test(l) ? i : -1)).filter((i) => i >= 0).pop() ?? pk;
  const tail = rest.slice(lastCard + 1);
  const t = (re) => tail.findIndex((l) => re.test(l));
  const iBtn = t(/Request a Custom Tour|Build My Custom Tour/i);
  const custom = { eyebrow: h(tail[iBtn - 3]), title: h(tail[iBtn - 2]), text: tail[iBtn - 1], button: tail[iBtn] };
  const pills = tail.slice(iBtn + 1).filter(isH).slice(0, 4).map(h);

  const iFeat = tail.findIndex((l, i) => i > iBtn + 4 && isH(l) && isH(tail[i + 1]) && !isH(tail[i + 2] ?? '##'));
  const feat = { eyebrow: h(tail[iFeat]), title: h(tail[iFeat + 1]), text: tail[iFeat + 2] };
  const featItems = dedupe(pairs.call(null, 0, 0).map(String)); // placeholder
  const sect = (start, count) => { const o = []; for (let i = start; i < tail.length && o.length < count; i++) if (isH(tail[i]) && tail[i + 1] && !isH(tail[i + 1])) { const k = JSON.stringify([h(tail[i]), tail[i + 1]]); if (!o.some((x) => JSON.stringify(x) === k)) o.push([h(tail[i]), tail[i + 1]]); } return o; };
  const featList = sect(iFeat + 3, 4);
  const iWhy = tail.findIndex((l, i) => i > iFeat + 3 && isH(l) && isH(tail[i + 1]) && !isH(tail[i + 2] ?? '##') && i > iFeat + 12);
  const why = { eyebrow: h(tail[iWhy]), title: h(tail[iWhy + 1]) };
  const whyList = sect(iWhy + 2, 4);
  const iCmp = tail.findIndex((l, i) => i > iWhy + 8 && isH(l) && isH(tail[i + 1]) && tail[i + 2] && !isH(tail[i + 2]) && tail[i + 2].length > 80);
  const cmp = { eyebrow: h(tail[iCmp]), title: h(tail[iCmp + 1]), text: tail[iCmp + 2] };
  const iUsHdr = tail.findIndex((l, i) => i > iCmp && /^## Go Swiss Tours$/.test(l));
  const us = sect(iUsHdr + 2, 4);
  const iDiy = tail.findIndex((l, i) => i > iUsHdr && /^## Doing It Yourself$/.test(l));
  const diy = sect(iDiy + 2, 4);
  const iFaq = tail.findIndex((l) => /^## Frequently Asked Questions$/.test(l));
  const iGal = tail.findIndex((l) => /^## gallery$/i.test(l));
  const faqs = [];
  for (let i = iFaq + 1; i < iGal; i++) if (/\?$/.test(tail[i]) && tail[i + 1] && !/\?$/.test(tail[i + 1])) faqs.push([tail[i], tail[i + 1]]);
  const iRev = tail.findIndex((l) => /^“|^"/.test(l));
  const revs = [];
  for (let i = iRev; i < tail.length; i++) if (/^[“"]/.test(tail[i])) {
    const nm = tail.slice(i + 1, i + 4).find((x) => isH(x) && /^## [A-Z][a-z]+ [A-Z]\.?$/.test(x));
    const trip = tail[tail.indexOf(nm, i) + 1];
    if (nm) revs.push([h(nm), trip, tail[i].replace(/^[“"]|[”"]$/g, '')]);
  }
  const iAsk = tail.findIndex((l) => /^## Your .* Begins Here$|Begins Here$/.test(l) && isH(l));
  const ask = { eyebrow: h(tail[iAsk]), title: h(tail[iAsk + 1]), text: tail[iAsk + 2], button: tail.slice(iAsk + 3).find((l) => !isH(l) && l.length > 12 && !/Secure Booking|Free Quote|Trusted Swiss/.test(l)) };
  const asks = tail.slice(iAsk + 3).filter((l) => !isH(l)).slice(0, 3);

  const ups = upload(slug).map((u) => u.replace(/-\d+x\d+(\.\w+)$/, '$1').replace(/-scaled(\.\w+)$/, '$1'));
  const gal = ['St.-Moritz', 'Matterhorn-Zermatt-1', 'Lucerne-1', 'Lake-Geneva-Montreux-1', 'Jungfraubahn-Jungfrau', 'Bern-Old-Town', 'wengen-switzerland'];
  const labels = ['St. Moritz', 'Matterhorn, Zermatt', 'Lucerne', 'Lake Geneva, Montreux', 'Jungfraubahn, Jungfrau', 'Bern Old Town', 'Wengen'];
  const galItems = gal.map((g, i) => [ref(ups.find((u) => u.includes(g))), labels[i]]).filter((x) => x[0]);
  const heroImg = ref(ups.find((u) => /Edelweiss/.test(u))) ?? ref(ups.find((u) => /hero-image/.test(u)));

  const sections = [
    { type: 'hero', image: heroImg, eyebrow: `Switzerland · ${eyebrow}`, title, accent: null, text: heroText, trust },
    { type: 'stats', items: stats.map((s) => [s, '']), pills: [] },
    { type: 'features', eyebrow: intro.eyebrow, title: intro.title, accent: null, text: intro.text, items: introItems.map(([a, b]) => ['pin', a, b]), button: 'Get Quote Now' },
  ];
  // the page's own variant cards (e.g. "Classic Switzerland Tours") sit between the intro and the package heading
  const cardsStart = rest.findIndex((l, i) => i > i0 + 12 && isH(l) && isH(rest[i + 1]) && rest[i + 2] && !isH(rest[i + 2]));
  const cardItems = [];
  for (let i = cardsStart + 3; i < pk - 3; i++) if (isH(rest[i]) && rest[i + 1] && !isH(rest[i + 1]) && !/^Custom-Built/.test(rest[i])) cardItems.push([h(rest[i]), rest[i + 1], rest.slice(i + 2, i + 5).filter((x) => !isH(x) && !/Get Quote/.test(x))]);
  if (cardItems.length) sections.push({ type: 'cards', eyebrow: h(rest[cardsStart]), title: h(rest[cardsStart + 1]), accent: null, text: rest[cardsStart + 2], items: cardItems });
  sections.push({ type: 'packages', eyebrow: h(pkHead[0]), title: h(pkHead[1]), accent: null, text: pkHead[2], packages: slugs });
  sections.push({ type: 'custom', ...custom, accent: null, pills });
  sections.push({ type: 'features', eyebrow: feat.eyebrow, title: feat.title, accent: null, text: feat.text, items: featList.map(([a, b]) => ['check', a, b]) });
  sections.push({ type: 'features', eyebrow: why.eyebrow, title: why.title, accent: null, text: null, items: whyList.map(([a, b]) => ['heart', a, b]) });
  sections.push({ type: 'compare', eyebrow: cmp.eyebrow, title: cmp.title, accent: null, text: cmp.text, us_title: 'Go Swiss Tours', us, diy });
  sections.push({ type: 'faq', eyebrow: 'Got Questions?', title: 'Frequently Asked Questions', accent: null, items: faqs });
  if (galItems.length) sections.push({ type: 'gallery', eyebrow: 'Gallery', title: 'The Essence of Switzerland', accent: null, text: 'Step into the beauty of Switzerland through our gallery. Each image captures alpine peaks, crystal-clear lakes, charming towns, and the unforgettable moments that make Switzerland truly special.', items: galItems });
  if (revs.length) sections.push({ type: 'reviews', eyebrow: 'Journey Highlights', title: 'What Travelers Are Saying About Our Tours', accent: null, items: revs });
  sections.push({ type: 'ask', eyebrow: ask.eyebrow, title: ask.title, accent: null, text: ask.text, button: ask.button, checks: asks });
  return { title: `${eyebrow}`, seo_title: `${eyebrow} in Switzerland | Go Swiss Tours`, meta_description: heroText.slice(0, 155), sections, diag: { stats, pk, slugs: slugs.length, cards: cardItems.length, faqs: faqs.length, revs: revs.length, us: us.length, diy: diy.length, gal: galItems.length } };
}

for (const slug of [...Object.keys(TOUR), ...SPECIAL]) {
  if (only.length && !only.includes(slug)) continue;
  const data = TOUR[slug] ? tourPage(slug) : specialPage(slug);
  const diag = data.diag; delete data.diag;
  const file = { 'self-drive': 'selfdrive', 'honeymoon': 'honeymoon' }[slug] ?? slug;
  writeFileSync(join(outDir, `${file}.php`), `<?php\n\n// Copied from https://goswisstours.com/${slug}/ (${new Date().toISOString().slice(0, 10)}). Text as written on the source; images are source uploads\n// ("src:" paths, imported by \`php artisan source:import\`). Section types: see resources/views/landing/sections/*.\n// Generated by scripts/source-import/build-swiss-landings.mjs.\nreturn ${php(data)};\n`);
  console.log(slug.padEnd(20), data.sections.map((s) => s.type).join(','), JSON.stringify(diag ?? ''));
}
