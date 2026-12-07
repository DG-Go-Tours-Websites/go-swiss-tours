// Extract goswisstours.com pages (REST dumps) into pages.json: slug, title, cleaned HTML body, word count, image URLs.
// Usage: node scripts/source-import/extract-pages.mjs <out.json> <pages-*.json ...>
import { readFileSync, writeFileSync } from 'node:fs';
const [out, ...files] = process.argv.slice(2);
const ent = (s) => s.replace(/&#8217;|&#039;|&#39;|&#8216;/g, "'").replace(/&#8220;|&#8221;/g, '"').replace(/&#8211;/g, '–').replace(/&#8212;/g, '—')
  .replace(/&#8230;/g, '…').replace(/&#038;/g, '&').replace(/&nbsp;|&#160;/g, ' ');
// Keep only simple, safe tags (Html::clean runs again on save); drop page-builder wrappers, scripts, forms, iframes.
const clean = (h) => {
  h = h.replace(/<(script|style|noscript|form|iframe|svg|button)[\s\S]*?<\/\1>/gi, '');
  h = h.replace(/<img[^>]*>/gi, '');                                    // inline images are dropped (featured image is kept)
  h = h.replace(/<(\/?)(h1|h2)(\s[^>]*)?>/gi, '<$1h2>').replace(/<(\/?)(h3|h4|h5|h6)(\s[^>]*)?>/gi, '<$1h3>');
  h = h.replace(/<(\/?)(p|ul|ol|li|strong|b|em|i|blockquote|br)(\s[^>]*)?>/gi, (m, c, t) => `<${c}${t.toLowerCase() === 'b' ? 'strong' : t.toLowerCase() === 'i' ? 'em' : t.toLowerCase()}>`);
  h = h.replace(/<a\s[^>]*href="([^"]+)"[^>]*>/gi, (m, href) => `<a href="${href.replace(/^https?:\/\/(www\.)?goswisstours\.com/i, '')}">`);
  h = h.replace(/<(?!\/?(h2|h3|p|ul|ol|li|strong|em|blockquote|br|a)\b)[^>]+>/gi, '');   // unwrap everything else
  h = ent(h).replace(/<p>\s*<\/p>|<h[23]>\s*<\/h[23]>|<li>\s*<\/li>/g, '').replace(/[ \t]+/g, ' ').replace(/\s*\n\s*/g, '\n').replace(/\n{2,}/g, '\n').trim();
  return h;
};
const text = (h) => ent(h.replace(/<[^>]+>/g, ' ')).replace(/\s+/g, ' ').trim();
const seen = new Set();
const pages = files.flatMap((f) => { try { return JSON.parse(readFileSync(f, 'utf8')); } catch { return []; } }).filter((p) => !seen.has(p.id) && seen.add(p.id));
const result = pages.map((p) => {
  const body = clean(p.content.rendered);
  const imgs = [...new Set([...p.content.rendered.matchAll(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/gi)].map((m) => m[1].replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1')))];
  return { source_id: p.id, slug: p.slug, url: p.link, title: text(p.title.rendered), modified: p.modified, body, words: text(body).split(' ').length, images: imgs };
});
writeFileSync(out, JSON.stringify(result, null, 1));
for (const r of result.sort((a, b) => a.slug.localeCompare(b.slug))) console.log(r.slug.padEnd(70), String(r.words).padStart(6), 'words', String(r.images.length).padStart(4), 'img');
