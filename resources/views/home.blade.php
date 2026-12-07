@extends('layouts.app')

{{-- Home page copied from goswisstours.com (design, layout and text). Sections in the source order: hero + survey, promises, about, tour types, special offer, package carousels per tour type, adventure counters, why choose us, reviews, gallery, travel made easy, partners, articles. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $media('gst-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $byType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    $cardIcons = ['self-drive' => 'car', 'coach-tours' => 'bus', 'chauffeur-driven' => 'diamond', 'rail-tours' => 'train'];
    $cardText = [
        'self-drive' => 'Indulge in Switzerland—refined freedom on a premium self-drive journey.',
        'coach-tours' => 'Experience Switzerland in refined comfort by coach.',
        'chauffeur-driven' => 'Enjoy Switzerland with a private driver—relax and explore.',
        'rail-tours' => 'Ride Switzerland’s iconic scenic railways.',
    ];
    $cardImg = ['self-drive' => 'gst-type-self-drive', 'coach-tours' => 'gst-type-coach', 'chauffeur-driven' => 'gst-type-chauffeur', 'rail-tours' => 'gst-type-rail'];
    $rows = [
        ['self-drive', 'Enjoy Freedom & Flexibility', 'Self-Drive Tours Packages'],
        ['chauffeur-driven', 'Enjoy Comfort & Luxury', 'Chauffeur-Driven Tours Packages'],
        ['coach-tours', 'Relax & Explore with Others', 'Coach Tours Packages'],
        ['rail-tours', 'Ride the Scenic Railways', 'Rail Tours Packages'],
    ];
    $places = [['place-st-moritz', 'St. Moritz'], ['place-zermatt', 'Matterhorn, Zermatt'], ['place-lucerne', 'Lucerne'], ['place-montreux', 'Lake Geneva, Montreux'], ['place-jungfrau', 'Jungfraubahn, Jungfrau'], ['place-bern', 'Bern Old Town'], ['place-wengen', 'Wengen']];
    $tourOrder = ['self-drive', 'chauffeur-driven', 'coach-tours', 'rail-tours'];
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
    <div class="absolute inset-0 -z-10 bg-[#0f2230]/55" aria-hidden="true"></div>
    <div class="container-x max-w-6xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>Explore Switzerland Your Way</p>
        <h1 id="hero-title" class="mt-3 text-[1.6rem] font-extrabold uppercase leading-[1.08] tracking-tight sm:mt-5 sm:text-5xl lg:text-[3.6rem]">
            Find the best value vacation
            <span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">Trip to Switzerland</span></span>
        </h1>
        <p class="mx-auto mt-6 hidden max-w-2xl text-base leading-relaxed text-white/95 sm:block sm:text-lg">
            Explore Switzerland by <strong>self-drive</strong>, <strong>chauffeur-driven</strong>, <strong>coach</strong> or <strong>rail</strong>: alpine peaks, crystal-clear lakes and storybook towns, expertly arranged.
        </p>
        <p class="mx-auto mt-3 max-w-xs text-[0.9rem] font-extrabold italic leading-snug sm:mt-6 sm:max-w-none sm:text-xl">Complete the Survey Below for Exclusive Access to Our Top Package Deals</p>
        <div class="mx-auto mt-4 max-w-2xl text-left sm:mt-5"><x-hero-survey/></div>
        <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[0.72rem] sm:mt-8 font-bold uppercase tracking-wide max-sm:grid max-sm:grid-cols-3 max-sm:items-start max-sm:gap-x-2 max-sm:text-[0.6rem] max-sm:tracking-normal max-sm:[&>li]:flex-col max-sm:[&>li]:gap-1">
            <li class="inline-flex items-center gap-1.5"><x-icon name="star" class="size-4 text-brand-red"/> Excellent • 182+ Reviews on Google</li>
            <li class="inline-flex items-center gap-1.5 sm:border-l sm:border-white/30 sm:pl-6"><x-icon name="pin" class="size-4 text-brand-red"/> 120 Switzerland Locations · 89 Personalized Tours</li>
            <li class="inline-flex items-center gap-1.5 sm:border-l sm:border-white/30 sm:pl-6"><x-icon name="user" class="size-4 text-brand-red"/> 15 Professional Guides</li>
        </ul>
    </div>
</section>

{{-- 2. PROMISES: navy band, four icons in circles (hidden on phones, shown from md) --}}
<section class="hidden bg-[#0f2230] text-white md:block" aria-label="Why book with us">
    <div class="container-x grid grid-cols-2 divide-white/15 py-12 lg:grid-cols-4 lg:divide-x lg:py-16">
        @foreach([['star', 'Best Value', 'Quality and transparent pricing for all tours.', 'text-brand-blue border-brand-blue'],
                  ['shield', 'Trusted Expertise', 'Switzerland travel specialists crafting seamless journeys.', 'text-brand-red border-brand-red'],
                  ['user', 'Expert Guides', 'Knowledgeable guides showcasing Switzerland.', 'text-brand-blue border-brand-blue'],
                  ['headset', '24/7 Support', 'Dedicated support for your Switzerland journey.', 'text-brand-red border-brand-red']] as [$ic, $t, $s, $c])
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
            <p class="gst-eyebrow"><span class="dot"></span>Explore Switzerland</p>
            <h2 id="about-title" class="gst-h2 mt-4">A World of <span class="gst-accent">Alpine Wonders</span> Awaits</h2>
            <div class="mt-6 space-y-4 text-[0.95rem] leading-relaxed text-ink-soft">
                <p>A journey through Switzerland is more than a vacation — it’s an immersion into dramatic alpine peaks, crystal-clear lakes, and storybook towns.</p>
                <p>At Go Swiss Tours, we design thoughtfully planned Switzerland itineraries featuring scenic mountain drives, curated stays, and seamless travel arrangements. Every tour is crafted to showcase the very best of Switzerland — so you can enjoy the views, the moments, and the magic without the planning stress.</p>
            </div>
            <button type="button" class="btn-pill mt-8" @click="$store.modal.show()">Get Quote Now! <x-icon name="arrow-right" class="size-4"/></button>
        </div>
    </div>
</section>

{{-- 4. SIGNATURE VACATION: the three ways to travel --}}
<section class="saltire saltire-left-only bg-white py-16 lg:py-24" aria-labelledby="sig-title">
    <div class="container-x max-w-[1438px]">
        <div class="mx-auto max-w-3xl text-center">
            <p class="gst-eyebrow justify-center"><span class="dot"></span>Experience the Alps in Style</p>
            <h2 id="sig-title" class="gst-h2 mt-4">The Perfect Way to <span class="gst-accent">Explore Switzerland</span></h2>
            <p class="mt-5 text-[0.95rem] leading-relaxed text-ink-soft">At <span class="text-ink">Go Swiss Tours</span>, we offer three exceptional ways to experience Switzerland — from iconic rail journeys to effortless road travel — designed to match your travel style.</p>
        </div>
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-auto md:grid md:max-w-none md:grid-cols-4 md:overflow-visible md:px-0">
            @foreach($tourOrder as $slug)
                @php $t = $typesBySlug[$slug] ?? null; @endphp
                @continue(! $t)
                <article class="flex w-[85%] shrink-0 snap-center flex-col bg-[#0f2230] text-white shadow-xl md:w-auto">
                    <div class="relative h-56 overflow-hidden xl:h-[17rem]">
                        @if($m = $media($cardImg[$slug]))<x-picture :path="$m->path" sizes="(min-width: 1280px) 22rem, (min-width: 768px) 33vw, 100vw" class="h-full w-full object-cover"/>@endif
                        <span class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#0f2230] to-transparent"></span>
                        <div class="absolute inset-x-5 bottom-4 flex items-center gap-3">
                            <x-icon :name="$cardIcons[$slug]" class="size-8 shrink-0"/>
                            <span><span class="block text-xl font-bold leading-tight">{{ $t->name }}</span></span>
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
<x-discount-band id="org-title" class="hidden md:block" title="Special Offers for" accent="All Travelers"
    modal-title="Get Offer Now" prefill="I'd like to claim the special offer on 2026 Switzerland tours.">
    Save up to <strong>$1,000</strong> on select 2026 Switzerland tours. Reserve by March 20th and secure your alpine escape — iconic rail journeys and unforgettable views await.
</x-discount-band>

{{-- 6-8. PACKAGE CAROUSELS per tour type --}}
@foreach($rows as $n => [$slug, $eyebrow, $label])
    @php $list = $byType[$slug] ?? collect(); $type = $typesBySlug[$slug] ?? null; @endphp
    @continue($list->isEmpty())
    <section class="{{ $n % 2 === 1 ? 'bg-white' : 'bg-brand-sky-light' }} py-16 lg:py-20" aria-labelledby="row-{{ $slug }}">
        <div class="container-x">
            <div class="mobile-center flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="gst-eyebrow"><span class="dot"></span>{{ $eyebrow }}</p>
                    <h2 id="row-{{ $slug }}" class="gst-h2 mt-3">{{ $label }}</h2>
                </div>
                <dl class="flex gap-10 text-center">
                    @foreach([[$list->count(), 'Itineraries', '']] as [$v, $l, $suf])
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
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(180deg,rgb(15 34 48/0.62),rgb(15 34 48/0.48)_50%,rgb(15 34 48/0.62))]" aria-hidden="true"></div>
    <div class="container-x max-w-5xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>Embark on Your Next Adventure</p>
        <h2 id="adv-title" class="mt-4 text-3xl font-extrabold sm:text-5xl">Embark on Your Next Adventure<span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">Book Your Dream Tour Today!</span></span></h2>
        <dl class="mx-auto mt-12 grid max-w-5xl grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
            @foreach([[120, 'pin', 'Swiss Locations'], [89, 'car', 'Personalized Tours'], [15, 'user', 'Personal Advisors'], [7, 'clock', 'Days Support']] as [$v, $ic, $l])
                <div class="flex flex-col-reverse items-center rounded-md border border-white/30 bg-white/[0.06] px-4 py-7 sm:py-8">
                    <dt class="mt-2 inline-flex items-center gap-1.5 text-[0.7rem] font-medium uppercase sm:text-[0.8rem]"><x-icon :name="$ic" class="size-3.5"/>{{ $l }}</dt>
                    <dd class="text-5xl font-extrabold sm:text-6xl"><span data-count-to="{{ $v }}">{{ $v }}</span></dd>
                </div>
            @endforeach
        </dl>
        <button type="button" class="btn btn-primary btn-lg mt-14" @click="$store.modal.show()">Get Quote Now!</button>
    </div>
</section>

{{-- 10. WHY CHOOSE GO SWISS TOURS --}}
<section class="relative z-[1] overflow-x-clip bg-white py-16 lg:py-24" aria-labelledby="conf-title">
    <div class="container-x max-w-6xl">
        <div class="mx-auto max-w-3xl text-center">
            <p class="gst-eyebrow justify-center"><span class="dot"></span>The Ultimate Swiss Travel Experience</p>
            <h2 id="conf-title" class="gst-h2 mt-4">Why Choose <span class="gst-accent">Go Swiss Tours?</span></h2>
        </div>
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-4 md:gap-5 md:overflow-visible md:px-0 md:pb-0">
            @foreach([['pin', 'Curated Swiss Journeys', 'Carefully planned itineraries featuring Switzerland’s iconic cities, alpine views, and lakeside towns.', 'blue'],
                      ['user', 'Local Expertise', 'Switzerland travel specialists sharing insider tips and trusted local recommendations.', 'red'],
                      ['heart', 'Tailored to Your Style', 'Choose self-drive freedom, chauffeur comfort, or coach ease — built around your pace.', 'red'],
                      ['shield', 'Seamless Travel', 'From routes and timings to accommodations and logistics, every detail is handled.', 'blue']] as [$ic, $t, $s, $c])
                <div class="w-[72%] shrink-0 snap-center rounded border border-gray-100 bg-white p-[1.55rem] shadow-[0_0_10px_rgb(15 34 48/0.08)] md:w-auto">
                    <span class="grid size-[3.375rem] place-items-center rounded-full {{ $c === 'red' ? 'bg-brand-red/10 text-brand-red' : 'bg-brand-sky text-brand-blue' }}"><x-icon :name="$ic" class="size-7"/></span>
                    <h3 class="mt-5 text-lg font-bold tracking-[-0.015em]">{{ $t }}</h3>
                    <p class="mt-4 text-[0.9375rem] leading-[1.65] text-ink-soft">{{ $s }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. REVIEWS: dark gradient, Google rating badge, review cards --}}
@if($testimonials->isNotEmpty())
<section class="bg-[radial-gradient(at_12%_8%,rgb(61 113 150/0.35),transparent_55%),radial-gradient(at_88%_92%,rgb(178 86 64/0.18),transparent_55%),linear-gradient(#0f2230,#0a1722)] py-16 text-white lg:py-24" aria-labelledby="reviews-title">
    <div class="container-x">
        <div class="mobile-center flex flex-wrap items-end justify-between gap-8">
            <div class="max-w-xl">
                <p class="gst-eyebrow on-dark"><span class="dot"></span>Testimonials</p>
                <h2 id="reviews-title" class="gst-h2 mt-3 !text-white">What Travelers Are Saying <span class="gst-accent on-dark">About Our Tours</span></h2>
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
        <p class="gst-eyebrow justify-center"><span class="dot"></span>Journey Highlights</p>
        <h2 id="places-title" class="gst-h2 mt-4">The Essence of <span class="gst-accent">Switzerland</span></h2>
        <p class="mx-auto mt-4 max-w-2xl text-[0.95rem] text-ink-soft">Step into the beauty of Switzerland through our gallery. Each image captures alpine peaks, crystal-clear lakes, charming towns, and the unforgettable moments that make Switzerland truly special.</p>
    </div>
    @include('partials.gst.marquee', ['items' => collect($places)->map(fn ($p) => [$media($p[0])?->path, $p[1]])->all()])
</section>

{{-- 13. TRAVEL MADE EASY --}}
<section class="bg-[radial-gradient(at_12%_8%,rgb(61 113 150/0.32),transparent_55%),radial-gradient(at_88%_92%,rgb(178 86 64/0.16),transparent_55%),linear-gradient(#0f2230,#0a1722)] py-16 text-center text-white lg:py-24" aria-labelledby="how-title">
    <div class="container-x max-w-6xl">
        <p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>Travel Made Easy</p>
        <h2 id="how-title" class="gst-h2 mt-4 !text-white">Stress-Free Payments with <span class="gst-accent on-dark">Our Simple Online Booking System</span></h2>
        <p class="mx-auto mt-4 max-w-3xl font-semibold">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
        <ol data-carousel="md" data-carousel-light class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:mt-14 md:grid md:grid-cols-4 md:gap-5 md:overflow-visible md:px-0">
            @foreach([['user', 'No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.'],
                      ['shield', 'Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.'],
                      ['calendar', 'Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.'],
                      ['star', 'Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.']] as $n => [$ic, $t, $s])
                <li class="w-[85%] shrink-0 snap-center rounded-lg border border-white/10 bg-[radial-gradient(circle,transparent_20%,#203646_100%)] px-6 py-10 md:w-auto">
                    <span class="mx-auto grid size-12 place-items-center rounded-full border {{ $n % 2 ? 'border-brand-red text-brand-red' : 'border-brand-blue text-[#7cc0ea]' }}"><x-icon :name="$ic" class="size-5"/></span>
                    <h3 class="mt-5 text-xl font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-[0.85rem] leading-relaxed text-white/80">{{ $s }}</p>
                </li>
            @endforeach
        </ol>
        <button type="button" class="btn-pill mt-12" @click="$store.modal.show()">Request your custom quote today <x-icon name="arrow-right" class="size-4"/></button>
        <p class="mt-4 text-[0.8rem] text-white/80">Request your custom quote today and start planning your dream trip!</p>
    </div>
</section>

{{-- 14. PARTNERS --}}
@include('partials.sections.partners')

{{-- 15. OUR ARTICLES --}}
@if($posts->isNotEmpty())
<section class="bg-white py-16 lg:py-24" aria-labelledby="articles-title">
    <div class="container-x">
        <div class="text-center">
            <p class="gst-eyebrow justify-center"><span class="dot"></span>Travel Guide</p>
            <h2 id="articles-title" class="gst-h2 mt-4">Our <span class="gst-accent">Articles</span></h2>
        </div>
        <div data-carousel="md" class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($posts->take(3) as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="block w-[85%] shrink-0 snap-center md:w-auto">
                    <span class="block text-[0.7rem] font-bold uppercase tracking-wide text-brand-red">{{ $post->category }} · {{ $post->published_at?->format('F j, Y') }}</span>
                    <span class="mt-2 block text-lg font-bold leading-snug">{{ $post->title }}</span>
                    <span class="mt-3 inline-flex items-center gap-1.5 text-[0.8rem] font-bold">Read More <x-icon name="arrow-right" class="size-3.5"/></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
@section('flush_footer', '1')
