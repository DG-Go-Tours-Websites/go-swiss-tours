@extends('admin.auth')
@section('title', 'Two-factor code')
@section('card')
    <h1 class="text-[1.875rem] font-semibold leading-tight tracking-[.04em]">Two-factor code</h1>
    <p class="mt-2 text-ink-soft">Open your authenticator app and enter the 6-digit code for {{ $site['brand_name'] }}. Lost your phone? Use one of your recovery codes.</p>
    <form method="POST" action="{{ route('admin.2fa.verify') }}" class="mt-7 space-y-5">
        @csrf
        <div>
            <label for="code" class="field-label">Code</label>
            <input id="code" name="code" required autofocus autocomplete="one-time-code" inputmode="text" maxlength="40" class="field-input text-center text-xl tracking-[.3em]" placeholder="123456">
            @error('code')<p class="field-error mt-2" role="alert">{{ $message }}</p>@enderror
        </div>
        @error('email')<p class="rounded-lg border border-brand-red bg-brand-red/10 p-3 text-sm font-bold text-brand-red-dark" role="alert">{{ $message }}</p>@enderror
        <button class="btn btn-primary w-full" type="submit">Verify and sign in</button>
    </form>
    <p class="mt-5 text-center text-sm"><a href="{{ route('admin.login') }}" class="underline underline-offset-2 hover:text-brand-red">Start again</a></p>
@endsection
