@extends('admin.layout')
@section('title', 'My security')
@section('heading', 'My security')

@section('content')
<div class="max-w-3xl space-y-6">
    @if($recoveryCodes)
        <div class="rounded-xl border-2 border-brand-gold bg-brand-sky-light p-5 shadow" role="alert">
            <h2 class="text-xl">Save your recovery codes</h2>
            <p class="mt-1 text-sm text-ink-soft">Each code works once if you lose your phone. They are shown only now: copy them somewhere safe (a password manager).</p>
            <ul class="mt-3 grid grid-cols-2 gap-2 font-mono text-base font-bold sm:grid-cols-4">@foreach($recoveryCodes as $c)<li class="rounded bg-white px-2 py-1 text-center">{{ $c }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- two-factor --}}
    <section id="two-factor" class="rounded-xl bg-white p-5 shadow">
        <h2 class="text-xl">Two-factor authentication</h2>
        @if($user->hasTwoFactor())
            <p class="mt-2"><span class="inline-flex items-center gap-2 rounded-full bg-brand-sky px-3 py-1 text-sm font-bold text-brand-navy"><span class="size-2 rounded-full bg-brand-blue"></span> On since {{ $user->two_factor_confirmed_at->format('j M Y') }}</span></p>
            <p class="mt-2 text-sm text-ink-soft">Signing in asks for a 6-digit code from your authenticator app after the password. {{ count($user->two_factor_recovery_codes ?? []) }} recovery codes left.</p>
            <div class="mt-4 flex flex-wrap gap-6">
                <form method="POST" action="{{ route('admin.account.2fa.recovery') }}" class="space-y-2">@csrf
                    <label class="field-label" for="rc-pw">Password</label>
                    <input id="rc-pw" type="password" name="current_password" required autocomplete="current-password" class="field-input">
                    <button class="btn btn-outline btn-sm">Make new recovery codes</button>
                </form>
                <form method="POST" action="{{ route('admin.account.2fa.disable') }}" class="space-y-2" onsubmit="return confirm('Turn off two-factor authentication?')">@csrf @method('DELETE')
                    <label class="field-label" for="off-pw">Password</label>
                    <input id="off-pw" type="password" name="current_password" required autocomplete="current-password" class="field-input">
                    <button class="btn btn-outline btn-sm">Turn off</button>
                </form>
            </div>
            @error('current_password')<p class="field-error mt-2" role="alert">{{ $message }}</p>@enderror
        @elseif($secret)
            <p class="mt-2 text-sm text-ink-soft">1. Scan this code with an authenticator app (Google Authenticator, Microsoft Authenticator, Authy, 1Password...). 2. Type the 6-digit code it shows.</p>
            <div class="mt-4 flex flex-wrap items-start gap-6">
                <div class="size-44 rounded-lg border border-brand-line p-2 [&_svg]:size-full" role="img" aria-label="QR code for the authenticator app">{!! $qr !!}</div>
                <div class="min-w-0 flex-1 space-y-3">
                    <p class="text-sm">Cannot scan? Enter this key by hand:<br><code class="break-all text-base font-bold tracking-wider">{{ implode(' ', str_split($secret, 4)) }}</code></p>
                    <form method="POST" action="{{ route('admin.account.2fa.confirm') }}" class="space-y-2">@csrf
                        <label class="field-label" for="code">6-digit code</label>
                        <input id="code" name="code" required inputmode="numeric" autocomplete="one-time-code" maxlength="12" class="field-input max-w-[12rem] tracking-[.3em]">
                        @error('code')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        <button class="btn btn-primary btn-sm">Turn on</button>
                    </form>
                </div>
            </div>
        @else
            <p class="mt-2 text-sm text-ink-soft">Adds a second step at sign-in: a 6-digit code from an app on your phone. Strongly recommended for Administrators.</p>
            <form method="POST" action="{{ route('admin.account.2fa.start') }}" class="mt-4">@csrf<button class="btn btn-primary btn-sm">Set up two-factor</button></form>
        @endif
    </section>

    {{-- passkeys --}}
    <section class="rounded-xl bg-white p-5 shadow" id="passkeys">
        <h2 class="text-xl">Passkeys</h2>
        <p class="mt-1 text-sm text-ink-soft">Sign in with your fingerprint, face or device PIN instead of a password. A passkey counts as two factors, so no code is asked.</p>
        <ul class="mt-4 divide-y divide-brand-line">
            @forelse($passkeys as $p)
                <li class="flex items-center justify-between gap-3 py-2 text-sm">
                    <span><b>{{ $p->name }}</b> <span class="text-ink-soft">added {{ $p->created_at->format('j M Y') }}{{ $p->last_used_at ? ', last used '.$p->last_used_at->diffForHumans() : ', never used' }}</span></span>
                    <form method="POST" action="{{ route('admin.account.passkeys.destroy', $p) }}" onsubmit="return confirm('Remove this passkey?')">@csrf @method('DELETE')<button class="font-bold text-brand-red-dark underline">Remove</button></form>
                </li>
            @empty
                <li class="py-2 text-sm text-ink-soft">No passkeys yet.</li>
            @endforelse
        </ul>
        <div id="pk-add" class="mt-4 hidden flex-wrap items-end gap-3" data-options="{{ route('admin.account.passkeys.options') }}" data-store="{{ route('admin.account.passkeys.store') }}">
            <div><label class="field-label" for="pk-name">Name this passkey</label><input id="pk-name" class="field-input" maxlength="100" placeholder="e.g. Work laptop"></div>
            <button type="button" id="pk-btn" class="btn btn-primary btn-sm">Add a passkey</button>
            <p id="pk-msg" class="hidden w-full text-sm font-bold text-brand-red-dark" role="alert"></p>
        </div>
        <p id="pk-none" class="mt-3 text-sm text-ink-soft">This browser or address does not support passkeys (they need https, or localhost).</p>
    </section>

    {{-- password --}}
    <form method="POST" action="{{ route('admin.account.password') }}" class="grid gap-4 rounded-xl bg-white p-5 shadow sm:grid-cols-2" autocomplete="off">
        @csrf
        <h2 class="text-xl sm:col-span-2">Change password</h2>
        <div class="sm:col-span-2 max-w-sm"><x-admin.field name="current_password" label="Current password" type="password" required/></div>
        <x-admin.field name="password" label="New password" type="password" required :help="\App\Support\PasswordRules::HELP"/>
        <x-admin.field name="password_confirmation" label="Confirm new password" type="password" required/>
        <div class="sm:col-span-2"><button class="btn btn-primary btn-sm">Change password</button></div>
    </form>
</div>

<script>
(function () {
    var box = document.getElementById('pk-add');
    if (!box || !window.PublicKeyCredential || !navigator.credentials) return;
    box.classList.remove('hidden'); box.classList.add('flex'); document.getElementById('pk-none').classList.add('hidden');
    var csrf = document.querySelector('meta[name=csrf-token]')?.content || document.querySelector('input[name=_token]').value, msg = document.getElementById('pk-msg');
    var b64 = {
        dec: function (s) { s = s.replace(/-/g, '+').replace(/_/g, '/'); var p = atob(s + '==='.slice((s.length + 3) % 4)); return Uint8Array.from(p, function (c) { return c.charCodeAt(0); }).buffer; },
        enc: function (b) { var s = ''; new Uint8Array(b).forEach(function (c) { s += String.fromCharCode(c); }); return btoa(s).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, ''); }
    };
    document.getElementById('pk-btn').addEventListener('click', async function () {
        msg.classList.add('hidden');
        try {
            var o = await (await fetch(box.dataset.options, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })).json();
            o.challenge = b64.dec(o.challenge); o.user.id = b64.dec(o.user.id);
            (o.excludeCredentials || []).forEach(function (c) { c.id = b64.dec(c.id); });
            var cred = await navigator.credentials.create({ publicKey: o });
            var body = { id: cred.id, rawId: b64.enc(cred.rawId), type: cred.type, response: { attestationObject: b64.enc(cred.response.attestationObject), clientDataJSON: b64.enc(cred.response.clientDataJSON), transports: cred.response.getTransports ? cred.response.getTransports() : [] } };
            var r = await fetch(box.dataset.store + '?name=' + encodeURIComponent(document.getElementById('pk-name').value), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(body) });
            if (r.ok) { location.reload(); } else { msg.textContent = (await r.json()).message || 'Could not save the passkey.'; msg.classList.remove('hidden'); }
        } catch (e) { if (e && e.name !== 'NotAllowedError') { msg.textContent = 'Could not create a passkey here.'; msg.classList.remove('hidden'); } }
    });
})();
</script>
@endsection
