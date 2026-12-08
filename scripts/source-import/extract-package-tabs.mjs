// Reads the package pages on goswisstours.com in headless Chrome and writes database/seeders/data/source/package-tabs.json:
// per package slug the hero tagline, the Tour Highlights accordion (day title, ticked points, two photos), the Overnights tab
// (accommodation lines + note), the Package Includes tab (groups with a bold heading), the MAP tab image (full size) and,
// on the rail pages, the subtitle + route (list of places) shown under the Itinerary heading.
// Run: node scripts/source-import/extract-package-tabs.mjs   (needs Chrome; about 10 s per package)
import { spawn } from "node:child_process";
import fs from "node:fs";
const pk = JSON.parse(fs.readFileSync("database/seeders/data/source/packages.json", "utf8"));
const port = 9811;
const chrome = spawn("C:/Program Files/Google/Chrome/Application/chrome.exe", ["--headless=new", "--disable-gpu", "--remote-debugging-port=" + port, "--user-data-dir=" + (process.env.TEMP || "/tmp") + "/gst-tabs-" + Date.now(), "about:blank"], { stdio: "ignore" });
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
let list; for (let i = 0; i < 50; i++) { try { list = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); if (list.length) break; } catch {} await sleep(300); }
const ws = new WebSocket(list.find((t) => t.type === "page").webSocketDebuggerUrl); await new Promise((r) => (ws.onopen = r));
let id = 0; const pend = {}; ws.onmessage = (m) => { const d = JSON.parse(m.data); if (d.id && pend[d.id]) pend[d.id](d.result); };
const send = (method, params = {}) => new Promise((r) => { const i = ++id; pend[i] = r; ws.send(JSON.stringify({ id: i, method, params })); });
await send("Emulation.setDeviceMetricsOverride", { width: 1440, height: 900, deviceScaleFactor: 1, mobile: false });

const probeFn = () => {
  const txt = (e) => (e ? e.textContent.replace(/\s+/g, ' ').trim() : '');
  const panels = [...document.querySelectorAll('[role=tabpanel]')];
  const byTitle = (re) => panels.find((p) => re.test(txt(p.querySelector('h1,h2,h3,h4,h5,h6'))));
  const h = [...document.querySelectorAll('.elementor-heading-title')].find((e) => e.closest('.e-parent') && e.closest('.e-parent').querySelector('.main-quiz'));
  const tagline = h ? txt(h.closest('.elementor-widget').nextElementSibling) : '';
  const hl = byTitle(/highlights/i);
  const highlights = hl ? [...hl.querySelectorAll('.dce-acf-repeater-item')].map((li) => ({
    title: txt(li.querySelector('.accordion-title')),
    items: [...li.querySelectorAll('.acc_content li')].map(txt).filter(Boolean),
    // the two day photos are inline background images (style="background-image: url(...)")
    images: [...li.querySelectorAll('[style*="background-image"]')].map((e) => (e.getAttribute('style').match(/url\(["']?(.*?)["']?\)/) || [])[1]).filter(Boolean).filter((v, i, a) => a.indexOf(v) === i),
  })) : [];
  const ov = byTitle(/accommodation|overnight/i);
  const ovBox = ov && ov.querySelector('.elementor-widget-text-editor');
  const accommodations = ovBox ? [...ovBox.querySelectorAll('li')].map(txt).filter(Boolean) : [];
  const note = ovBox ? [...ovBox.querySelectorAll('p')].map(txt).filter((s) => s && s !== String.fromCharCode(160)).join(' ') : '';
  const inc = byTitle(/includes/i);
  const groups = []; let cur = null;
  if (inc) for (const el of inc.querySelectorAll('.elementor-widget-text-editor p, .elementor-widget-text-editor ul')) {
    if (el.tagName === 'P') { const t = txt(el); if (t) { cur = { heading: t.replace(/:$/, ''), items: [] }; groups.push(cur); } }
    else { if (!cur) { cur = { heading: '', items: [] }; groups.push(cur); } cur.items.push(...[...el.querySelectorAll('li')].map(txt).filter(Boolean)); }
  }
  const mp = byTitle(/^$/) || panels.find((p) => /map/i.test(txt(document.querySelector('[aria-controls="' + p.id + '"]'))));
  const img = mp && mp.querySelector('img');
  let map = null;
  if (img) { const set = (img.getAttribute('srcset') || '').split(',').map((s) => s.trim().split(/\s+/)).filter((x) => x[0]); set.sort((a, b) => parseInt(b[1]) - parseInt(a[1])); map = (set[0] && set[0][0]) || img.src; }
  // Rail pages: a short subtitle and the route (place names between pin icons and arrows) under the Itinerary heading.
  const rw = document.querySelector('.route-wrapper');
  let routeTitle = '';
  const route = [];
  if (rw) {
    const prev = rw.closest('.elementor-widget').previousElementSibling;
    routeTitle = prev ? txt(prev) : '';
    const walk = document.createTreeWalker(rw, NodeFilter.SHOW_TEXT);
    for (let n; (n = walk.nextNode());) { const t = n.textContent.replace(/\s+/g, ' ').trim(); if (t) route.push(t); }
  }
  return JSON.stringify({ tagline, highlights, accommodations, accommodation_note: note, includes: groups, map, route_title: routeTitle, route });
};
const probe = `(${probeFn})()`;

const out = {};
for (const p of pk) {
  await send("Page.navigate", { url: p.url });
  await sleep(7000);
  const r = await send("Runtime.evaluate", { returnByValue: true, expression: probe });
  try { out[p.slug] = JSON.parse(r.result.value); } catch { console.log("failed", p.slug, JSON.stringify(r).slice(0, 300)); continue; }
  const o = out[p.slug];
  console.log(p.slug, "| tagline:", o.tagline.slice(0, 40), "| days:", o.highlights.length, "| acc:", o.accommodations.length, "| inc groups:", o.includes.length, "| map:", o.map ? "yes" : "NO", "| route:", o.route.length);
}
fs.writeFileSync("database/seeders/data/source/package-tabs.json", JSON.stringify(out, null, 2) + "\n");
chrome.kill(); process.exit(0);
