@extends('layouts.app')

{{-- Home page copied from goswisstours.com (layout, design and text), sections in the source order: hero + survey + title ticker, promises band,
     about, special offer, three ways to travel, why choose us, package rows per tour type, gallery, reviews, travel made easy, partners,
     articles, custom quote band. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $media('gst-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    // Phones get the source's mobile hero photo (swiss-hero-1, imported as gst-about-3)
    $heroMobile = $hero ? $media('gst-about-3') : null;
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
    // package rows, as on the source home page (no rail row there): tour type, tagline, tile title, tile photo stem, tile icon
    $rows = [
        ['self-drive', 'Enjoy Freedom & Flexibility', 'Self-Drive Tours Packages', 'gst-row-self', 'row-icon-self.webp'],
        ['chauffeur-driven', 'Enjoy Comfort & Luxury', 'Chauffeur Driven Packages', 'gst-row-chauffeur', 'row-icon-chauffeur.webp'],
        ['coach-tours', 'Relax & Explore with Others', 'Coach Tours Packages', 'gst-row-coach', 'row-icon-coach.webp'],
    ];
    $ticker = $packages->take(6)->pluck('title')->all();
    $about = $media('gst-about-1');
@endphp

@if($hero)
    @push('head')
        @if($heroMobile)<link rel="preload" as="image" href="{{ $heroMobile->url(1280) }}" imagesrcset="{{ $heroMobile->srcset() }}" imagesizes="700px" media="(max-width: 639px)" fetchpriority="high">@endif
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" @if($heroMobile) media="(min-width: 640px)" @endif fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- .gst-home: section titles use the home page sizes of the source (45px, letter-spacing .1em, line-height 1.3) --}}
<div class="gst-home">
{{-- 1. HERO --}}
<section class="relative isolate flex min-h-[54.125rem] flex-col overflow-hidden pb-[55px] pt-[8.75rem] sm:pb-6 text-center text-white sm:min-h-[min(100svh,62.5rem)] sm:pt-28 lg:pt-32" aria-labelledby="hero-title">
    @if($hero)<picture>@if($heroMobile)<source media="(max-width: 639px)" srcset="{{ $heroMobile->srcset() }}" sizes="700px">@endif<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/></picture>@endif
    <x-video-bg src="hero.mp4" class="absolute inset-0 -z-[15] h-full w-full object-cover"/>
    <div class="absolute inset-0 -z-10 hidden bg-gradient-to-b from-brand-navy/70 via-brand-navy/15 to-brand-navy/35 sm:block" aria-hidden="true"></div>
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(156deg,rgb(24_52_72/.82)_0%,rgb(24_52_72/.18)_100%)] opacity-[.71] sm:hidden" aria-hidden="true"></div>
    <div class="container-x flex flex-1 flex-col items-center justify-start max-w-6xl max-sm:px-[15px] sm:justify-center">
        <ul class="hidden flex-wrap items-center justify-center gap-x-6 gap-y-1 font-[family-name:var(--font-nav)] text-[0.62rem] font-medium uppercase leading-[1.5] tracking-wide sm:flex sm:text-[0.875rem]">
            <li class="inline-flex items-center gap-1.5"><x-icon name="pin" class="size-3.5"/>120 Switzerland Locations</li>
            <li class="inline-flex items-center gap-1.5"><x-icon name="car" class="size-3.5"/>89 Personalized Tours</li>
            <li class="inline-flex items-center gap-1.5"><x-icon name="user" class="size-3.5"/>15 Professional Guides</li>
        </ul>
        <h1 id="hero-title" class="max-w-[360px] text-[1.25rem] max-sm:[text-wrap:wrap] font-bold uppercase leading-[26px] tracking-[2px] sm:mt-3 sm:max-w-none sm:text-[2.875rem] sm:leading-[1.2] sm:tracking-[.1em]">Find the best value vacation</h1>
        <p class="mt-[10px] rounded-[5px] bg-brand-red px-2.5 py-[5px] font-display text-[1.25rem] font-bold uppercase leading-[24px] tracking-[2px] sm:mt-2 sm:px-6 sm:text-[3.25rem] sm:leading-[1.2] sm:tracking-[.1em]">Trip to Switzerland</p>
        <p class="mx-auto mt-[15px] max-w-[274px] font-[family-name:var(--font-ui)] text-[1rem] font-semibold capitalize leading-[1.2] tracking-[.8px] sm:mt-5 sm:max-w-md sm:text-[1.375rem] sm:leading-tight sm:tracking-[.05em]">Complete the survey below for exclusive access to our top package deals</p>
        <div class="mx-auto mt-[5px] w-full max-w-[42.5rem] text-left sm:mt-5"><x-hero-survey/></div>
        <p class="mt-5 hidden font-[family-name:var(--font-ui)] text-[1.05rem] font-semibold uppercase leading-[1.2] tracking-[.06em] sm:mt-6 sm:block sm:text-[1.7rem]">Search 100s of deals now</p>
        @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
            <a @if($site['google_reviews_url'] ?? '') href="{{ $site['google_reviews_url'] }}" target="_blank" rel="noopener" @endif class="mt-3 hidden items-center gap-2 bg-white/15 sm:inline-flex px-4 py-1.5 text-[0.7rem] backdrop-blur-sm sm:text-[0.9375rem]"><span class="text-brand-gold" aria-hidden="true">★★★★★</span> Excellent • {{ $site['google_reviews_count'] ?? '182' }}+ Reviews on Google</a>
        @endif
    </div>
    <div class="relative mt-[30px] overflow-hidden whitespace-nowrap font-[family-name:var(--font-ui)] text-[1rem] sm:mt-6 sm:font-sans sm:text-[0.8rem] sm:font-semibold" aria-hidden="true">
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
<section class="cv-auto relative isolate bg-[#f8f7f0] py-[45px] md:py-14 lg:py-[90px]" aria-labelledby="about-title">
    {{-- faded Matterhorn in the bottom right, 50% opacity (the source's section background layer) --}}
    <div class="absolute inset-0 -z-10 bg-[length:100%_auto] bg-bottom bg-no-repeat opacity-50 lg:bg-cover lg:bg-center" style="background-image:url('{{ asset('images/site/about-matterhorn.webp') }}')" aria-hidden="true"></div>
    {{-- from lg the photo stretches to the height of the text column (as on the source) --}}
    <div class="container-x grid items-center gap-5 md:gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-16">
        <div class="relative h-[260px] overflow-hidden bg-brand-sky-light md:aspect-[4/3] md:h-auto lg:aspect-auto">
            @if($about)<x-picture :path="$about->path" sizes="(min-width: 1024px) 42rem, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
        </div>
        <div class="mobile-center">
            <p class="gst-eyebrow">Explore Switzerland</p>
            <h2 id="about-title" class="gst-h2 mt-6 md:mt-4">A World of Alpine Wonders Awaits</h2>
            <div class="mt-[25px] space-y-4 text-[1rem] leading-[1.3] tracking-[.03em] text-ink-soft md:mt-6 md:text-[1.125rem] md:leading-[1.8]">
                <p>A journey through Switzerland is more than a vacation — it’s an immersion into dramatic alpine peaks, crystal-clear lakes, and storybook towns.</p>
                <p class="max-md:hidden">At Go Swiss Tours, we design thoughtfully planned Switzerland itineraries featuring scenic mountain drives, curated stays, and seamless travel arrangements. Every tour is crafted to showcase the very best of Switzerland — so you can enjoy the views, the moments, and the magic without the planning stress.</p>
            </div>
            <button type="button" class="btn btn-primary btn-lg mt-[30px] min-w-[275px] max-md:!px-[15px] md:mt-8 md:min-w-[17rem]" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
    </div>
</section>

{{-- 4. SPECIAL OFFER (on phones: photo with the badge on top, then the navy text block, as in the owner's reference image) --}}
<div>
<x-discount-band id="org-title" title="Special Offers for All Travelers" button="Get Offer Now!"
    modal-title="Get Offer Now" prefill="I'd like to claim the special offer on 2026 Switzerland tours.">
    Save up to $1,000 on select 2026 Switzerland tours. Reserve by March 20th and secure your alpine escape — iconic rail journeys and unforgettable views await.
</x-discount-band>
</div>

{{-- 5. THREE WAYS TO TRAVEL: full-width photo cards; on phones a white band with a carousel of 300px cards, the next one peeking in (as on the source) --}}
<section class="cv-auto bg-white py-[45px] md:bg-[#faf7f0] md:pb-0 md:pt-14 lg:pt-20" aria-labelledby="sig-title">
    <div class="container-x max-w-4xl text-center">
        <p class="gst-eyebrow">Experience the Alps in Style</p>
        <h2 id="sig-title" class="gst-h2 mt-[19px] md:mt-4">The Perfect Way to Explore Switzerland</h2>
        <p class="mt-5 text-[1rem] leading-[1.3] tracking-[.03em] text-ink-soft md:text-[1.125rem] md:leading-[1.8]"><span class="md:hidden">Three exceptional ways to experience Switzerland.</span><span class="max-md:hidden">At Go Swiss Tours, we offer three exceptional ways to experience Switzerland — from iconic rail journeys to effortless road travel — designed to match your travel style.</span></p>
    </div>
    @php $ways = collect(['self-drive', 'chauffeur-driven', 'coach-tours'])->filter(fn ($s) => isset($typesBySlug[$s])); @endphp
    <div class="mt-[15px] md:mt-12" data-gst-slider>
    <div data-track class="flex snap-x snap-mandatory gap-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:grid md:grid-cols-3 md:gap-0 md:overflow-visible">
        @foreach($ways as $slug)
            @php $t = $typesBySlug[$slug]; @endphp
            <article class="group relative isolate flex h-[300px] w-[calc(100%-54px)] shrink-0 snap-start flex-col justify-end overflow-hidden px-5 pb-6 text-white md:h-auto md:min-h-[31rem] md:w-auto md:px-6 md:pb-8 md:pt-24">
                @if($m = $media($cardImg[$slug]))<x-picture :path="$m->path" defer sizes="(min-width: 768px) 34vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                <span class="absolute inset-0 -z-10 bg-gradient-to-t from-black/70 via-black/20 to-black/10"></span>
                <h3 class="text-[1.375rem] font-semibold capitalize leading-[1.2] tracking-[.06em] md:text-[2.125rem]"><a href="{{ route('tours.show', $t->slug) }}" class="after:absolute after:inset-0">{{ $t->name }}</a></h3>
                <p class="mt-2 max-w-[22rem] text-[1rem] leading-[1.3]">{{ $cardText[$slug] }}</p>
                <p class="mt-2 flex items-center gap-3 text-[0.875rem]"><span>More Info</span><span class="text-white" aria-hidden="true">★★★★★</span></p>
                <button type="button" class="btn btn-outline-light btn-sm relative z-10 mt-4 w-fit" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
            </article>
        @endforeach
    </div>
    <div data-dots class="mt-4 flex justify-center gap-3 md:hidden" aria-hidden="true">
        @foreach($ways as $i => $slug)<span @class(['h-1 w-10 bg-[#7f858d] transition-opacity', 'opacity-25' => $i > 0])></span>@endforeach
    </div>
    </div>
</section>

{{-- 6. WHY CHOOSE (hidden on phones, as on the source) --}}
<div class="max-md:hidden">@include('partials.gst.why-choose')</div>

{{-- 7. PACKAGE ROWS per tour type, as on goswisstours.com: one band per tour type (#f8f7f0 / #fcfbf8 / #f8f7f0), a tall photo tile
     (icon, title, tagline over a dark gradient; on the right in the chauffeur row) next to a 2-up card slider ([data-gst-slider] in app.js:
     grey chevrons outside the cards, dash pagination, loops, autoplays every 5 s). One card per view below lg; no arrows on phones. --}}
<section class="cv-auto bg-[#f8f7f0] pt-[45px] md:pt-14 lg:pt-[90px]" aria-labelledby="tours-title">
    <div class="container-x max-md:text-center">
        <p class="gst-eyebrow">Discover Switzerland in Style</p>
        <h2 id="tours-title" class="gst-h2 mt-2.5 md:mt-4">Top All-Inclusive Switzerland Tours You’ll Love</h2>
        <p class="mt-2.5 max-w-[44rem] text-[1rem] leading-[1.3] tracking-[.03em] text-ink-soft max-md:mx-auto md:mt-5 md:text-[1.125rem] md:leading-[1.8]"><span class="md:hidden">Curated stays, seamless transport, and must-see experiences in every package.</span><span class="max-md:hidden">Our Switzerland packages include curated stays, seamless transport, and must-see experiences — combining comfort, convenience, and stunning alpine scenery.</span></p>
    </div>
</section>
@foreach($rows as $r => [$slug, $tagline, $label, $rowPhoto, $rowIcon])
    @php $list = ($byType[$slug] ?? collect())->take(6); $tphoto = $media($rowPhoto); $right = $r === 1; @endphp
    @continue($list->isEmpty())
    <section @class(['cv-auto', 'pb-[45px] md:pb-14 lg:pb-[90px]', 'bg-[#fcfbf8] pt-[60px] md:pt-14 lg:pt-[120px]' => $r % 2 === 1, 'bg-[#f8f7f0]' => $r % 2 === 0, 'pt-5 md:pt-10 lg:pt-[76px]' => $r === 0, 'pt-[60px] md:pt-14 lg:pt-[120px]' => $r > 0 && $r % 2 === 0]) aria-label="{{ $label }}">
        <div class="container-x grid gap-5 md:gap-8 lg:gap-5 {{ $right ? 'lg:grid-cols-[1fr_33%]' : 'lg:grid-cols-[33%_1fr]' }}">
            <div @class(['relative isolate flex h-[200px] flex-col items-center justify-end overflow-hidden p-[25px] text-center text-white md:h-auto md:min-h-[26rem]', 'lg:order-2' => $right])>
                @if($tphoto)<x-picture :path="$tphoto->path" defer sizes="(min-width: 1024px) 27rem, 100vw" @class(['absolute inset-0 -z-20 h-full w-full object-cover', 'object-right' => $right])/>@endif
                <span class="absolute inset-0 -z-10 bg-[linear-gradient(rgb(75_75_75/0)_35%,rgb(63_60_61)_81%)] opacity-[.76]" aria-hidden="true"></span>
                <img src="{{ asset('images/site/'.$rowIcon) }}" alt="" width="64" height="64" loading="lazy" class="size-14 md:size-16">
                <h3 class="mt-2.5 text-[1.5625rem] font-medium leading-[1.3] tracking-[3px] text-white md:mt-5 md:text-[2rem] md:tracking-[4px] lg:text-[2.5rem]">{{ $label }}</h3>
                <p class="mt-5 font-[family-name:var(--font-ui)] max-md:hidden text-[1.25rem] leading-[1.1] tracking-[.06em] lg:text-[1.375rem]">{{ $tagline }}</p>
            </div>
            <div class="relative min-w-0 md:px-[15px]" data-gst-slider>
                <div data-track class="flex snap-x snap-mandatory items-start gap-2.5 overflow-x-auto pb-6 lg:gap-[30px] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($list as $p)
                        <x-gst-package-card :package="$p" compact defer class="w-[calc(100%-40px)] shrink-0 snap-start md:w-[calc(100%-80px)] lg:w-[calc(50%-15px)]"/>
                    @endforeach
                </div>
                @if($list->count() > 1)
                    <button type="button" data-prev aria-label="Previous {{ strtolower($label) }}" class="absolute -left-[24px] top-[279px] hidden h-[52px] w-8 place-items-center text-[#7f858d] transition hover:text-brand-navy md:grid"><svg viewBox="0 0 22 42" class="h-[42px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 2 3 21l16 19"/></svg></button>
                    <button type="button" data-next aria-label="Next {{ strtolower($label) }}" class="absolute -right-[24px] top-[279px] hidden h-[52px] w-8 place-items-center text-[#7f858d] transition hover:text-brand-navy md:grid"><svg viewBox="0 0 22 42" class="h-[42px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 2 16 19L3 40"/></svg></button>
                    <div data-dots class="mt-1 flex justify-center gap-3" aria-hidden="true">
                        @foreach($list as $i => $p)<span @class(['h-1 w-10 bg-[#7f858d] transition-opacity md:h-1.5 md:w-[82px]', 'opacity-25' => $i > 0])></span>@endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endforeach

{{-- 8. EMBARK ON YOUR NEXT ADVENTURE --}}
@include('partials.gst.embark')

{{-- 9. GALLERY, as on goswisstours.com: centred heading on #fcfbf8, then a full-width photo mosaic on the same #fcfbf8 (one colour for the whole section): five columns
     (257 / 257 / 290 / 257 / 257 at 1440px, 20px gaps): St. Moritz | Lucerne over Lake Geneva | tall Matterhorn | Jungfrau over Bern | Wengen,
     250px tiles (520px tall middle), captions over a navy fade. Two columns on tablets; on phones a peek carousel (below). --}}
<section class="cv-auto bg-[#fcfbf8] px-4 pb-5 pt-[30px] text-center md:pt-14 lg:pt-[90px]" aria-labelledby="places-title">
    <p class="gst-eyebrow">Gallery</p>
    <h2 id="places-title" class="gst-h2 mt-[25px]">The Essence of Switzerland</h2>
    <p class="mx-auto mt-[25px] max-w-[52.5rem] text-[1rem] leading-[1.3] tracking-[.03em] text-ink-soft md:mt-[30px] md:text-[1.125rem] md:leading-[1.8]">Step into the beauty of Switzerland through our gallery. Each image captures alpine peaks, crystal-clear lakes, charming towns, and the unforgettable moments that make Switzerland truly special.</p>
</section>
@php
    $tile = function (string $stem, string $label, string $class) use ($media) {
        $m = $media($stem);
        // landscape photos fill the tiles with object-cover, so ask for enough width for the tile height (the tall middle one most)
        $sizes = str_contains($class, '520px') ? '(min-width: 1024px) 58rem, 100vw' : '(min-width: 1024px) 28rem, 60vw';

        return compact('m', 'label', 'class', 'sizes');
    };
    $galleryCols = [
        ['justify-center', [$tile('place-st-moritz', 'St. Moritz', 'h-56 lg:h-[250px]')]],
        ['', [$tile('place-lucerne', 'Lucerne', 'h-56 lg:h-[250px]'), $tile('place-montreux', 'Lake Geneva, Montreux', 'h-56 lg:h-[250px]')]],
        ['max-lg:col-span-2', [$tile('place-zermatt', 'Matterhorn, Zermatt', 'h-80 lg:h-[520px]')]],
        ['', [$tile('place-jungfrau', 'Jungfraubahn, Jungfrau', 'h-56 lg:h-[250px]'), $tile('place-bern', 'Bern Old Town', 'h-56 lg:h-[250px]')]],
        ['justify-center', [$tile('place-wengen', 'Wengen', 'h-56 lg:h-[250px]')]],
    ];
@endphp
{{-- phones: the same photos as a carousel of 300px slides, the next one peeking in (as on the source) --}}
<div class="bg-white pb-[90px] pt-10 md:hidden" data-gst-slider>
    @php $galleryTiles = collect($galleryCols)->pluck(1)->flatten(1); @endphp
    <div data-track class="flex snap-x snap-mandatory gap-2.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @foreach($galleryTiles as $t)
            <figure class="relative isolate flex h-[300px] w-[calc(100%-47px)] shrink-0 snap-start flex-col justify-end overflow-hidden p-5">
                @if($t['m'])<x-picture :path="$t['m']->path" sizes="88vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                <span class="absolute inset-0 -z-10 bg-[linear-gradient(rgb(255_255_255/0)_61%,rgb(34_43_82)_97%)] opacity-95" aria-hidden="true"></span>
                <figcaption class="font-display text-[1.5rem] font-medium leading-[1.2] tracking-[1px] text-white">{{ $t['label'] }}</figcaption>
            </figure>
        @endforeach
    </div>
    <div data-dots class="mt-3.5 flex justify-center gap-5" aria-hidden="true">
        @foreach($galleryTiles as $i => $t)<span @class(['h-2 w-5 bg-[#7f858d] transition-opacity', 'opacity-25' => $i > 0])></span>@endforeach
    </div>
</div>
<div class="bg-[#fcfbf8] px-3 pb-14 pt-8 max-md:hidden lg:px-5 lg:pb-[90px] lg:pt-[42px]">
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-[1fr_1fr_1.127fr_1fr_1fr] lg:gap-5">
        @foreach($galleryCols as [$colClass, $tiles])
            <div class="flex flex-col gap-3 lg:gap-5 {{ $colClass }}">
                @foreach($tiles as $t)
                    <figure class="relative isolate flex flex-col justify-end overflow-hidden p-5 {{ $t['class'] }}">
                        @if($t['m'])<x-picture :path="$t['m']->path" :sizes="$t['sizes']" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                        <span class="absolute inset-0 -z-10 bg-[linear-gradient(rgb(255_255_255/0)_61%,rgb(34_43_82)_97%)] opacity-95" aria-hidden="true"></span>
                        <figcaption class="font-display text-[1.125rem] font-medium leading-[1.2] tracking-[1px] text-white lg:text-[1.25rem]">{{ $t['label'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

{{-- 10-14. REVIEWS, TRAVEL MADE EASY, PARTNERS, ARTICLES, QUOTE BAND --}}
@include('partials.gst.site-bottom')
</div>
@endsection
@section('flush_footer', '1')
