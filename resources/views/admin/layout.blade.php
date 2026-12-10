<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') | {{ $site['brand_name'] }} admin</title>
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="admin-area bg-brand-paper min-h-screen text-brand-navy" x-data="{ nav: false }">
@php
    $links = [
        ['admin.dashboard', 'Dashboard', 'dashboard'], ['admin.enquiries.index', 'Enquiries', 'inbox'], ['admin.packages.index', 'Packages', 'cube'],
        ['admin.tour-types.index', 'Tour types', 'tag'], ['admin.destinations.index', 'Destinations', 'pin'], ['admin.travel-styles.index', 'Travel styles', 'star'], ['admin.quiz.index', 'Hero quiz', 'adjust'],
        ['admin.pages.index', 'Pages', 'document'], ['admin.testimonials.index', 'Testimonials', 'star'], ['admin.faqs.index', 'FAQs', 'question'], ['admin.team.index', 'Team', 'users'],
        ['admin.posts.index', 'Travel guides', 'book'], ['admin.media.index', 'Media', 'photo'], ['admin.settings.edit', 'Site settings', 'cog'], ['admin.snippets.index', 'Header & Footer', 'document'], ['admin.maintenance.edit', 'Maintenance mode', 'clock'],['admin.ghl.edit', 'GoHighLevel', 'bolt'], ['admin.sheets.edit', 'Google Sheets', 'table'], ['admin.recaptcha.edit', 'reCAPTCHA', 'shield'], ['admin.login-security.edit', 'Login security', 'lock'], ['admin.users.index', 'Admin users', 'users'], ['admin.account.security', 'My security', 'lock'], ['admin.history.index', 'History', 'clock'], ['admin.trash.index', 'Trash', 'inbox'],
    ];
    $adminUser = auth('admin')->user();
    $links = array_values(array_filter($links, fn ($l) => $adminUser->canAccessRoute($l[0]) && ! ($adminUser->isEditor() && $l[0] === 'admin.dashboard')));
@endphp
<div class="lg:flex min-h-screen">
    <aside class="lg:w-60 bg-brand-navy text-white lg:min-h-screen shrink-0">
        <div class="flex items-center justify-between px-4 py-3">
            <a href="{{ route('admin.dashboard') }}" class="block" aria-label="{{ $site['brand_name'] }} admin"><img src="{{ asset('images/site/logo-white.png') }}?v={{ @filemtime(public_path('images/site/logo-white.png')) }}" alt="{{ $site['brand_name'] }}" width="168" height="64" class="h-16 w-auto"></a>
            <button type="button" class="lg:hidden p-2" @click="nav = !nav" :aria-expanded="nav"><span class="sr-only">Menu</span><x-icon name="menu" class="w-6 h-6"/></button>
        </div>
        <nav class="px-2 pb-4 lg:block" :class="nav ? 'block' : 'hidden'" aria-label="Admin">
            @foreach($links as [$route, $label, $icon])
                @php $active = request()->routeIs(str_replace(['.index', '.edit'], '.*', $route)); @endphp
                <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg font-bold text-sm {{ $active ? 'bg-brand-red text-white' : 'hover:bg-white/10' }}" @if($active) aria-current="page" @endif><x-icon :name="$icon" class="w-5 h-5 shrink-0 {{ $active ? '' : 'text-brand-sky' }}"/>{{ $label }}</a>
            @endforeach
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex items-center gap-3 px-3 py-2 mt-3 text-sm text-white/80 underline"><x-icon name="globe" class="w-5 h-5 shrink-0"/>View website</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="px-3 mt-2">@csrf
                <button class="text-sm underline text-white/80">Log out ({{ auth('admin')->user()->name }}, {{ \App\Models\AdminUser::ROLES[auth('admin')->user()->role] ?? 'Administrator' }})</button>
            </form>
        </nav>
    </aside>

    <main class="flex-1 min-w-0 p-4 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl sm:text-3xl">@yield('heading')</h1>
            <div class="flex gap-2 flex-wrap">@yield('actions')</div>
        </div>

        @if(\App\Http\Middleware\MaintenanceMode::enabled() && ! $adminUser->isEditor())<a href="{{ route('admin.maintenance.edit') }}" class="mb-4 block rounded-lg border border-brand-red bg-brand-red/10 p-3 font-bold text-brand-red-dark" role="status">Maintenance mode is ON: visitors see the maintenance page. Click here to turn it off.</a>@endif
        @if(session('status'))<div class="mb-4 rounded-lg bg-brand-sky border border-brand-blue text-brand-navy font-bold p-3" role="status">{{ session('status') }}</div>@endif
        @if(session('warnings'))
            <div class="mb-4 rounded-lg border border-brand-gold bg-brand-gold/15 p-3" role="alert">
                <ul class="list-disc pl-5 text-sm font-bold">@foreach(session('warnings') as $warning)<li>{{ $warning }}</li>@endforeach</ul>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-lg bg-brand-red/10 border border-brand-red text-brand-red-dark p-3" role="alert">
                <p class="font-bold">Please fix the following:</p>
                <ul class="list-disc pl-5 text-sm">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
