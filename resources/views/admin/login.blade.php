@extends('admin.auth')
@section('card')
    <h1 class="text-[1.875rem] font-semibold leading-tight tracking-[.04em]">Welcome back</h1>
    <p class="mt-2 text-ink-soft">Sign in to manage {{ $site['brand_name'] }}.</p>
    @if($blocked)
        <p class="mt-6 rounded-lg border border-brand-red bg-brand-red/10 p-3 text-sm font-bold text-brand-red-dark" role="alert">{{ $blocked }}</p>
    @else
    <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-7 space-y-5">
        @csrf
        <div>
            <label for="email" class="field-label">Email</label>
            <div class="relative">
                <x-icon name="mail" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-brand-blue"/>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username webauthn" class="field-input !pl-11">
            </div>
        </div>
        <div>
            <label for="password" class="field-label">Password</label>
            <div class="relative">
                <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-brand-blue"/>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="field-input !pl-11 !pr-16">
                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 rounded px-1.5 py-1 text-xs font-bold uppercase tracking-wider text-brand-blue hover:text-brand-red"
                        aria-controls="password" aria-pressed="false"
                        onclick="var i=document.getElementById('password');var s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Hide':'Show';this.setAttribute('aria-pressed',s)">Show</button>
            </div>
        </div>
        @error('email')<p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 text-sm font-bold text-brand-red-dark" role="alert">{{ $message }}</p>@enderror
        @if(session('status'))<p class="rounded-lg bg-brand-sky p-3 text-sm font-bold text-brand-navy">{{ session('status') }}</p>@endif
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand-red"> Keep me signed in</label>
        <button class="btn btn-primary w-full" type="submit">Sign in</button>
    </form>
    <div id="passkey-box" class="mt-5 hidden" data-options="{{ route('admin.passkey.options') }}" data-verify="{{ route('admin.passkey.verify') }}">
        <p class="mb-3 flex items-center gap-3 text-xs uppercase tracking-widest text-ink-soft before:h-px before:flex-1 before:bg-brand-line after:h-px after:flex-1 after:bg-brand-line">or</p>
        <button type="button" id="passkey-btn" class="btn btn-outline w-full">Sign in with a passkey</button>
        <p id="passkey-msg" class="mt-2 hidden text-center text-sm font-bold text-brand-red-dark" role="alert"></p>
    </div>
    @endif
@endsection
@push('scripts')
<script>
(function () {
    var box = document.getElementById('passkey-box');
    if (!box || !window.PublicKeyCredential || !navigator.credentials) return;
    box.classList.remove('hidden');
    var csrf = document.querySelector('input[name=_token]').value, msg = document.getElementById('passkey-msg');
    var b64 = {
        dec: function (s) { s = s.replace(/-/g, '+').replace(/_/g, '/'); var p = atob(s + '==='.slice((s.length + 3) % 4)); return Uint8Array.from(p, function (c) { return c.charCodeAt(0); }).buffer; },
        enc: function (b) { var s = ''; new Uint8Array(b).forEach(function (c) { s += String.fromCharCode(c); }); return btoa(s).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, ''); }
    };
    function fail(t) { msg.textContent = t; msg.classList.remove('hidden'); }
    document.getElementById('passkey-btn').addEventListener('click', async function () {
        msg.classList.add('hidden');
        try {
            var o = await (await fetch(box.dataset.options, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })).json();
            o.challenge = b64.dec(o.challenge);
            (o.allowCredentials || []).forEach(function (c) { c.id = b64.dec(c.id); });
            var cred = await navigator.credentials.get({ publicKey: o });
            var body = { id: cred.id, rawId: b64.enc(cred.rawId), type: cred.type, response: {
                authenticatorData: b64.enc(cred.response.authenticatorData), clientDataJSON: b64.enc(cred.response.clientDataJSON),
                signature: b64.enc(cred.response.signature), userHandle: cred.response.userHandle ? b64.enc(cred.response.userHandle) : null } };
            var r = await fetch(box.dataset.verify, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });
            var j = await r.json();
            if (r.ok && j.redirect) { location.href = j.redirect; } else { fail(j.message || 'That passkey was not accepted.'); }
        } catch (e) { if (e && e.name !== 'NotAllowedError') fail('Could not use a passkey here.'); }
    });
})();
</script>
@endpush
