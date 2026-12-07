// Extract goswisstours.com blog posts (REST dump) into posts.json: title, date, category, excerpt, cleaned HTML body,
// featured image URL (resolved through /wp-json/wp/v2/media). Copy is kept as written; only page-builder markup is removed.
// Usage: node scripts/source-import/extract-posts.mjs <out.json> <categories.json> <posts-1.json> [posts-2.json ...]
import { readFileSync, writeFileSync } from 'node:fs';
const [out, catFile, ...files] = process.argv.slice(2);
const cats = Object.fromEntries(JSON.parse(readFileSync(catFile, 'utf8')).map((c) => [c.id, c.name.replace(/&amp;/g, '&')]));
const posts = files.flatMap((f) => JSON.parse(readFileSync(f, 'utf8'))).filter((p) => p.status === 'publish' || !p.status);
const UA = { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131' };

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

const ids = [...new Set(posts.map((p) => p.featured_media).filter(Boolean))];
const media = {};
for (let i = 0; i < ids.length; i += 100) {
  const r = await fetch(`https://goswisstours.com/wp-json/wp/v2/media?per_page=100&include=${ids.slice(i, i + 100).join(',')}&_fields=id,source_url,alt_text,media_details`, { headers: UA });
  for (const m of await r.json()) media[m.id] = { url: m.source_url, alt: m.alt_text || '', w: m.media_details?.width || null };
}

// Only the posts listed in the public sitemap (the API also returns a few unlisted ones).
const listed = process.env.SITEMAP ? new Set([...readFileSync(process.env.SITEMAP, 'utf8').matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1])) : null;
// Posts without a featured image use the first photo in the body.
const firstImg = (h) => { const m = h.match(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/i); return m ? { url: m[1].replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1'), alt: '', w: null, inline: true } : null; };
const result = posts.filter((p) => !listed || listed.has(p.link)).map((p) => {
  const body = clean(p.content.rendered);
  return {
    source_id: p.id, slug: p.slug, url: p.link, date: p.date, modified: p.modified,
    title: text(p.title.rendered), excerpt: text(p.excerpt?.rendered || '').replace(/\s*\[…\]|\s*Read More.*$/i, '').slice(0, 300),
    category: (p.categories || []).map((c) => cats[c]).filter(Boolean)[0] || null, categories: (p.categories || []).map((c) => cats[c]).filter(Boolean),
    body, words: text(body).split(' ').length, image: media[p.featured_media] || firstImg(p.content.rendered),
  };
});
writeFileSync(out, JSON.stringify(result, null, 1));
console.log(result.length, 'posts;', result.filter((p) => p.image).length, 'with featured image;', result.filter((p) => p.words < 60).length, 'very short (<60 words)');
for (const p of result.filter((p) => p.words < 60)) console.log('  short:', p.slug, p.words, 'words');
