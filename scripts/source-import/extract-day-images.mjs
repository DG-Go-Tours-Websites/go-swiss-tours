// Adds per-day photos to packages.json: fetches each package page and reads the images inside each itinerary
// accordion item (<details> whose title starts "DAY n"). Also stores the first image as the cover.
// Usage: node scripts/source-import/extract-day-images.mjs database/seeders/data/source/packages.json
import { readFileSync, writeFileSync } from 'node:fs';
const file = process.argv[2];
const pkgs = JSON.parse(readFileSync(file, 'utf8'));
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1');
for (const p of pkgs) {
  const html = await (await fetch(p.url, { headers: { 'User-Agent': 'Mozilla/5.0' } })).text();
  const byDay = {};
  for (const m of html.matchAll(/<details[\s\S]*?<\/details>/g)) {
    const d = m[0].match(/<summary[\s\S]*?DAY\s+(\d+)/i);
    if (!d || byDay[d[1]]) continue;   // keep the first itinerary block only
    byDay[d[1]] = [...new Set([...m[0].matchAll(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/g)].map((i) => full(i[1])))];
  }
  p.itinerary = p.itinerary.map((d) => ({ ...d, images: byDay[d.n] ?? [] }));
  const og = html.match(/<meta property="og:image" content="([^"]+)"/);
  p.cover = og ? full(og[1]) : (p.images[0] ?? null);
  console.log(p.slug.padEnd(62), Object.keys(byDay).length, 'days with', Object.values(byDay).flat().length, 'img; cover', p.cover ? p.cover.split('/').pop() : '-');
}
writeFileSync(file, JSON.stringify(pkgs, null, 1));
