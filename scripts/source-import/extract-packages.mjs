// Extract the goswisstours.com packages (WordPress REST dump) into structured JSON for SourceSiteSeeder.
// Usage: node scripts/source-import/extract-packages.mjs <package-1.json> <tour-type-1.json> <out.json>
// Text is copied as written (only HTML entities and whitespace are normalised). Nothing is invented.
import { readFileSync, writeFileSync } from 'node:fs';

const [pkgFile, typeFile, out] = process.argv.slice(2);
const pkgs = JSON.parse(readFileSync(pkgFile, 'utf8'));
const types = Object.fromEntries(JSON.parse(readFileSync(typeFile, 'utf8')).map((t) => [t.id, t.slug]));

const ent = (s) => s.replace(/&#8217;|&#039;|&#39;/g, "'").replace(/&#8216;/g, "'").replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#038;/g, '&')
  .replace(/&#8212;/g, '—').replace(/&#8230;/g, '…').replace(/&amp;/g, '&').replace(/&nbsp;|&#160;/g, ' ').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&#215;/g, '×');
export const toText = (h) => ent(h.replace(/<(script|style|noscript)[\s\S]*?<\/\1>/g, '')
  .replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ').replace(/<(p|div|br|section|span class="elementor-icon-list-text")[^>]*>/g, '\n')
  .replace(/<[^>]+>/g, '')).replace(/[ \t]+/g, ' ').replace(/ *\n */g, '\n').replace(/\n(- \n)+/g, '\n- ').replace(/\n{2,}/g, '\n').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1');

const result = [];
for (const p of pkgs) {
  const html = p.content.rendered;
  const text = toText(html);
  const title = ent(p.title.rendered).trim();
  const daysMatch = title.match(/\((\d+)\s*Days?\)/i);

  // itinerary: "DAY 1: TITLE" then body until the next day or the closing blocks
  const days = [];
  // body = following lines up to the next "DAY n:" line or a closing block (a day may have no body)
  const re = /(?:^|\n)\s*DAY\s+(\d+)\s*[:\-–]\s*([^\n]+)((?:\n(?!\s*DAY\s+\d+\s*[:\-–]|## MORE REASONS|## WHICH WAY|- Highlights)[^\n]*)*)/gi;
  for (const m of text.matchAll(re)) {
    days.push({ n: +m[1], title: m[2].trim(), body: m[3].split('\n').map((l) => l.replace(/^- /, '').trim()).filter((l) => l && !l.startsWith('## ')).join('\n') });
  }

  // some pages contain a second itinerary block (day numbers restart): keep the first block only
  const restart = days.findIndex((d, i) => i > 0 && d.n <= days[i - 1].n);
  if (restart > 0) days.splice(restart);

  // description: the paragraph(s) between the rating line and Day 1
  const d1 = text.search(/\n\s*DAY\s+1\s*[:\-–]/i);
  let lead = d1 > 0 ? text.slice(0, d1) : '';
  const rate = lead.search(/customer reviews?\s*\n/i);
  if (rate >= 0) lead = lead.slice(lead.indexOf('\n', rate) + 1);
  else lead = lead.split('\n## ').pop().split('\n').slice(1).join('\n');
  const description = lead.split('\n').map((l) => l.trim()).filter((l) => l && !l.startsWith('-') && !l.startsWith('##')).join('\n\n');
  const ratingLine = (text.match(/(\d\.\d)\s*⭐?\s*(\d+)\s*customer reviews?/i) || []).slice(1);

  // tabs (Essential Addons tabs): <div id="highlights-tab">, "overnights-tab", "package-includes-tab", each a <ul> of <h5>/<li> items
  const tab = (id) => {
    const at = html.indexOf(`id="${id}"`);
    if (at < 0) return [];
    const next = html.slice(at + 10).search(/id="[a-z-]+-tab"/);
    const chunk = html.slice(at, next < 0 ? at + 20000 : at + 10 + next);
    return [...chunk.matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => toText(m[1]).replace(/^##\s*/, '').replace(/\s+/g, ' ').trim()).filter(Boolean);
  };
  const highlights = tab('highlights-tab');
  const overnights = tab('overnights-tab').map((i) => { const m = i.match(/^(.*?)\s*[–-]\s*(\d+)\s*Night/i); return m ? { place: m[1].trim(), nights: +m[2] } : { place: i, nights: null }; });
  const includes = tab('package-includes-tab');

  const prices = [...new Set([...text.matchAll(/\$\s?([\d,]{3,})/g)].map((m) => +m[1].replace(/,/g, '')))];
  const imgs = [...new Set([...html.matchAll(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/g)].map((m) => full(m[1])))];
  const dayImgs = imgs.filter((s) => /\/Day[-_ ]?\d/i.test(s));

  result.push({
    source_id: p.id, slug: p.slug, url: p.link, title, days_in_title: daysMatch ? +daysMatch[1] : null,
    tour_type: (p['tour-type'] || []).map((id) => types[id]).filter(Boolean),
    description, rating_claim: ratingLine.length ? { rating: ratingLine[0], reviews: +ratingLine[1] } : null,
    itinerary: days, highlights, overnights, includes, prices, featured_media: p.featured_media || null,
    images: imgs, day_images: dayImgs, modified: p.modified,
  });
}
writeFileSync(out, JSON.stringify(result, null, 1));
for (const r of result) {
  console.log([r.slug.padEnd(58), String(r.tour_type).padEnd(28), 'd' + r.days_in_title, 'it' + r.itinerary.length, 'hl' + r.highlights.length, 'on' + r.overnights.length, 'inc' + r.includes.length,
    'desc' + r.description.length, 'img' + r.images.length, '$' + r.prices.join('/')].join(' '));
}
