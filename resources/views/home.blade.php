@extends('layouts.app')

{{-- Home page copied from goswisstours.com (design, layout and text, 2026-11-30). Sections in the source order:
     hero + survey, promises, about, signature tour types, organizer discount, 3 package carousels, adventure counters,
     travel with confidence, reviews, best of Scotland photo strip, how it works, let's plan, early-bird band. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $media('gst-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $byType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    $cardIcons = ['self-drive' => 'car', 'coach-tours' => 'bus', 'chauffeur-driven' => 'diamond'];
    $cardSub = ['self-drive' => 'Custom Built Itinerary', 'coach-tours' => 'Guided Group Tour', 'chauffeur-driven' => 'Custom Built Itinerary'];
    $cardText = [
        'self-drive' => 'Explore Scotland at your own pace with total freedom on the open road.',
        'coach-tours' => 'Join fellow travelers on an expertly guided journey through Scotland’s most iconic sights.',
        'chauffeur-driven' => 'Relax in luxury with a personal driver-guide for a tailored Scottish adventure.',
    ];
    $cardImg = ['self-drive' => 'gst-type-self-drive', 'coach-tours' => 'gst-type-coach', 'chauffeur-driven' => 'gst-type-chauffeur'];
    $rows = [
        ['self-drive', 'Freedom & Flexibility', 'Self-Drive'],
        ['chauffeur-driven', 'Enjoy Comfort & Luxury', 'Chauffeur Driven'],
        ['coach-tours', 'Expertly Guided Journeys', 'Coach'],
    ];
    $places = [['dest-glencoe', 'Glencoe Valley'], ['hl-edinburgh-castle', 'Edinburgh Castle'], ['dest-skye', 'Isle of Skye'], ['hl-neist-point', 'Neist Point Lighthouse'], ['hl-loch-lomond', 'Loch Lomond'], ['hl-castle-stalker', 'Castle Stalker']];
    $tourOrder = ['self-drive', 'coach-tours', 'chauffeur-driven'];
    $typesBySlug = $tourTypes->keyBy('slug');
@endphp

@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- 1. HERO: full-screen photo, centred headline, the survey card with a red frame, trust row --}}
<section class="relative isolate flex overflow-hidden pb-10 pt-[5.25rem] text-center text-white sm:min-h-[100svh] sm:items-center sm:pb-14 sm:pt-36 lg:pt-40" aria-labelledby="hero-title">
    @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <x-video-bg src="hero.mp4" class="absolute inset-0 -z-[15] h-full w-full object-cover"/>
    <div class="absolute inset-0 -z-10 bg-[#0b2438]/55" aria-hidden="true"></div>
    <div class="container-x max-w-6xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>Authentic Scotland Experiences</p>
        <h1 id="hero-title" class="mt-3 text-[1.6rem] font-extrabold uppercase leading-[1.08] tracking-tight sm:mt-5 sm:text-5xl lg:text-[3.6rem]">
            Find the best value vacation
            <span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">Trip to Scotland</span></span>
        </h1>
        <p class="mx-auto mt-6 hidden max-w-2xl text-base leading-relaxed text-white/95 sm:block sm:text-lg">
            Discover the Highlands and Islands via <strong>self-drive</strong>, <strong>chauffeur-driven</strong>, or guided <strong>coach tours</strong>, complete with expert local insights and boutique accommodations.
        </p>
        <p class="mx-auto mt-3 max-w-xs text-[0.9rem] font-extrabold italic leading-snug sm:mt-6 sm:max-w-none sm:text-xl">Complete The Survey Below For Exclusive Access To Our Top Package Deals</p>
        <div class="mx-auto mt-4 max-w-2xl text-left sm:mt-5"><x-hero-survey/></div>
        <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[0.72rem] sm:mt-8 font-bold uppercase tracking-wide max-sm:grid max-sm:grid-cols-3 max-sm:items-start max-sm:gap-x-2 max-sm:text-[0.6rem] max-sm:tracking-normal max-sm:[&>li]:flex-col max-sm:[&>li]:gap-1">
            <li class="inline-flex items-center gap-1.5"><x-icon name="star" class="size-4 text-brand-red"/> 4.9 · 182+ Reviews</li>
            <li class="inline-flex items-center gap-1.5 sm:border-l sm:border-white/30 sm:pl-6"><x-icon name="shield" class="size-4 text-brand-red"/> Fully Protected</li>
            <li class="inline-flex items-center gap-1.5 sm:border-l sm:border-white/30 sm:pl-6"><x-icon name="user" class="size-4 text-brand-red"/> Local Scottish Experts</li>
        </ul>
    </div>
</section>

{{-- 2. PROMISES: navy band, four icons in circles (hidden on phones, shown from md) --}}
<section class="hidden bg-[#0b1f3a] text-white md:block" aria-label="Why book with us">
    <div class="container-x grid grid-cols-2 divide-white/15 py-12 lg:grid-cols-4 lg:divide-x lg:py-16">
        @foreach([['star', 'No Hidden Fees', 'What you see is what you pay no surprises, just great value.', 'text-brand-blue border-brand-blue'],
                  ['shield', 'Best Price Guaranteed', 'The best value at the most competitive rates.', 'text-brand-red border-brand-red'],
                  ['pin', 'Locally Crafted Itineraries', 'Designed by experts who know Scotland inside and out', 'text-brand-blue border-brand-blue'],
                  ['headset', '7 Days a Week Support', 'Access to help throughout your journey.', 'text-brand-red border-brand-red']] as [$ic, $t, $s, $c])
            <div class="px-4 py-5 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-full border {{ $c }}"><x-icon :name="$ic" class="size-6"/></span>
                <h2 class="mt-5 text-lg font-semibold sm:text-xl">{{ $t }}</h2>
                <p class="mx-auto mt-2 max-w-[15rem] text-[0.68rem] font-bold uppercase leading-relaxed tracking-wide text-white/85">{{ $s }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. ABOUT: pale blue, photo slider left (3 photos), text right --}}
<section class="bg-brand-sky-light py-16 lg:py-24" aria-labelledby="about-title">
    <div class="container-x grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
        <div class="relative aspect-[3/2] max-h-[37rem] overflow-hidden sm:aspect-[16/10] lg:mx-0 lg:aspect-square" x-data="{ s: 0 }" x-init="setInterval(() => s = (s + 1) % 3, 4500)">
            @foreach(['gst-about-1', 'gst-about-2', 'gst-about-3'] as $n => $stem)
                @if($m = $media($stem))
                    <div class="absolute inset-0 transition-opacity duration-1000" :class="s === {{ $n }} ? 'opacity-100' : 'opacity-0'" @if($n) aria-hidden="true" @endif>
                        <x-picture :path="$m->path" sizes="(min-width: 1024px) 42rem, 100vw" class="h-full w-full object-cover"/>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="text-center lg:text-left">
            <p class="gst-eyebrow"><span class="dot"></span>Discover Scotland</p>
            <h2 id="about-title" class="gst-h2 mt-4">A <span class="gst-accent">Scotland trip</span><br>that's truly yours</h2>
            <div class="mt-6 space-y-4 text-[0.95rem] leading-relaxed text-ink-soft">
                <p>Go Swiss Tours is a Scottish-founded travel company offering expertly planned Scotland vacation packages, including self-drive, chauffeur-driven, and coach tours.</p>
                <p>Perfect for families, couples, honeymooners, friends, and special occasions, our tours deliver a comfortable, stress-free way to explore Scotland, from historic cities and castles to the dramatic Highlands.</p>
                <p>Created by a local Scottish team, each itinerary combines iconic highlights with authentic experiences for a seamless journey.</p>
            </div>
            <button type="button" class="btn-pill mt-8" @click="$store.modal.show()">Get Instant Quote <x-icon name="arrow-right" class="size-4"/></button>
        </div>
    </div>
</section>

{{-- 4. SIGNATURE VACATION: the three ways to travel --}}
<section class="saltire saltire-left-only bg-white py-16 lg:py-24" aria-labelledby="sig-title">
    <div class="container-x max-w-[1438px]">
        <div class="mx-auto max-w-3xl text-center">
            <p class="gst-eyebrow justify-center"><span class="dot"></span>Signature Vacation</p>
            <h2 id="sig-title" class="gst-h2 mt-4">Our most-loved <span class="gst-accent">Scotland Tours</span></h2>
            <p class="mt-5 text-[0.95rem] leading-relaxed text-ink-soft">Choose the travel style that suits you—each carefully designed for comfort, ease, and memorable experiences. At <span class="text-ink">Go Swiss Tours</span>, we offer three incredible ways to experience the beauty of <span class="text-ink">Scotland</span>, making it easy for you and your loved ones to travel your way.</p>
        </div>
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-auto md:grid md:max-w-none md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($tourOrder as $slug)
                @php $t = $typesBySlug[$slug] ?? null; @endphp
                @continue(! $t)
                <article class="flex w-[85%] shrink-0 snap-center flex-col bg-[#0b2438] text-white shadow-xl md:w-auto">
                    <div class="relative h-56 overflow-hidden xl:h-[17rem]">
                        @if($m = $media($cardImg[$slug]))<x-picture :path="$m->path" sizes="(min-width: 1280px) 29rem, (min-width: 768px) 33vw, 100vw" class="h-full w-full object-cover"/>@endif
                        <span class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#0b2438] to-transparent"></span>
                        <div class="absolute inset-x-5 bottom-4 flex items-center gap-3">
                            <x-icon :name="$cardIcons[$slug]" class="size-8 shrink-0"/>
                            <span><span class="block text-xl font-bold leading-tight">{{ $t->name }}</span><span class="block text-[0.62rem] text-white/80">{{ $cardSub[$slug] }}</span></span>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col border-t border-white/15 p-5">
                        <p class="text-[0.85rem] leading-relaxed text-white/90">{{ $cardText[$slug] }}</p>
                        <ul class="mt-4 space-y-2 text-[0.85rem] font-semibold">
                            @foreach(array_slice($t->inclusionList(), 0, 3) as $i)
                                <li class="flex items-center gap-2"><img src="{{ asset('images/site/saltire-x.svg') }}" alt="" width="12" height="12" class="size-3">{{ $i }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('tours.show', $t->slug) }}" class="mt-4 inline-flex items-center gap-1.5 text-[0.8rem] font-bold hover:text-brand-gold">More Info <span class="sr-only">about {{ $t->name }}</span><x-icon name="arrow-right" class="size-3.5"/></a>
                        <div class="mt-auto grid grid-cols-2 gap-3 pt-5">
                            <button type="button" class="btn-box red" data-title="Get a quote: {{ $t->name }}" data-prefill="Interested in: {{ $t->name }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get A Quote</button>
                            <button type="button" class="btn-box ghost" data-title="Ask us a question" data-prefill="Question about {{ $t->name }}: " @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask Us A Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. ORGANIZER DISCOUNT --}}
<x-discount-band id="org-title" class="hidden md:block" title="Start planning &" accent="claim your discount."
    modal-title="Claim your organizer discount" prefill="I'm organizing a group trip and would like the organizer discount.">
    Experience Scotland with confidence. Gather your family or a group of friends, and as the group organizer, you’ll receive <strong>25% off your individual spot</strong>. Our expert team will handle every detail—so you can focus on making unforgettable memories.
</x-discount-band>

{{-- 6-8. PACKAGE CAROUSELS per tour type --}}
@foreach($rows as $n => [$slug, $eyebrow, $label])
    @php $list = $byType[$slug] ?? collect(); $type = $typesBySlug[$slug] ?? null; @endphp
    @continue($list->isEmpty())
    <section class="{{ $n === 1 ? 'bg-white' : 'bg-brand-sky-light' }} py-16 lg:py-20" aria-labelledby="row-{{ $slug }}">
        <div class="container-x">
            <div class="mobile-center flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="gst-eyebrow"><span class="dot"></span>{{ $eyebrow }}</p>
                    <h2 id="row-{{ $slug }}" class="gst-h2 mt-3">{{ $label }} <span class="gst-accent">Tours Packages</span></h2>
                </div>
                <dl class="flex gap-10 text-center">
                    @foreach([[$list->count(), 'Itineraries', ''], [4, 'Star Hotels', ''], [100, 'Tailored', '%']] as [$v, $l, $suf])
                        <div class="flex flex-col-reverse"><dt class="text-[0.62rem] text-ink-soft">{{ $l }}</dt><dd class="text-3xl font-semibold text-brand-red"><span data-count-to="{{ $v }}">{{ $v }}</span>{{ $suf }}</dd></div>
                    @endforeach
                </dl>
            </div>
            <div data-carousel="all" class="mt-10 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach($list as $p)
                    <x-gst-package-card :package="$p" class="w-[85%] shrink-0 snap-start sm:w-[calc(50%-0.4rem)] lg:w-[calc(33.333%-0.5rem)]"/>
                @endforeach
            </div>
        </div>
    </section>
@endforeach

{{-- 9. START YOUR SCOTLAND ADVENTURE: fixed photo (lg+), dark navy overlay, glass counters --}}
@php $adv = $media('gst-band-adventure'); @endphp
{{-- Fixed background (like background-attachment: fixed) from lg up: the photo is position:fixed and the section's
     clip-path clips it to the band. Phones keep a normal scrolling photo (cheaper, iOS ignores fixed backgrounds). --}}
<section class="relative isolate overflow-hidden py-24 text-center text-white [clip-path:inset(0)]" aria-labelledby="adv-title" data-video-root>
    @if($adv)<div class="absolute inset-0 -z-20 lg:fixed" aria-hidden="true"><x-picture :path="$adv->path" alt="" hires sizes="100vw" class="h-full w-full object-cover"/></div>@endif
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgb(11_36_56/0.62),rgb(11_36_56/0.48)_50%,rgb(11_36_56/0.62))]" aria-hidden="true"></div>
    <div class="container-x max-w-5xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>Scotland · Your next adventure awaits</p>
        <h2 id="adv-title" class="mt-4 text-3xl font-extrabold sm:text-5xl">Start Your Scotland Adventure<span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">Book Your Dream Tour Today!</span></span></h2>
        <dl class="mx-auto mt-12 grid max-w-5xl grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
            @foreach([[214, 'pin', 'Scottish Locations'], [149, 'car', 'Scotland Tours'], [12, 'user', 'Personal Advisors'], [7, 'clock', 'Days Support']] as [$v, $ic, $l])
                <div class="flex flex-col-reverse items-center rounded-md border border-white/30 bg-white/[0.06] px-4 py-7 sm:py-8">
                    <dt class="mt-2 inline-flex items-center gap-1.5 text-[0.7rem] font-medium uppercase sm:text-[0.8rem]"><x-icon :name="$ic" class="size-3.5"/>{{ $l }}</dt>
                    <dd class="text-5xl font-extrabold sm:text-6xl"><span data-count-to="{{ $v }}">{{ $v }}</span></dd>
                </div>
            @endforeach
        </dl>
        <button type="button" class="btn btn-primary btn-lg mt-14" @click="$store.modal.show()">Get Quote Now!</button>
    </div>
</section>

{{-- 10. TRAVEL WITH CONFIDENCE --}}
<section class="relative z-[1] overflow-x-clip bg-white py-16 lg:py-24" aria-labelledby="conf-title">
    <div class="pointer-events-none absolute inset-0 mx-auto max-w-[1390px]" aria-hidden="true"><x-shield-saltire id="conf-shield" class="discount-shield-left !top-3/4"/></div>
    <div class="container-x relative grid max-w-[1278px] items-center gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,33rem)] lg:gap-[4.5rem]">
        <div class="mobile-center">
            <p class="gst-eyebrow"><span class="dot"></span>Travel with confidence</p>
            <h2 id="conf-title" class="mt-4 text-[2.1rem] font-bold leading-[1.15] tracking-[-0.015em] lg:text-[3.0625rem]">Discover Scotland —<span class="block"><span class="gst-accent plain">stress-free &amp; unforgettable.</span></span></h2>
            <p class="mt-5 text-lg font-medium leading-[1.55] lg:text-[1.1875rem] text-ink">Everything is taken care of, from expert local guides and comfortable transport to carefully selected accommodations and seamless daily planning. Simply relax and enjoy the journey.</p>
            <p class="mt-6 text-base font-light leading-[1.55] text-ink lg:text-[1.0625rem]">Experience Scotland’s iconic landscapes, historic castles, and hidden gems without the hassle of organizing every detail yourself.</p>
            <button type="button" class="btn-pill mt-8" @click="$store.modal.show()">Start Planning Your Scottish Adventure</button>
        </div>
        <div data-carousel="md" class="-mx-4 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-2 md:gap-5 md:overflow-visible md:px-0 md:pb-0">
            @foreach([['shield', 'Expertly Planned', 'Carefully planned routes with experienced local guides throughout', 'blue'],
                      ['car', 'No Driving. No Worries.', 'Relax and enjoy Scotland while we handle the roads.', 'red'],
                      ['clock', 'Guided, Yet Unrushed', 'The perfect balance of guided experiences and free time.', 'red'],
                      ['bed', 'Seamless Travel', 'Quality accommodations and seamless travel throughout.', 'blue']] as [$ic, $t, $s, $c])
                <div class="w-[72%] shrink-0 snap-center rounded border border-gray-100 bg-white p-[1.55rem] shadow-[0_0_10px_rgb(0_48_73/0.08)] md:w-auto lg:min-h-56">
                    <span class="ml-auto grid size-[3.375rem] place-items-center rounded-full {{ $c === 'red' ? 'bg-brand-red/10 text-brand-red' : 'bg-brand-sky text-brand-blue' }}"><x-icon :name="$ic" class="size-7"/></span>
                    <h3 class="mt-5 text-lg font-bold tracking-[-0.015em]">{{ $t }}</h3>
                    <p class="mt-4 text-[0.9375rem] leading-[1.65] text-[#5a7388]">{{ $s }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. REVIEWS: dark gradient, Google rating badge, review cards --}}
@if($testimonials->isNotEmpty())
<section class="bg-[radial-gradient(at_12%_8%,rgb(4_108_172/0.35),transparent_55%),radial-gradient(at_88%_92%,rgb(203_76_70/0.18),transparent_55%),linear-gradient(#0b2438,#061a29)] py-16 text-white lg:py-24" aria-labelledby="reviews-title">
    <div class="container-x">
        <div class="mobile-center flex flex-wrap items-end justify-between gap-8">
            <div class="max-w-xl">
                <p class="gst-eyebrow on-dark"><span class="dot"></span>Travellers' words</p>
                <h2 id="reviews-title" class="gst-h2 mt-3 !text-white">Stories worth <span class="gst-accent on-dark">retelling</span>.</h2>
                <p class="mt-4 font-semibold">Real words from travellers who let us shape their journey through the Highlands, the islands, and every quiet road in between.</p>
            </div>
            @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
                <a href="{{ $site['google_reviews_url'] ?: '#' }}" class="flex items-center gap-3 rounded-lg border border-white/15 bg-white/5 px-5 py-3" @if($site['google_reviews_url']) target="_blank" rel="noopener" @endif>
                    <span class="font-serif text-4xl text-white/80">{{ $site['google_rating'] }}</span>
                    <span class="text-[0.7rem] leading-tight"><span class="block text-brand-gold">★★★★★</span><span class="block font-bold">Excellent Rated</span>@if($site['google_reviews_count'] ?? '')<span class="block text-white/60">{{ $site['google_reviews_count'] }}+ verified reviews</span>@endif</span>
                </a>
            @endif
        </div>
        <div data-carousel="md" data-carousel-light class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto max-md:items-start px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($testimonials->take(3) as $r)
                <figure class="w-[85%] shrink-0 snap-center max-md:min-h-[17.5rem] rounded-lg border border-white/15 bg-[linear-gradient(160deg,rgb(255_255_255/0.07),rgb(255_255_255/0.02))] p-5 md:w-auto">
                    <figcaption class="flex items-start justify-between gap-3">
                        <span><span class="block text-sm font-bold">{{ $r->name }}</span>@if($r->location)<span class="block text-[0.65rem] text-white/60">{{ $r->location }}</span>@endif</span>
                        <span class="text-brand-gold" aria-label="5 stars">★★★★★</span>
                    </figcaption>
                    @php $quote = '“'.trim($r->quote, '“”" ').'”'; @endphp
                    <x-review-text :text="$quote" bp="md" class="mt-5 text-[0.85rem] leading-relaxed text-white/90"/>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 12. DISCOVER THE BEST OF SCOTLAND: photo strip --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="places-title">
    <div class="container-x text-center">
        <p class="gst-eyebrow justify-center"><span class="dot"></span>Begin your journey</p>
        <h2 id="places-title" class="gst-h2 mt-4">Discover the <span class="gst-accent">Best of Scotland</span></h2>
        <p class="mx-auto mt-4 max-w-2xl text-[0.95rem] text-ink-soft">A closer look at the breathtaking landscapes, rich culture, and unforgettable moments that await on our expertly guided journeys.</p>
    </div>
    @include('partials.gst.marquee', ['items' => collect($places)->map(fn ($p) => [$media($p[0])?->path, $p[1]])->all()])
</section>

{{-- 13. HOW IT WORKS --}}
<section class="bg-[radial-gradient(at_12%_8%,rgb(4_108_172/0.32),transparent_55%),radial-gradient(at_88%_92%,rgb(203_76_70/0.16),transparent_55%),linear-gradient(#0b2438,#061a29)] py-16 text-center text-white lg:py-24" aria-labelledby="how-title">
    <div class="container-x max-w-6xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>How it works</p>
        <h2 id="how-title" class="gst-h2 mt-4 !text-white">Three steps to <span class="gst-accent on-dark">your Scotland tour.</span></h2>
        <p class="mt-4 font-semibold">Enjoy a stress-free Scottish journey with every detail expertly arranged.</p>
        <ol data-carousel="md" data-carousel-light class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:mt-14 md:grid md:grid-cols-3 md:gap-5 md:overflow-visible md:px-0">
            @foreach([['home', 'Get Your Free Quote', 'Share your travel preferences and receive a personalized itinerary and price within 24 hours.'],
                      ['calendar', 'Review Your Itinerary', 'Review your itinerary and pricing, and make any final adjustments with our team.'],
                      ['car', 'Travel With Confidence', 'We organize hotels, transport, and experiences—so you can simply arrive and enjoy Scotland.']] as $n => [$ic, $t, $s])
                <li class="w-[85%] shrink-0 snap-center rounded-lg border border-white/10 md:w-auto bg-[radial-gradient(circle,transparent_20%,#072f47_100%),repeating-linear-gradient(45deg,rgb(255_255_255/0.03)_0_1px,transparent_1px_20px)] px-6 py-10">
                    <span class="mx-auto grid size-12 place-items-center rounded-full border {{ $n === 1 ? 'border-brand-red text-brand-red' : 'border-brand-blue text-[#7cc0ea]' }}"><x-icon :name="$ic" class="size-5"/></span>
                    <p class="mt-5 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/60">Step 0{{ $n + 1 }}/03</p>
                    <h3 class="mt-2 text-xl font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-[0.85rem] leading-relaxed text-white/80">{{ $s }}</p>
                </li>
            @endforeach
        </ol>
        <button type="button" class="btn-pill mt-12" @click="$store.modal.show()">Start Your Scotland Dream Trip <x-icon name="arrow-right" class="size-4"/></button>
        <p class="mt-4 inline-flex items-center gap-1.5 text-[0.7rem] text-white/80"><x-icon name="shield" class="size-3.5"/> 25% deposit secures your dates · Free consultation · Cancel anytime</p>
    </div>
</section>

{{-- 14. LET'S PLAN --}}
<section class="saltire bg-[#e7f6ff] py-16 text-center lg:py-20" aria-labelledby="plan-title">
    <div class="container-x max-w-3xl">
        <p class="gst-eyebrow justify-center"><span class="dot"></span>Begin your journey</p>
        <h2 id="plan-title" class="gst-h2 mt-4">Let's plan your<span class="block"><span class="gst-accent">Scotland journey.</span></span></h2>
        <p class="mt-5 text-[0.95rem] text-ink">Tell us how you’d like to travel, and our Scotland specialists will create an unforgettable journey tailored to your interests, pace, and budget.</p>
        <button type="button" class="btn-pill mt-8" data-title="Ask us a question" data-prefill="Question about a Scotland tour: " @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask a question — we’ll reply within 24 hours <x-icon name="arrow-right" class="size-4"/></button>
    </div>
</section>

{{-- 15. EARLY-BIRD PRICING --}}
@php $eb = $media('gst-band-earlybird'); @endphp
<section class="relative isolate overflow-hidden py-24 text-white lg:py-32" aria-labelledby="eb-title">
    @if($eb)<x-picture :path="$eb->path" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover object-bottom"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#22394d]/95 via-[#22394d]/70 to-transparent max-lg:bg-[#22394d]/70" aria-hidden="true"></div>
    <div class="container-x">
        <div class="mobile-center max-w-md">
            <p class="gst-eyebrow on-dark"><span class="dot"></span>Early-bird pricing</p>
            <h2 id="eb-title" class="mt-4 text-4xl font-extrabold leading-tight sm:text-5xl">Lock in Your<span class="block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">Next Adventure.</span></span></h2>
            <p class="mt-5 font-semibold leading-relaxed">Secure your dream Scotland journey before our February window closes, and experience premium, stress-free travel for considerably less.</p>
            <button type="button" class="btn-pill mt-8" data-title="Early-bird pricing" data-prefill="I'd like to know how to save with early-bird pricing." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Learn how to save up to 25%</button>
            <p class="mt-4 inline-flex items-center gap-1.5 text-[0.7rem] text-white/80"><x-icon name="shield" class="size-3.5"/> 25% deposit secures your dates · Fully protected</p>
        </div>
    </div>
</section>
@endsection
@section('flush_footer', '1')
