import Alpine from 'alpinejs';
import 'trix';
import 'trix/dist/trix.css';

window.Alpine = Alpine;

// Trix: no file attachments (images go through the Media screen).
document.addEventListener('trix-file-accept', (e) => e.preventDefault());

// Repeatable rows (highlights, itinerary, FAQs...)
Alpine.data('repeater', (items = []) => ({
    items,
    add(blank = {}) { this.items.push({ ...blank }); },
    remove(i) { this.items.splice(i, 1); },
    up(i) { if (i > 0) this.items.splice(i - 1, 0, this.items.splice(i, 1)[0]); },
    down(i) { if (i < this.items.length - 1) this.items.splice(i + 1, 0, this.items.splice(i, 1)[0]); },
}));

// Enquiries > Export to CSV: fetch the file (spinner + "Preparing file…" meanwhile), then save it under the server's file name.
// Anything that is not a CSV (no matching enquiries, expired session) shows its message or falls back to a normal link.
Alpine.store('csvError', '');
Alpine.data('csvExport', () => ({
    busy: false,
    async download() {
        if (this.busy) return;
        this.busy = true;
        Alpine.store('csvError', '');
        // the export card has its own From/To boxes: they replace the list dates in the link
        const u = new URL(this.$el.href);
        const box = this.$el.closest("[data-export]");
        for (const [name, sel] of [["from", "[data-export-from]"], ["to", "[data-export-to]"]]) {
            const v = box?.querySelector(sel)?.value;
            if (v) u.searchParams.set(name, v); else u.searchParams.delete(name);
        }
        const url = u.toString();
        try {
            const res = await fetch(url, { headers: { Accept: 'application/json, text/csv', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const type = res.headers.get('content-type') || '';
            if (res.status === 401 || res.status === 419) { window.location.reload(); return; }   // signed out
            if (!res.ok || !type.includes('text/csv')) {
                if (type.includes('json')) Alpine.store('csvError', (await res.json()).message || 'The export failed.');
                else window.location.href = url;   // e.g. signed out: let the browser follow the normal flow
                return;
            }
            const name = (/filename="?([^";]+)"?/.exec(res.headers.get('content-disposition') || '') || [])[1] || 'enquiries.csv';
            const blob = await res.blob();
            const a = Object.assign(document.createElement('a'), { href: URL.createObjectURL(blob), download: name });
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(() => URL.revokeObjectURL(a.href), 10000);
        } catch (e) {
            Alpine.store('csvError', 'The export could not be downloaded. Check your connection and try again.');
        } finally {
            this.busy = false;
        }
    },
}));

Alpine.start();
