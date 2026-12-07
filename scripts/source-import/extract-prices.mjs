// Read "TITLE (N Days) From $WAS $NOW" cards from saved goswisstours.com pages and add price_was / price_from to packages.json.
// Usage: node scripts/source-import/extract-prices.mjs <packages.json> <page1.html> [page2.html ...]
import { readFileSync, writeFileSync } from 'node:fs';
const [pkgFile, ...pages] = process.argv.slice(2);
const pkgs = JSON.parse(readFileSync(pkgFile, 'utf8'));
const norm = (s) => s.replace(/&#8211;|&#038;|&amp;/g, (m) => (m === '&#8211;' ? '–' : '&')).replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();
const found = {};
for (const f of pages) {
  const text = norm(readFileSync(f, 'utf8'));
  for (const m of text.matchAll(/([a-z][a-z0-9'’ ,&()–-]{4,90}?\(\d+ days?\)) from \$([\d,]+)(?: \$([\d,]+))?/g)) {
    const title = m[1].replace(/^.*?(?=(chauffeured |the |signature |scottish |essential |best |scotland |isles |legends |journey |timeless |royal |icons |grand |a |an |historic |highlights |wales |discover |wonders |majestic |scenic ))/, '').trim();
    const was = +m[2].replace(/,/g, ''), now = m[3] ? +m[3].replace(/,/g, '') : null;
    found[title] ??= { was: now ? was : null, now: now ?? was };
  }
}
let hit = 0;
for (const p of pkgs) {
  const t = p.title.toLowerCase().replace(/\s+/g, ' ');
  const f = found[t];
  if (f) { p.price_from = f.now; p.price_was = f.was; hit++; } else { p.price_from = null; p.price_was = null; }
}
writeFileSync(pkgFile, JSON.stringify(pkgs, null, 1));
console.log(`prices for ${hit} of ${pkgs.length} packages`);
for (const p of pkgs) if (p.price_from) console.log(' ', p.title, p.price_was, '->', p.price_from, p.price_was && p.price_was < p.price_from ? '  <-- was < now (source data)' : '');
console.log('titles on cards without a package:', Object.keys(found).filter((t) => !pkgs.some((p) => p.title.toLowerCase().replace(/\s+/g, ' ') === t)).join(' | '));
