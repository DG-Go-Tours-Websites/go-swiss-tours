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
                <p class="mt-2 flex items-center gap-3 text-[0.875rem]"><span>More Info</span><span class="text-white" aria-hidden="true">★★★★★</span></p>
                <button type="button" class="btn btn-outline-light btn-sm relative z-10 mt-4 w-fit" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
            </article>
        @endforeach
    </div>
</section>

{{-- 6. WHY CHOOSE --}}
@include('partials.gst.why-choose')

{{-- 7. PACKAGE ROWS per tour type, as on goswisstours.com: one band per tour type (#f8f7f0 / #fcfbf8 / #f8f7f0), a tall photo tile
     (icon, title, tagline over a dark gradient; on the right in the chauffeur row) next to a 2-up card slider ([data-gst-slider] in app.js:
     grey chevrons outside the cards, dash pagination, loops, autoplays every 5 s). One card per view below lg; no arrows on phones. --}}
<section class="bg-[#f8f7f0] pt-14 lg:pt-[90px]" aria-labelledby="tours-title">
    <div class="container-x">
        <p class="gst-eyebrow">Discover Switzerland in Style</p>
        <h2 id="tours-title" class="gst-h2 mt-4">Top All-Inclusive Switzerland Tours You’ll Love</h2>
        <p class="mt-5 max-w-[44rem] text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">Our Switzerland packages include curated stays, seamless transport, and must-see experiences — combining comfort, convenience, and stunning alpine scenery.</p>
    </div>
</section>
@foreach($rows as $r => [$slug, $tagline, $label, $rowPhoto, $rowIcon])
    @php $list = ($byType[$slug] ?? collect())->take(6); $tphoto = $media($rowPhoto); $right = $r === 1; @endphp
    @continue($list->isEmpty())
    <section @class(['pb-14 lg:pb-[90px]', 'bg-[#fcfbf8] pt-14 lg:pt-[120px]' => $r % 2 === 1, 'bg-[#f8f7f0]' => $r % 2 === 0, 'pt-10 lg:pt-[76px]' => $r === 0, 'pt-14 lg:pt-[120px]' => $r > 0 && $r % 2 === 0]) aria-label="{{ $label }}">
        <div class="container-x grid gap-8 lg:gap-5 {{ $right ? 'lg:grid-cols-[1fr_33%]' : 'lg:grid-cols-[33%_1fr]' }}">
            <div @class(['relative isolate flex min-h-[26rem] flex-col items-center justify-end overflow-hidden p-[25px] text-center text-white', 'lg:order-2' => $right])>
                @if($tphoto)<x-picture :path="$tphoto->path" sizes="(min-width: 1024px) 27rem, 100vw" @class(['absolute inset-0 -z-20 h-full w-full object-cover', 'object-right' => $right])/>@endif
                <span class="absolute inset-0 -z-10 bg-[linear-gradient(rgb(75_75_75/0)_35%,rgb(63_60_61)_81%)] opacity-[.76]" aria-hidden="true"></span>
                <img src="{{ asset('images/site/'.$rowIcon) }}" alt="" width="64" height="64" loading="lazy" class="size-16">
                <h3 class="mt-5 text-[2rem] font-medium leading-[1.3] tracking-[4px] text-white lg:text-[2.5rem]">{{ $label }}</h3>
                <p class="mt-5 font-[family-name:var(--font-ui)] text-[1.25rem] leading-[1.1] tracking-[.06em] lg:text-[1.375rem]">{{ $tagline }}</p>
            </div>
            <div class="relative min-w-0 md:px-[15px]" data-gst-slider>
                <div data-track class="flex snap-x snap-mandatory items-start gap-[30px] overflow-x-auto pb-6 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($list as $p)
                        <x-gst-package-card :package="$p" class="w-full shrink-0 snap-start lg:w-[calc(50%-15px)]"/>
                    @endforeach
                </div>
                @if($list->count() > 1)
                    <button type="button" data-prev aria-label="Previous {{ strtolower($label) }}" class="absolute -left-[24px] top-[279px] hidden h-[52px] w-8 place-items-center text-[#7f858d] transition hover:text-brand-navy md:grid"><svg viewBox="0 0 22 42" class="h-[42px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 2 3 21l16 19"/></svg></button>
                    <button type="button" data-next aria-label="Next {{ strtolower($label) }}" class="absolute -right-[24px] top-[279px] hidden h-[52px] w-8 place-items-center text-[#7f858d] transition hover:text-brand-navy md:grid"><svg viewBox="0 0 22 42" class="h-[42px] w-[22px]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 2 16 19L3 40"/></svg></button>
                    <div data-dots class="mt-1 flex justify-center gap-3" aria-hidden="true">
                        @foreach($list as $i => $p)<span @class(['h-2.5 w-5 bg-[#7f858d] transition-opacity md:h-1.5 md:w-[82px]', 'opacity-25' => $i > 0])></span>@endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endforeach

{{-- 8. EMBARK ON YOUR NEXT ADVENTURE, as on goswisstours.com: train photo (gst-embark) under a 41% navy layer, price-tag icon,
     title, four outlined counters (numbers count up, data-count-to) and a white Get Quote Now! button --}}
@php $embark = $media('gst-embark'); @endphp
<section class="relative isolate overflow-hidden bg-[#183448] px-4 pb-20 pt-16 text-center text-white lg:pb-[128px] lg:pt-[120px]" aria-labelledby="embark-title">
    @if($embark)<x-picture :path="$embark->path" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <span class="absolute inset-0 -z-10 bg-[#183448]/[.41]" aria-hidden="true"></span>
    <img src="{{ asset('images/site/embark-tag.png') }}" alt="" width="114" height="142" loading="lazy" class="mx-auto h-[100px] w-auto lg:h-[142px]">
    <h2 id="embark-title" class="mx-auto mt-10 max-w-[56rem] text-[1.75rem] font-semibold leading-[1.3] tracking-[.1em] text-[#fdfaf5] [text-shadow:0_0_10px_rgb(0_0_0/.3)] lg:text-[2.8125rem]">Embark on Your Next Adventure <span class="sm:block">Book Your Dream Tour Today!</span></h2>
    <dl class="mx-auto mt-10 grid max-w-[44rem] grid-cols-2 gap-5 lg:mt-[50px] lg:flex lg:max-w-none lg:justify-center">
        @foreach([[214, 'Swiss Locations'], [149, 'Personalized Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
            <div class="flex flex-col-reverse items-center justify-start gap-5 border-2 border-white px-2 py-[30px] lg:h-[176px] lg:w-[174px]">
                <dt class="flex flex-col items-center font-[family-name:var(--font-ui)] text-[1rem] uppercase leading-[1.2] tracking-[.06em] lg:text-[1.125rem]">@foreach(explode(' ', $l) as $w)<span class="whitespace-nowrap">{{ $w }}</span>@endforeach</dt>
                <dd class="font-[family-name:var(--font-ui)] text-[3.0625rem] font-medium leading-none tracking-[1px]" data-count-to="{{ $n }}">{{ $n }}</dd>
            </div>
        @endforeach
    </dl>
    <button type="button" class="btn btn-white mt-8 min-h-[64px] min-w-[318px] !p-5 !text-[1.5rem] !tracking-normal max-sm:min-w-0" @click="$store.modal.show()">Get Quote Now!</button>
</section>

{{-- 9. GALLERY, as on goswisstours.com: centred heading on #fcfbf8, then a full-width photo mosaic on white: five columns
     (257 / 257 / 290 / 257 / 257 at 1440px, 20px gaps): St. Moritz | Lucerne over Lake Geneva | tall Matterhorn | Jungfrau over Bern | Wengen,
     250px tiles (520px tall middle), captions over a navy fade. Two columns on phones and tablets. --}}
<section class="bg-[#fcfbf8] px-4 pb-5 pt-14 text-center lg:pt-[90px]" aria-labelledby="places-title">
    <p class="gst-eyebrow">Gallery</p>
    <h2 id="places-title" class="gst-h2 mt-[25px]">The Essence of Switzerland</h2>
    <p class="mx-auto mt-[30px] max-w-[52.5rem] text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">Step into the beauty of Switzerland through our gallery. Each image captures alpine peaks, crystal-clear lakes, charming towns, and the unforgettable moments that make Switzerland truly special.</p>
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
<div class="bg-white px-3 pb-14 pt-8 lg:px-5 lg:pb-[90px] lg:pt-[42px]">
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
