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

// Admin > Trash: confirm a permanent delete with a passkey instead of the password
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-reauth-passkey]');
    if (!button || !window.PublicKeyCredential) return;
    const form = button.closest('form[data-reauth]');
    const dec = (s) => Uint8Array.from(atob(s.replace(/-/g, '+').replace(/_/g, '/').padEnd(Math.ceil(s.length / 4) * 4, '=')), (c) => c.charCodeAt(0)).buffer;
    const enc = (b) => btoa(String.fromCharCode(...new Uint8Array(b))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    try {
        const response = await fetch(form.dataset.options, { method: 'POST', headers: { 'X-CSRF-TOKEN': form.elements._token.value, Accept: 'application/json' } });
        const options = await response.json();
        options.challenge = dec(options.challenge);
        (options.allowCredentials || []).forEach((c) => { c.id = dec(c.id); });
        const cred = await navigator.credentials.get({ publicKey: options });
        form.elements.passkey.value = JSON.stringify({ id: cred.id, rawId: enc(cred.rawId), type: cred.type, response: {
            authenticatorData: enc(cred.response.authenticatorData), clientDataJSON: enc(cred.response.clientDataJSON),
            signature: enc(cred.response.signature), userHandle: cred.response.userHandle ? enc(cred.response.userHandle) : null } });
        form.submit();
    } catch (e) {
        if (e.name !== 'NotAllowedError') alert('Could not use a passkey here. Enter your password instead.');
    }
});
