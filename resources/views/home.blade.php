@extends('layouts.app')

{{-- Home page copied from goswisstours.com (layout, design and text), sections in the source order: hero + survey + title ticker, promises band,
     about, special offer, three ways to travel, why choose us, package rows per tour type, gallery, reviews, travel made easy, partners,
     articles, custom quote band. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $media('gst-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $byType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    $typesBySlug = $tourTypes->keyBy('slug');
    $cardIcons = ['self-drive' => 'car', 'coach-tours' => 'bus', 'chauffeur-driven' => 'chauffeur', 'rail-tours' => 'train'];
    $cardText = [
        'self-drive' => 'Indulge in Switzerland—refined freedom on a premium self-drive journey.',
        'chauffeur-driven' => 'Enjoy Switzerland with a private driver—relax and explore.',
        'coach-tours' => 'Experience Switzerland in refined comfort by coach.',
        'rail-tours' => 'Ride Switzerland’s iconic scenic railways.',
    ];
    $cardImg = ['self-drive' => 'gst-type-self-drive', 'chauffeur-driven' => 'gst-type-chauffeur', 'coach-tours' => 'gst-type-coach', 'rail-tours' => 'gst-type-rail'];
    $rows = [
        ['self-drive', 'Enjoy Freedom & Flexibility', 'Self-Drive Tours Packages'],
        ['chauffeur-driven', 'Enjoy Comfort & Luxury', 'Chauffeur Driven Packages'],
        ['coach-tours', 'Relax & Explore with Others', 'Coach Tours Packages'],
        ['rail-tours', 'Ride the Scenic Railways', 'Rail Tours Packages'],
    ];
    $places = [['place-st-moritz', 'St. Moritz'], ['place-lucerne', 'Lucerne'], ['place-zermatt', 'Matterhorn, Zermatt'], ['place-jungfrau', 'Jungfraubahn, Jungfrau'], ['place-wengen', 'Wengen'], ['place-montreux', 'Lake Geneva, Montreux'], ['place-bern', 'Bern Old Town']];
    $ticker = $packages->take(6)->pluck('title')->all();
    $about = $media('gst-about-1');
    $banner = $media('gst-band-adventure');
@endphp

@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- .gst-home: section titles use the home page sizes of the source (45px, letter-spacing .1em, line-height 1.3) --}}
<div class="gst-home">
{{-- 1. HERO --}}
<section class="relative isolate flex flex-col overflow-hidden pb-6 pt-[5.25rem] text-center text-white sm:min-h-[min(100svh,62.5rem)] sm:pt-28 lg:pt-32" aria-labelledby="hero-title">
    @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <x-video-bg src="hero.mp4" class="absolute inset-0 -z-[15] h-full w-full object-cover"/>
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-navy/70 via-brand-navy/15 to-brand-navy/35" aria-hidden="true"></div>
    <div class="container-x flex flex-1 flex-col items-center justify-center max-w-6xl">
        <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-1 font-[family-name:var(--font-nav)] text-[0.62rem] uppercase leading-[1.5] tracking-wide sm:text-[0.875rem]">
            <li class="inline-flex items-center gap-1.5"><x-icon name="pin" class="size-3.5"/>120 Switzerland Locations</li>
            <li class="inline-flex items-center gap-1.5"><x-icon name="car" class="size-3.5"/>89 Personalized Tours</li>
            <li class="inline-flex items-center gap-1.5"><x-icon name="user" class="size-3.5"/>15 Professional Guides</li>
        </ul>
        <h1 id="hero-title" class="mt-3 text-[1.35rem] font-bold uppercase leading-[1.2] tracking-[.1em] sm:text-[2.875rem]">Find the best value vacation</h1>
        <p class="mt-2 bg-brand-red px-4 py-1 font-display text-[1.45rem] font-bold uppercase leading-[1.2] tracking-[.1em] sm:px-6 sm:text-[3.25rem]">Trip to Switzerland</p>
        <p class="mx-auto mt-4 max-w-md font-[family-name:var(--font-ui)] text-[1rem] font-semibold capitalize leading-tight tracking-[.05em] sm:mt-5 sm:text-[1.375rem]">Complete the survey below for exclusive access to our top package deals</p>
        <div class="mx-auto mt-4 w-full max-w-[34rem] text-left sm:mt-5"><x-hero-survey/></div>
        <p class="mt-5 font-[family-name:var(--font-ui)] text-[1.05rem] font-semibold uppercase leading-[1.2] tracking-[.06em] sm:mt-6 sm:text-[1.7rem]">Search 100s of deals now</p>
        @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
            <a @if($site['google_reviews_url'] ?? '') href="{{ $site['google_reviews_url'] }}" target="_blank" rel="noopener" @endif class="mt-3 inline-flex items-center gap-2 bg-white/15 px-4 py-1.5 text-[0.7rem] backdrop-blur-sm sm:text-[0.9375rem]"><span class="text-brand-gold" aria-hidden="true">★★★★★</span> Excellent • {{ $site['google_reviews_count'] ?? '182' }}+ Reviews on Google</a>
        @endif
    </div>
    <div class="relative mt-6 hidden overflow-hidden whitespace-nowrap text-[0.8rem] font-semibold sm:block" aria-hidden="true">
        <div class="marquee-track items-center gap-8 pr-8" style="animation-duration: 50s">
            @foreach([1, 2, 3, 4] as $_)
                @foreach($ticker as $title)<span class="inline-flex items-center gap-8">{{ $title }}<span class="size-2 rounded-full bg-white"></span></span>@endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- 2. PROMISES: cream band, line icons --}}
<section class="hidden bg-[#f7f2e6] md:block" aria-label="Why book with us">
    <div class="container-x grid grid-cols-2 gap-6 py-7 lg:grid-cols-4">
        @foreach([[0, 'Best Value', 'Quality and transparent pricing for all tours.'],
                  [1, 'Trusted Expertise', 'Switzerland travel specialists crafting seamless journeys.'],
                  [2, 'Expert Guides', 'Knowledgeable guides showcasing Switzerland.'],
                  [3, '24/7 Support', 'Dedicated support for your Switzerland journey.']] as [$ic, $t, $s])
            <div class="flex items-center gap-4">
                @include('partials.gst.promise-icon', ['i' => $ic, 'class' => 'size-[50px] shrink-0'])
                <div><h2 class="font-[family-name:var(--font-ui)] text-[1.25rem] font-medium leading-[1.2] tracking-[.06em]">{{ $t }}</h2><p class="mt-1 font-[family-name:var(--font-nav)] text-[0.875rem] leading-[1.6] tracking-[.02em] text-ink-soft">{{ $s }}</p></div>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. ABOUT: photo left, text right --}}
<section class="relative isolate bg-[#f8f7f0] py-14 lg:py-[90px]" aria-labelledby="about-title">
    {{-- faded Matterhorn in the bottom right, 50% opacity (the source's section background layer) --}}
    <div class="absolute inset-0 -z-10 bg-[length:100%_auto] bg-bottom bg-no-repeat opacity-50 lg:bg-cover lg:bg-center" style="background-image:url('{{ asset('images/site/about-matterhorn.webp') }}')" aria-hidden="true"></div>
    {{-- from lg the photo stretches to the height of the text column (as on the source) --}}
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-16">
        <div class="relative aspect-[4/3] overflow-hidden bg-brand-sky-light lg:aspect-auto">
            @if($about)<x-picture :path="$about->path" sizes="(min-width: 1024px) 42rem, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
        </div>
        <div class="mobile-center">
            <p class="gst-eyebrow">Explore Switzerland</p>
            <h2 id="about-title" class="gst-h2 mt-4">A World of Alpine Wonders Awaits</h2>
            <div class="mt-6 space-y-4 text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">
                <p>A journey through Switzerland is more than a vacation — it’s an immersion into dramatic alpine peaks, crystal-clear lakes, and storybook towns.</p>
                <p>At Go Swiss Tours, we design thoughtfully planned Switzerland itineraries featuring scenic mountain drives, curated stays, and seamless travel arrangements. Every tour is crafted to showcase the very best of Switzerland — so you can enjoy the views, the moments, and the magic without the planning stress.</p>
            </div>
            <button type="button" class="btn btn-primary btn-lg mt-8 min-w-[17rem]" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
    </div>
</section>

{{-- 4. SPECIAL OFFER --}}
<x-discount-band id="org-title" title="Special Offers for All Travelers" button="Get Offer Now!"
    modal-title="Get Offer Now" prefill="I'd like to claim the special offer on 2026 Switzerland tours.">
    Save up to $1,000 on select 2026 Switzerland tours. Reserve by March 20th and secure your alpine escape — iconic rail journeys and unforgettable views await.
</x-discount-band>

{{-- 5. THREE WAYS TO TRAVEL: full-width photo cards --}}
<section class="bg-[#faf7f0] pt-14 lg:pt-20" aria-labelledby="sig-title">
    <div class="container-x max-w-4xl text-center">
        <p class="gst-eyebrow">Experience the Alps in Style</p>
        <h2 id="sig-title" class="gst-h2 mt-4">The Perfect Way to Explore Switzerland</h2>
        <p class="mt-5 text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">At Go Swiss Tours, we offer three exceptional ways to experience Switzerland — from iconic rail journeys to effortless road travel — designed to match your travel style.</p>
    </div>
    <div class="mt-12 grid md:grid-cols-3">
        @foreach(['self-drive', 'chauffeur-driven', 'coach-tours'] as $slug)
            @php $t = $typesBySlug[$slug] ?? null; @endphp
            @continue(! $t)
            <article class="group relative isolate flex min-h-[22rem] flex-col justify-end overflow-hidden px-6 pb-8 pt-24 text-white md:min-h-[31rem]">
                @if($m = $media($cardImg[$slug]))<x-picture :path="$m->path" sizes="(min-width: 768px) 34vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                <span class="absolute inset-0 -z-10 bg-gradient-to-t from-black/70 via-black/20 to-black/10"></span>
                <h3 class="text-[1.7rem] font-semibold capitalize leading-[1.2] tracking-[.06em] sm:text-[2.125rem]"><a href="{{ route('tours.show', $t->slug) }}" class="after:absolute after:inset-0">{{ $t->name }}</a></h3>
                <p class="mt-2 max-w-[22rem] text-[1rem] leading-[1.3]">{{ $cardText[$slug] }}</p>
                <p class="mt-2 flex items-center gap-3 text-[0.875rem]"><span>More Info</span><span class="text-brand-gold" aria-hidden="true">★★★★★</span></p>
                <button type="button" class="btn btn-outline-light btn-sm relative z-10 mt-4 w-fit" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
            </article>
        @endforeach
    </div>
</section>

{{-- 6. WHY CHOOSE --}}
@include('partials.gst.why-choose')

{{-- 7. PACKAGE ROWS per tour type: dark title tile + white cards --}}
<section class="bg-[#f8f7f0] py-14 lg:py-24" aria-labelledby="tours-title">
    <div class="container-x">
        <p class="gst-eyebrow">Discover Switzerland in Style</p>
        <h2 id="tours-title" class="gst-h2 mt-4">Top All-Inclusive Switzerland Tours You’ll Love</h2>
        <p class="mt-5 max-w-2xl text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">Our Switzerland packages include curated stays, seamless transport, and must-see experiences — combining comfort, convenience, and stunning alpine scenery.</p>
    </div>
    @foreach($rows as [$slug, $tagline, $label])
        @php $list = $byType[$slug] ?? collect(); $tphoto = $media($cardImg[$slug]); @endphp
        @continue($list->isEmpty())
        <div class="container-x mt-12 grid gap-4 lg:grid-cols-[18rem_1fr]">
            <div class="relative isolate flex min-h-[16rem] flex-col items-center justify-end overflow-hidden px-6 pb-8 text-center text-white lg:min-h-0">
                @if($tphoto)<x-picture :path="$tphoto->path" sizes="20rem" class="absolute inset-0 -z-20 h-full w-full object-cover grayscale"/>@endif
                <span class="absolute inset-0 -z-10 bg-brand-navy-dark/55"></span>
                <x-icon :name="$cardIcons[$slug]" class="size-10" style="stroke-width:1.2"/>
                <h3 class="mt-3 text-[1.7rem] font-medium leading-[1.3] tracking-[.1em] lg:text-[2.5rem]">{{ $label }}</h3>
                <p class="mt-3 font-[family-name:var(--font-ui)] text-[1.1rem] leading-[1.1] tracking-[.06em] lg:text-[1.375rem]">{{ $tagline }}</p>
            </div>
            <div data-carousel="all" class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach($list as $p)
                    <x-gst-package-card :package="$p" class="w-[80%] shrink-0 snap-start sm:w-[calc(50%-0.5rem)] xl:w-[calc(33.333%-0.7rem)]"/>
                @endforeach
            </div>
        </div>
    @endforeach
</section>

{{-- 8. QUOTE BANNER over a photo --}}
<section class="relative isolate flex min-h-[22rem] items-end justify-center overflow-hidden bg-[#9fabb4] pb-14 pt-24 md:min-h-[32rem]" aria-label="Get a quote">
    @if($banner)<x-picture :path="$banner->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <span class="absolute inset-0 -z-10 bg-[#9fabb4]/90" aria-hidden="true"></span>
    <button type="button" class="btn btn-white btn-lg" @click="$store.modal.show()">Get Quote Now!</button>
</section>

{{-- 9. GALLERY --}}
<section class="bg-[#fcfbf8] pt-14 lg:pt-20" aria-labelledby="places-title">
    <div class="container-x max-w-3xl text-center">
        <p class="gst-eyebrow">Gallery</p>
        <h2 id="places-title" class="gst-h2 mt-4">The Essence of Switzerland</h2>
        <p class="mt-5 text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">Step into the beauty of Switzerland through our gallery. Each image captures alpine peaks, crystal-clear lakes, charming towns, and the unforgettable moments that make Switzerland truly special.</p>
    </div>
    <div class="bg-white pb-14 pt-4">
        @include('partials.gst.marquee', ['items' => collect($places)->map(fn ($p) => [$media($p[0])?->path, $p[1]])->all()])
    </div>
</section>

{{-- 10-14. REVIEWS, TRAVEL MADE EASY, PARTNERS, ARTICLES, QUOTE BAND --}}
@include('partials.gst.site-bottom')
</div>
@endsection
@section('flush_footer', '1')
