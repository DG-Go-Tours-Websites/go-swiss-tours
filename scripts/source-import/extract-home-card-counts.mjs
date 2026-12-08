// Adds "booked_month" (People Booked This Month) and "home_reviews" (Customer Reviews) to packages.json from the package
// cards on the goswisstours.com home page and its four tour type pages (those figures are only shown on the cards).
// A package found on several pages keeps the first figures found (home page first).
import fs from "node:fs";
const file = "database/seeders/data/source/packages.json";
const pk = JSON.parse(fs.readFileSync(file, "utf8"));
const pages = ["", "self-drive/", "chauffeur-driven/", "coach-tours/", "rail-tours/"];
const norm = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, " ").trim();
const seen = new Set();
let n = 0;
for (const path of pages) {
  const html = await (await fetch("https://goswisstours.com/" + path)).text();
  const t = html.replace(/<script[\s\S]*?<\/script>/g, "").replace(/<style[\s\S]*?<\/style>/g, "").replace(/<[^>]+>/g, "\n")
    .replace(/&amp;|&#038;/g, "&").replace(/&#8217;|&#8211;|&#8212;/g, (m) => ({ "&#8217;": "'", "&#8211;": "-", "&#8212;": "-" })[m]).split("\n").map((s) => s.trim()).filter(Boolean);
  for (let i = 0; i < t.length; i++) {
    const m = t[i].match(/^(\d+) People Booked This Month$/i);
    if (!m) continue;
    const p = pk.find((x) => norm(x.title) === norm(t[i + 1]));
    if (!p) { console.log("no match:", t[i + 1]); continue; }
    if (seen.has(p.slug)) continue;
    seen.add(p.slug);
    const r = t.slice(i + 1, i + 8).find((s) => /Customer Reviews$/i.test(s));
    p.booked_month = +m[1]; p.home_reviews = r ? parseInt(r) : null; n++;
  }
}
fs.writeFileSync(file, JSON.stringify(pk, null, 2) + "\n");
console.log("matched", n, "of", pk.length);
