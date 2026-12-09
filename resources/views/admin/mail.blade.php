@extends('admin.layout')
@section('title', 'Email delivery')
@section('heading', 'Email delivery')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="rounded-xl bg-white p-5 shadow">
        @if($saved)
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-sky px-3 py-1 text-sm font-bold text-brand-navy"><span class="size-2 rounded-full bg-brand-blue"></span> {{ $mode === 'server' ? 'Sending through the hosting mail' : 'Sending through '.$host }}</span>
        @elseif($deliverable)
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-sky px-3 py-1 text-sm font-bold text-brand-navy"><span class="size-2 rounded-full bg-brand-blue"></span> Using the server's mail setting ({{ $mailer }})</span>
        @else
            <p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">Emails are NOT being sent. The server's mail setting is "{{ $mailer }}", which only writes messages to a log file. Enquiry notifications and login lock-out alerts will not arrive until you add an SMTP login below.</p>
        @endif
        <p class="mt-3 text-sm text-ink-soft">Used for every email the site sends: enquiry notifications and login lock-out alerts.</p>
    </div>

    @if(session('mail_error'))<p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="alert">{{ session('mail_error') }}</p>@endif

    <form method="POST" action="{{ route('admin.mail.update') }}" class="grid gap-4 rounded-xl bg-white p-5 shadow sm:grid-cols-2" autocomplete="off">
        @csrf @method('PUT')
        <h2 class="text-xl sm:col-span-2">How should the site send email?</h2>
        <fieldset class="space-y-3 sm:col-span-2">
            <label class="flex items-start gap-3 rounded-lg border border-brand-line p-3"><input type="radio" name="mail_mode" value="server" class="mt-1 size-4 accent-brand-red" @checked(old('mail_mode', $mode) === 'server')><span><b>Hosting mail (simplest)</b><br><span class="text-sm text-ink-soft">Uses the web host's built-in mail. No login or password needed. Messages can land in spam, so send a test and check.</span></span></label>
            <label class="flex items-start gap-3 rounded-lg border border-brand-line p-3"><input type="radio" name="mail_mode" value="smtp" class="mt-1 size-4 accent-brand-red" @checked(old('mail_mode', $mode) === 'smtp')><span><b>My own mailbox (SMTP login)</b><br><span class="text-sm text-ink-soft">Most reliable delivery. Fill in the mailbox details below.</span></span></label>
            <label class="flex items-start gap-3 rounded-lg border border-brand-line p-3"><input type="radio" name="mail_mode" value="env" class="mt-1 size-4 accent-brand-red" @checked(old('mail_mode', $mode) === 'env')><span><b>The server's own settings</b><br><span class="text-sm text-ink-soft">Whatever the server file says (a developer's choice). Right now: {{ $mailer }}.</span></span></label>
        </fieldset>
        <h2 class="mt-2 text-xl sm:col-span-2">SMTP login (only for "My own mailbox")</h2>
        <x-admin.field name="mail_host" label="Server" :value="old('mail_host', $host)" placeholder="smtp.hostinger.com" help="From your email provider. Hostinger: smtp.hostinger.com."/>
        <x-admin.field name="mail_port" label="Port" type="number" :value="old('mail_port', $port)" help="465 with SSL, 587 with TLS."/>
        <div>
            <label class="field-label" for="mail_encryption">Encryption</label>
            <select id="mail_encryption" name="mail_encryption" class="field-input">
                @foreach(['ssl' => 'SSL (port 465)', 'tls' => 'TLS / STARTTLS (port 587)', 'none' => 'None'] as $v => $l)<option value="{{ $v }}" @selected(old('mail_encryption', $enc) === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <x-admin.field name="mail_username" label="Username" :value="old('mail_username', $username)" placeholder="noreply@yourdomain.com" help="Usually the full mailbox address."/>
        <div>
            <x-admin.field name="mail_password" label="Password" type="password" :placeholder="$passwordHint ?: 'mailbox password'" :help="$passwordHint ? 'A password is saved. Leave blank to keep it.' : 'Stored encrypted and never shown again.'"/>
            @if($passwordHint)<label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_password" value="1" class="size-4 accent-brand-red"> Remove the saved password</label>@endif
        </div>
        <x-admin.field name="mail_from_address" label="Send from (address)" :value="old('mail_from_address', $fromAddress)" placeholder="noreply@yourdomain.com" help="The sender shown on the emails. With SMTP it must be an address your provider lets this login send as. Empty = the server's default."/>
        <x-admin.field name="mail_from_name" label="Send from (name)" :value="old('mail_from_name', $fromName)" placeholder="{{ $site['brand_name'] }}"/>
        <div class="sm:col-span-2"><button class="btn btn-primary">Save</button> <span class="ml-2 text-sm text-ink-soft">Leave the server empty to use the server's own mail settings.</span></div>
    </form>

    <form method="POST" action="{{ route('admin.mail.test') }}" class="rounded-xl bg-white p-5 shadow">
        @csrf
        <h2 class="text-xl">Send a test email</h2>
        <div class="mt-3 flex flex-wrap items-end gap-3">
            <div class="min-w-[16rem] flex-1"><label class="field-label" for="to">To</label><input id="to" type="email" name="to" required class="field-input" value="{{ old('to', auth('admin')->user()->email) }}"></div>
            <button class="btn btn-outline btn-sm">Send test</button>
        </div>
        @error('to')<p class="field-error mt-2" role="alert">{{ $message }}</p>@enderror
    </form>
</div>
@endsection
