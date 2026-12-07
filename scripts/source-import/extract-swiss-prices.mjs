// Adds price_was / price_from / review counts / ratings to packages.json from the package cards that goswisstours.com shows on
// its tour-type pages, /packages/ and the home page ("Title / $was/pp / $now/pp / N Customer Reviews"; /packages/ also has a rating).
// Usage: node scripts/source-import/extract-swiss-prices.mjs <packages.json>
import { readFileSync, writeFileSync } from 'node:fs';

const [file] = process.argv.slice(2);
const pkgs = JSON.parse(readFileSync(file, 'utf8'));
const UA = { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131' };
const ent = (s) => s.replace(/&#8217;|&#039;/g, '’').replace(/&#8211;/g, '–').replace(/&#038;|&amp;/g, '&').replace(/&nbsp;|&#160;/g, ' ');
const lines = (h) => ent(h.replace(/<(script|style)[\s\S]*?<\/\1>/g, '').replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<(p|div|br|section|li)[^>]*>/g, '\n').replace(/<[^>]+>/g, ''))
  .replace(/[ \t]+/g, ' ').split('\n').map((l) => l.trim()).filter(Boolean);
const norm = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
const num = (s) => +s.replace(/[^\d]/g, '');

const found = {};
const pages = await (await fetch('https://goswisstours.com/wp-json/wp/v2/pages?per_page=100', { headers: UA })).json();
for (const slug of ['self-drive', 'chauffeur-driven', 'coach-tours', 'rail-tours', 'packages', 'home']) {
  const ls = lines(pages.find((p) => p.slug === slug).content.rendered);
  ls.forEach((l, i) => {
    if (!l.startsWith('## ')) return;
    const title = norm(l.slice(3));
    // card A: ## Title / ## $was/pp / ## $now/pp / N Customer Reviews
    let m = [ls[i + 1], ls[i + 2]].every((x) => /^## \$[\d,]+/.test(x ?? '')) ? [num(ls[i + 1]), num(ls[i + 2])] : null;
    // card B (/packages/): ## Title / 4.9 / (89 reviews) / ## $was / ## $now
    const rate = ls[i + 1]?.match(/^([\d.]+)$/) && ls[i + 2]?.match(/^\((\d+) reviews\)$/) && /^## \$/.test(ls[i + 3] ?? '') && /^## \$/.test(ls[i + 4] ?? '');
    if (rate) m = [num(ls[i + 3]), num(ls[i + 4])];
    if (!m) return;
    const reviews = ls.slice(i + 2, i + 8).map((x) => x.match(/^(\d+) Customer Reviews$/)?.[1]).find(Boolean);
    const f = (found[title] ??= {});
    f.was = Math.max(m[0], m[1]); f.now = Math.min(m[0], m[1]);
    if (rate) { f.rating = +ls[i + 1]; f.reviews = +ls[i + 2].match(/\d+/)[0]; } else if (reviews && !f.reviews) f.reviews = +reviews;
  });
}

let hit = 0;
for (const p of pkgs) {
  const f = found[norm(p.title)];
  if (!f) { console.log('no card for', p.title); continue; }
  hit++;
  p.price_from = f.now; p.price_was = f.was > f.now ? f.was : null;
  p.rating = f.rating ?? null; p.review_count = f.reviews ?? null;
}
writeFileSync(file, JSON.stringify(pkgs, null, 1));
console.log(`cards matched ${hit} of ${pkgs.length}`);
