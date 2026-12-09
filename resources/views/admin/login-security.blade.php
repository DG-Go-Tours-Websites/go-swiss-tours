@extends('admin.layout')
@section('title', 'Login security')
@section('heading', 'Login security')

@section('content')
<div class="max-w-3xl space-y-6">
    @if(session('security_error'))<p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">{{ session('security_error') }}</p>@endif

    @unless($mailOk)
        <p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">Lock-out alert emails cannot be sent yet: the server has no email login. <a class="underline" href="{{ route('admin.mail.edit') }}">Set it up in Email delivery</a> and send a test.</p>
    @endunless

    <form method="POST" action="{{ route('admin.login-security.update') }}" class="space-y-6" autocomplete="off">
        @csrf @method('PUT')

        <section class="grid gap-4 rounded-xl bg-white p-5 shadow sm:grid-cols-2">
            <h2 class="text-xl sm:col-span-2">Brute-force protection</h2>
            <p class="text-sm text-ink-soft sm:col-span-2">After too many wrong passwords or codes from one IP address the address is locked out. Each repeat doubles the lock (up to 24 hours), and the IP address is emailed to you.</p>
            <x-admin.field name="login_max_attempts" label="Failed attempts before a lock-out" type="number" :value="old('login_max_attempts', $maxAttempts)" help="Counted over 15 minutes. 2 to 20."/>
            <x-admin.field name="login_lockout_minutes" label="First lock-out (minutes)" type="number" :value="old('login_lockout_minutes', $minutes)" help="1 to 1440."/>
            <div class="sm:col-span-2"><x-admin.field name="security_alert_email" label="Send lock-out alerts to" :value="old('security_alert_email', $alertEmail)" placeholder="{{ $fallbackEmail ?: 'name@example.com' }}" help="One or more addresses, separated by commas. Empty = the enquiry notification address{{ $fallbackEmail ? ' ('.$fallbackEmail.')' : ' (none set: nobody is emailed)' }}."/></div>
        </section>

        <section class="grid gap-4 rounded-xl bg-white p-5 shadow sm:grid-cols-2">
            <h2 class="text-xl sm:col-span-2">Custom login address</h2>
            <div class="sm:col-span-2">
                <label class="field-label" for="admin_login_slug">Sign-in address</label>
                <div class="flex items-center gap-1"><span class="text-sm text-ink-soft">{{ url('admin') }}/</span><input id="admin_login_slug" name="admin_login_slug" value="{{ old('admin_login_slug', $slug) }}" required class="field-input max-w-[14rem]" pattern="[a-z0-9][a-z0-9\-]{2,39}"></div>
                @error('admin_login_slug')<p class="field-error mt-1" role="alert">{{ $message }}</p>@enderror
                <p class="mt-1 text-sm text-ink-soft">Right now: <a class="font-bold underline" href="{{ $loginUrl }}">{{ $loginUrl }}</a>. Use <code>login</code> for the standard address. With any other address, every other /admin address shows "not found" to signed-out visitors, so bots cannot even find the form. <b>Bookmark the new address.</b> If you forget it: <code>php artisan security:reset</code> on the server.</p>
            </div>
        </section>

        <section class="grid gap-4 rounded-xl bg-white p-5 shadow sm:grid-cols-2">
            <h2 class="text-xl sm:col-span-2">Shared threat network (AbuseIPDB)</h2>
            <p class="text-sm text-ink-soft sm:col-span-2">Checks the IP address of every sign-in against AbuseIPDB's community list and refuses addresses that other sites reported as attackers. IPs that get locked out here are reported back. Only the IP address is sent (no names, emails or site content). If the service cannot be reached, the local protection above still applies. Get a free API key at abuseipdb.com (Account > API).</p>
            <label class="flex items-center gap-2 text-sm font-bold sm:col-span-2"><input type="checkbox" name="threat_network_enabled" value="1" @checked(old('threat_network_enabled', $threatOn)) class="size-4 accent-brand-red"> Use the threat network</label>
            <div>
                <x-admin.field name="abuseipdb_key" label="AbuseIPDB API key" type="password" :placeholder="$keyHint ?: 'paste the key'" :help="$keyHint ? 'A key is saved ('.$keyHint.'). Leave blank to keep it.' : 'Stored encrypted and never shown again.'"/>
                @if($keyHint)<label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_key" value="1" class="size-4 accent-brand-red"> Remove the saved key</label>@endif
            </div>
            <x-admin.field name="threat_min_score" label="Refuse at abuse score" type="number" :value="old('threat_min_score', $threatScore)" help="1-100. AbuseIPDB suggests 50 or more; 100 is a certain attacker."/>
            <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" name="threat_report" value="1" @checked(old('threat_report', $threatReport)) class="size-4 accent-brand-red"> Report IP addresses I lock out back to the network</label>
        </section>

        <div><button class="btn btn-primary">Save</button></div>
    </form>

    <form method="POST" action="{{ route('admin.login-security.test-alert') }}" class="rounded-xl bg-white p-5 shadow">@csrf
        <h2 class="text-xl">Lock-out alert email</h2>
        <p class="mt-1 text-sm text-ink-soft">Save the address above first, then send yourself a sample alert to check it arrives. How the email is sent is set in <a class="underline" href="{{ route('admin.mail.edit') }}">Email delivery</a>.</p>
        <button class="btn btn-outline btn-sm mt-3">Send a test alert</button>
    </form>

    @if($keyHint)
        <form method="POST" action="{{ route('admin.login-security.test-key') }}" class="rounded-xl bg-white p-5 shadow">@csrf
            <button class="btn btn-outline btn-sm">Test the API key</button>
        </form>
    @endif

    <section class="rounded-xl bg-white p-5 shadow">
        <h2 class="text-xl">Locked-out IP addresses</h2>
        @if($blocked->isEmpty())
            <p class="mt-2 text-sm text-ink-soft">None right now.</p>
        @else
            <table class="mt-3 w-full text-left text-sm">
                <thead class="bg-brand-cream"><tr><th class="p-2">IP address</th><th class="p-2">Locked until</th><th class="p-2">Times</th><th class="p-2"></th></tr></thead>
                <tbody class="divide-y divide-brand-line">
                @foreach($blocked as $b)
                    <tr><td class="p-2 font-mono">{{ $b->ip }}</td><td class="p-2">{{ $b->blocked_until->format('j M, H:i') }}</td><td class="p-2">{{ $b->hits }}</td>
                        <td class="p-2 text-right"><form method="POST" action="{{ route('admin.login-security.unblock', $b) }}">@csrf @method('DELETE')<button class="font-bold text-brand-red-dark underline">Unblock</button></form></td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
        <p class="mt-3 text-sm text-ink-soft">Every lock-out and sign-in is also in <a class="underline" href="{{ route('admin.history.index') }}">History</a>.</p>
    </section>
</div>
@endsection
