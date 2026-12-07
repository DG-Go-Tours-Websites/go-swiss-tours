// Extract the non-package content of goswisstours.com (WordPress REST API) into
// database/seeders/data/source/swiss-content.json: FAQs, team, testimonials, posts, and the clean HTML of the
// content pages (about, why-us, terms, privacy, contact details). Text is copied as written (entities/whitespace only).
// Usage: node scripts/source-import/extract-swiss-content.mjs <out.json>
import { writeFileSync } from 'node:fs';

const [out] = process.argv.slice(2);
const UA = { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131' };
const get = async (u) => (await fetch(u, { headers: UA })).json();
const base = 'https://goswisstours.com/wp-json/wp/v2/';

const ent = (s) => s.replace(/&#8217;|&#039;|&#39;/g, '’').replace(/&#8216;/g, '‘').replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#8212;/g, '—')
  .replace(/&#8230;/g, '…').replace(/&#038;|&amp;/g, '&').replace(/&nbsp;|&#160;/g, ' ');
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/-scaled(\.(jpe?g|png|webp))$/i, '$1');
const text = (h) => ent(h.replace(/<[^>]+>/g, ' ')).replace(/\s+/g, ' ').trim();
// keep only simple, safe tags (Html::clean runs again on save); drop page-builder wrappers, scripts, forms, iframes, images
const clean = (h) => {
  h = h.replace(/<(script|style|noscript|form|iframe|svg|button)[\s\S]*?<\/\1>/gi, '').replace(/<img[^>]*>/gi, '');
  h = h.replace(/<(\/?)(h1|h2)(\s[^>]*)?>/gi, '<$1h2>').replace(/<(\/?)(h3|h4|h5|h6)(\s[^>]*)?>/gi, '<$1h3>');
  h = h.replace(/<(\/?)(p|ul|ol|li|strong|b|em|i|blockquote|br)(\s[^>]*)?>/gi, (m, c, t) => `<${c}${t.toLowerCase() === 'b' ? 'strong' : t.toLowerCase() === 'i' ? 'em' : t.toLowerCase()}>`);
  h = h.replace(/<a\s[^>]*href="([^"]+)"[^>]*>/gi, (m, href) => `<a href="${href.replace(/^https?:\/\/(www\.)?goswisstours\.com/i, '')}">`);
  h = h.replace(/<(?!\/?(h2|h3|p|ul|ol|li|strong|em|blockquote|br|a)\b)[^>]+>/gi, '');
  return ent(h).replace(/<p>\s*<\/p>|<h[23]>\s*<\/h[23]>|<li>\s*<\/li>/g, '').replace(/[ \t]+/g, ' ').replace(/\s*\n\s*/g, '\n').replace(/\n{2,}/g, '\n').trim();
};
const lined = (h) => ent(h.replace(/<(script|style)[\s\S]*?<\/\1>/g, '').replace(/<img[^>]*src="([^"]+)"[^>]*>/g, '\n[IMG $1]\n').replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<(p|div|br|section|li)[^>]*>/g, '\n').replace(/<[^>]+>/g, ''))
  .replace(/[ \t]+/g, ' ').split('\n').map((l) => l.trim()).filter(Boolean);

const pages = await get(`${base}pages?per_page=100`);
const page = (slug) => pages.find((p) => p.slug === slug);
const html = (slug) => page(slug)?.content.rendered ?? '';

// FAQs: "<n>. Question?" followed by the answer, under group headings
const faqs = [];
let group = '';
const fl = lined(html('frequently-asked-questions'));
for (let i = 0; i < fl.length; i++) {
  if (fl[i].startsWith('## ') && !/Frequently|Helpful|Complete the Survey|Embark|SWISS|PERSONAL|TOURS|DAYS/i.test(fl[i])) group = fl[i].slice(3).trim();
  const m = fl[i].match(/^(\d+)\.\s+(.+\?)$/);
  if (m) faqs.push({ n: +m[1], group, q: m[2].trim(), a: (fl[i + 1] ?? '').trim() });
}

// team: the people shown on /meet-our-team/ (the REST "team" posts hold template text from another site, not used)
const teamHtml = await (await fetch('https://goswisstours.com/meet-our-team/', { headers: UA })).text();
const photos = Object.fromEntries([...teamHtml.matchAll(/https:\/\/goswisstours\.com\/wp-content\/uploads\/\d{4}\/\d{2}\/([a-z-]+)-[0-9a-f]{13}\.webp/g)].map((m) => [m[1], m[0]]));
const team = [];
for (const m of text(html('meet-our-team')).matchAll(/(?<=Whatsapp\s)([A-Z][A-Za-z’' ]+?)\s+((?:Hi, I|Hey, I|I)[’'a-z ,]{0,4}.{20,600}?\.)\s+See More/g)) {
  const name = m[1].trim();
  team.push({ name, role: /Travel Consultant/i.test(m[2]) ? 'Travel Consultant' : 'Travel Specialist', bio: m[2].trim(), photo: photos[name.toLowerCase().replace(/\s+/g, '-')] ?? null });
}

// testimonials: every distinct reviewer on /testimonials/ and the home page ("Name" near "N days ago", quote next to it)
const reviews = [];
for (const slug of ['testimonials', 'home']) {
  const ls = lined(html(slug));
  for (let i = 0; i < ls.length; i++) {
    if (!/^\d+ (?:days?|weeks?|months?) ago$/i.test(ls[i].replace(/^## /, ''))) continue;
    const prev = ls.slice(Math.max(0, i - 5), i);
    const nm = [...prev].reverse().find((l) => /^(## )?[A-Z][a-z]+ [A-Z]\.?$/.test(l));
    if (!nm) continue;
    const name = nm.replace(/^## /, '').trim().replace(/([A-Z])$/, '$1.');
    const after = ls[i + 1] ?? '';
    const before = [...prev].reverse().find((l) => l.length > 80 && !l.startsWith('[IMG'));
    const quote = after.length > 80 && !after.startsWith('[IMG') ? after : before;
    const photo = [...prev].reverse().find((l) => l.startsWith('[IMG') && /uploads/.test(l) && !/star|quotes|Google/i.test(l))?.replace(/^\[IMG |\]$/g, '') ?? null;
    if (quote && !reviews.some((r) => r.name === name)) reviews.push({ name, quote: quote.trim(), photo: photo ? full(photo.replace(/\/elementor\/thumbs\/(.+?)-r[a-z0-9]{30,}\.webp/, '/2025/09/$1.webp')) : null, source: 'Google review' });
  }
}

// posts
const cats = Object.fromEntries((await get(`${base}categories?per_page=100`)).map((c) => [c.id, ent(c.name)]));
const rawPosts = await get(`${base}posts?per_page=100`);
const mids = [...new Set(rawPosts.map((p) => p.featured_media).filter(Boolean))];
const media = {};
if (mids.length) for (const m of await get(`${base}media?per_page=100&include=${mids.join(',')}&_fields=id,source_url,alt_text`)) media[m.id] = { url: full(m.source_url), alt: m.alt_text || '' };
const posts = rawPosts.map((p) => {
  const body = clean(p.content.rendered);
  return { source_id: p.id, slug: p.slug, url: p.link, title: text(p.title.rendered), date: p.date, category: cats[p.categories?.[0]] ?? null,
    excerpt: text(p.excerpt?.rendered ?? '') || text(body).slice(0, 300), body, image: media[p.featured_media] ?? null };
});

// content pages (clean HTML), keyed by source slug
const wanted = ['about-us', 'why-us', 'terms-and-conditions', 'privacy-policy', 'contact-us'];
const contentPages = Object.fromEntries(wanted.map((s) => [s, { url: page(s)?.link, title: text(page(s)?.title.rendered ?? s), body: clean(html(s)) }]));

writeFileSync(out, JSON.stringify({ source: 'https://goswisstours.com/', fetched: new Date().toISOString().slice(0, 10), faqs, team, testimonials: reviews, posts, pages: contentPages }, null, 1));
console.log({ faqs: faqs.length, team: team.map((t) => `${t.name}${t.photo ? '' : ' (no photo)'}`), reviews: reviews.map((r) => r.name), posts: posts.length, pages: Object.keys(contentPages) });
