<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin login') | {{ $site['brand_name'] }}</title>
    @vite(['resources/css/app.css'])
</head>
@php $photo = \App\Models\Media::byStem('gst-hero'); @endphp
{{-- Split screen: the site's alpine photo under the navy layer with the white logo (left, from lg; a full-screen backdrop on phones),
     the sign-in card on the right (sand background, Gilda heading, red button). Used by the login and two-factor screens. --}}
<body class="min-h-screen bg-brand-navy text-brand-navy lg:grid lg:grid-cols-[1.1fr_1fr]">
    <aside class="relative isolate hidden overflow-hidden text-white lg:flex lg:flex-col lg:justify-between lg:p-14">
        @if($photo)<x-picture :path="$photo->path" priority sizes="55vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
        <span class="absolute inset-0 -z-10 bg-[linear-gradient(160deg,rgb(34_43_82/.88)_0%,rgb(24_52_72/.72)_55%,rgb(34_43_82/.9)_100%)]" aria-hidden="true"></span>
        <img src="{{ asset('images/site/logo-white.png') }}" alt="{{ $site['brand_name'] }}" width="210" height="80" class="h-20 w-auto self-start">
        <div class="max-w-md">
            <p class="font-[family-name:var(--font-ui)] text-sm uppercase tracking-[.25em] text-brand-sky">Website admin</p>
            <h2 class="mt-4 text-[2.75rem] font-semibold leading-[1.15] tracking-[.04em] text-white">Plan less. Welcome more travelers.</h2>
            <p class="mt-5 text-lg leading-relaxed text-white/80">Packages, enquiries and everything on the site, in one place.</p>
        </div>
        <p class="text-sm text-white/60">&copy; {{ date('Y') }} {{ $site['brand_name'] }}</p>
    </aside>

    <div class="relative isolate grid min-h-screen place-items-center p-4 sm:p-8 lg:bg-brand-sand">
        {{-- phones and tablets: the photo behind the card --}}
        <div class="absolute inset-0 -z-10 lg:hidden" aria-hidden="true">
            @if($photo)<x-picture :path="$photo->path" priority sizes="100vw" class="h-full w-full object-cover"/>@endif
            <span class="absolute inset-0 bg-brand-navy/80"></span>
        </div>
        <main class="w-full max-w-[26rem]">
            <img src="{{ asset('images/site/logo-white.png') }}" alt="{{ $site['brand_name'] }}" width="168" height="64" class="mx-auto mb-6 h-16 w-auto lg:hidden">
            <div class="rounded-2xl bg-white p-7 shadow-[0_24px_60px_-24px_rgb(34_43_82/.45)] sm:p-9 lg:border lg:border-brand-line">
                @yield('card')
            </div>
            <p class="mt-6 text-center text-sm text-white/70 lg:text-ink-soft"><a href="{{ url('/') }}" class="underline underline-offset-2 hover:text-brand-red">&larr; Back to the website</a></p>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
