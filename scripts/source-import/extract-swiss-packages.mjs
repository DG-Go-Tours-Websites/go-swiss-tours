// Extract the goswisstours.com packages into database/seeders/data/source/packages.json (same shape the importer reads).
// The WordPress REST body of a package is almost empty (Elementor builds the page), so each package page is fetched
// and read: description, duration, price, itinerary (with the two day photos), per-day highlights, accommodation,
// "Package Includes". Text is copied as written (entities and whitespace normalised only). Nothing is invented.
// Usage: node scripts/source-import/extract-swiss-packages.mjs <rest-package.json> <rest-tour-type.json> <out.json> [cache-dir]
import { existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const [pkgFile, typeFile, out, cache = '.cache'] = process.argv.slice(2);
mkdirSync(cache, { recursive: true });
const UA = { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131' };
const pkgs = JSON.parse(readFileSync(pkgFile, 'utf8'));
const types = Object.fromEntries(JSON.parse(readFileSync(typeFile, 'utf8')).map((t) => [t.id, t.slug]));

const ent = (s) => s.replace(/&#8217;|&#039;|&#39;|&#8216;/g, '’').replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#038;|&amp;/g, '&')
  .replace(/&#8212;/g, '—').replace(/&#8230;/g, '…').replace(/&nbsp;|&#160;/g, ' ').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&#215;/g, '×');
const strip = (h) => ent(h.replace(/<(script|style|noscript|svg)[\s\S]*?<\/\1>/g, '').replace(/<img[^>]*>/g, '')
  .replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ').replace(/<(p|div|br|section|tr|ul|ol)[^>]*>/g, '\n').replace(/<[^>]+>/g, ''))
  .replace(/[ \t]+/g, ' ').replace(/ *\n */g, '\n').replace(/\n(- ?\n)+/g, '\n- ').replace(/\n{2,}/g, '\n').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/-scaled(\.(jpe?g|png|webp))$/i, '$1');

async function page(url, slug) {
  const f = join(cache, `${slug}.html`);
  if (existsSync(f)) return readFileSync(f, 'utf8');
  const r = await fetch(url, { headers: UA });
  const h = await r.text();
  writeFileSync(f, h);
  return h;
}

// featured images through the media endpoint
const ids = [...new Set(pkgs.map((p) => p.featured_media).filter(Boolean))];
const media = {};
for (let i = 0; i < ids.length; i += 50) {
  const r = await fetch(`https://goswisstours.com/wp-json/wp/v2/media?per_page=100&include=${ids.slice(i, i + 50).join(',')}&_fields=id,source_url`, { headers: UA });
  for (const m of await r.json()) media[m.id] = m.source_url;
}

const result = [];
for (const [i, p] of pkgs.entries()) {
  const html = await page(p.link, p.slug);
  const title = ent(p.title.rendered).trim();
  const body = html.slice(html.indexOf('<body'));
  const text = strip(body);

  // description: the paragraph under the package heading in the hero block
  const lines = text.split('\n');
  const hi = lines.findIndex((l, n) => l.startsWith('## ') && ent(l.slice(3)).trim() === title && lines[n + 1] && !lines[n + 1].startsWith('#') && n > 20);
  const heroDesc = hi >= 0 ? lines[hi + 1].trim() : '';
  const ii = lines.findIndex((l) => /^## Itinerary$/.test(l));
  const itinDesc = ii >= 0 ? lines[ii + 1].replace(/\*\*/g, '').trim() : '';
  const description = itinDesc.length > heroDesc.length ? itinDesc : heroDesc;

  const dur = text.match(/## Duration\n(\d+)\s*Days?/i);
  const price = text.match(/## Price\n\$([\d,]+)/);

  // itinerary details: "- \nDay N\nTitle\nBody\nOvernight ..." up to "## Tour Highlights"
  const sec = (a, b) => { const s = text.indexOf(a); if (s < 0) return ''; const e = b ? text.indexOf(b, s + a.length) : -1; return text.slice(s + a.length, e < 0 ? undefined : e); };
  const itinText = sec('## Itinerary Details', '## Tour Highlights');
  const itinerary = [];
  for (const m of itinText.matchAll(/(?:^|\n)-?\s*\nDAY (\d+)\n\s*([^\n]+)\n([\s\S]*?)(?=\n-?\s*\nDAY \d+\n|$)/gi)) {
    const rest = m[3].split('\n').map((l) => l.trim()).filter(Boolean);
    itinerary.push({ n: +m[1], title: m[2].trim(), body: rest.join('\n') });
  }

  // day photos: images named day-* between the "Day N" markers of the itinerary block
  const is = body.indexOf('Itinerary Details');
  const block = body.slice(is, body.indexOf('Tour Highlights', is) > 0 ? body.indexOf('Tour Highlights', is) : undefined);
  const marks = [...block.matchAll(/>\s*Day (\d+)\s*</gi)].map((m) => ({ n: +m[1], at: m.index }));
  const byDay = {};
  marks.forEach((mk, k) => {
    const chunk = block.slice(mk.at, marks[k + 1]?.at ?? undefined);
    byDay[mk.n] ??= [...new Set([...chunk.matchAll(/https:\/\/goswisstours\.com\/wp-content\/uploads\/[^"'\s)]+?\.(?:webp|jpe?g|png)/g)].map((x) => full(x[0])).filter((u) => /\/day-/i.test(u)))];
  });
  for (const d of itinerary) d.images = byDay[d.n] ?? [];

  // highlights: per day, the first bullet that is not just breakfast/overnight
  const hiText = sec('## Tour Highlights', '## Accommodations') || sec('## Tour Highlights', '## Package Includes');
  const highlights = [];
  for (const m of hiText.matchAll(/##\s*\nDAY (\d+)\s*[:—–-]\s*([^\n]+)\n((?:- [^\n]+\n?)*)/gi)) {
    const first = m[3].split('\n').find((l) => l.startsWith('- ') && !/^- (breakfast|overnight)/i.test(l));
    highlights.push(first ? first.slice(2).trim() : m[2].trim());
  }
  highlights.splice(6);

  // accommodation: "2 nights hotel accommodation in St. Moritz with breakfast"
  const acc = sec('## Accommodations', '## Package Includes');
  const overnights = [...acc.matchAll(/- (\d+) nights? [^\n]*? in ([^\n]+?)(?: with [^\n]*)?\n/g)].map((m) => ({ place: m[2].trim(), nights: +m[1] }));
  const accNote = acc.split('\n').filter((l) => l.trim() && !l.startsWith('- ')).join(' ').trim();

  // package includes: bullets (group headers such as "Rail Travel:" kept as prefixes)
  const incText = sec('## Package Includes', '## Enquire Now');
  const includes = [];
  let group = '';
  for (const l of incText.split('\n').map((x) => x.trim()).filter(Boolean)) {
    if (l.startsWith('- ')) includes.push(l.slice(2).trim()); else group = l;
  }

  const ttype = (p['tour-type'] || []).map((id) => types[id]).filter(Boolean);
  const cover = media[p.featured_media] ? full(media[p.featured_media]) : null;
  result.push({
    source_id: p.id, slug: p.slug, url: p.link, title, days_in_title: dur ? +dur[1] : (title.match(/(\d+)-Day/i)?.[1] ? +title.match(/(\d+)-Day/i)[1] : null),
    tour_type: ttype, description, rating_claim: null, itinerary, highlights, overnights, accommodation_note: accNote, includes, prices: [],
    featured_media: p.featured_media || null, images: [], day_images: Object.values(byDay).flat(), modified: p.modified, price_from: price ? +price[1].replace(/,/g, '') : null,
    price_was: null, cover,
  });
  console.log(String(i + 1).padStart(2), p.slug.slice(0, 58).padEnd(58), ttype.join(','), 'days', itinerary.length, 'hl', highlights.length, 'ov', overnights.length, 'inc', includes.length, 'img', Object.values(byDay).flat().length, price?.[1] ?? '-');
}
writeFileSync(out, JSON.stringify(result, null, 1));
