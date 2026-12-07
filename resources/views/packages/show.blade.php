{{-- Package page, laid out like goswisstours.com/package/*: photo hero with the package title and the survey, cream band
     (duration, price, people going), "Package Itinerary" + description, tabs (Itinerary Details timeline with one photo per day,
     Tour Highlights, Overnights, Package Includes), "Enquire Now" form on navy, then the shared lower sections. --}}
@extends('layouts.app')
@section('light_header', '1')

@php
    $hero = \App\Models\Media::forPath($package->coverPath()) ?? \App\Models\Media::byStem('gst-hero');
    $route = collect($package->overnights ?? [])->pluck('place')->filter()->unique()->implode(', ');
    $highlights = $package->highlightItems();
    $tabs = array_filter([
        'itinerary' => $package->itinerary ? 'Itinerary Details' : null,
        'highlights' => $highlights ? 'Tour Highlights' : null,
        'overnights' => $package->overnights ? 'Overnights' : null,
        'includes' => $package->inclusions ? 'Package Includes' : null,
    ]);
    $bold = fn (string $p) => preg_replace('/^(Drive|Overnight|Travel|Train|Rail|Transfer|Coach|Meals?)\s*:/u', '<strong>$1</strong>:', e($p));
@endphp

@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- HERO --}}
<section class="relative isolate overflow-hidden pb-10 pt-10 text-center text-white sm:pb-14 sm:pt-16" aria-labelledby="hero-title">
    @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/40" aria-hidden="true"></div>
    <div class="container-x max-w-4xl">
        <x-icon name="pin" class="mx-auto size-9 text-brand-red"/>
        <h1 id="hero-title" class="mt-3 text-[1.6rem] font-bold leading-[1.1] tracking-normal sm:text-[2.8125rem] sm:leading-none">{{ $package->title }}</h1>
        @if($route)<p class="mt-3 text-[0.85rem] tracking-[.03em]">{{ $route }}</p>@endif
        <div class="mx-auto mt-5 max-w-[34rem] text-left"><x-hero-survey/></div>
        <ul class="mt-6 flex flex-wrap justify-center gap-3 text-left text-[0.62rem] font-bold leading-tight">
            @foreach([['users', 'Trusted by 10,000+', 'Luxury Travelers'], ['star', 'Rated 4.8/5 on Google', '& Trip Advisor'], ['sparkle', 'Tailored Adventure', 'for Over 10 Years']] as [$ic, $a, $b])
                <li class="inline-flex items-center gap-2 rounded border border-white/40 bg-white/15 px-3 py-1.5 backdrop-blur-sm"><x-icon :name="$ic" class="size-4 text-brand-gold"/><span>{{ $a }}<br>{{ $b }}</span></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- DURATION / PRICE / PEOPLE GOING --}}
<section class="bg-[#f3ece2]" aria-label="Trip facts">
    <dl class="container-x grid max-w-5xl gap-6 py-8 text-center sm:grid-cols-3">
        <div><x-icon name="clock" class="mx-auto size-9 text-brand-navy" style="stroke-width:1.3"/><dt class="mt-2 font-display text-[1.25rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[1.5rem]">Duration</dt>
            <dd class="mt-1 text-[1.5rem] font-bold leading-[1.5] text-brand-red sm:text-[2rem]">{{ $package->nights + 1 }} Days / {{ $package->nights }} Nights</dd></div>
        <div><x-icon name="tag" class="mx-auto size-9 text-brand-navy" style="stroke-width:1.3"/><dt class="mt-2 font-display text-[1.25rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[1.5rem]">Price</dt>
            <dd class="mt-1 text-[1.5rem] font-bold leading-[1.5] text-brand-red sm:text-[2rem]">@if($package->price_from)${{ number_format($package->price_from) }}@else Get a quote @endif</dd></div>
        <div><x-icon name="users" class="mx-auto size-9 text-brand-navy" style="stroke-width:1.3"/><dt class="mt-2 font-display text-[1.25rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[1.5rem]">People Going</dt>
            <dd class="mt-1 text-[1.5rem] font-bold leading-[1.5] text-brand-red sm:text-[2rem]">@if($package->booked_month){{ $package->booked_month }}+ Booked @else Small groups @endif</dd></div>
    </dl>
</section>

{{-- PACKAGE ITINERARY --}}
<section class="bg-white py-14 lg:py-20" aria-labelledby="itinerary-title">
    <div class="container-x">
        <div class="mx-auto max-w-3xl text-center">
            <p class="font-[family-name:var(--font-ui)] text-[1.5rem] font-light uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[1.875rem]">Package</p>
            <h2 id="itinerary-title" class="font-display text-[2rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[3rem]">Itinerary</h2>
            <div class="mt-3 space-y-3 text-[1.125rem] leading-[1.6] text-ink">{!! $package->description !!}</div>
            @if($package->is_sample)<p class="mt-6 border-2 border-brand-gold bg-brand-sky-light p-4 font-bold">SAMPLE package: itinerary, inclusions and pricing are placeholders and will be replaced.</p>@endif
        </div>

        @if($tabs)
            <div class="mt-12" x-data="{ tab: '{{ array_key_first($tabs) }}' }">
                <div class="grid gap-1.5 sm:grid-flow-col" role="tablist" aria-label="Trip details">
                    @foreach($tabs as $key => $label)
                        <button type="button" role="tab" class="relative px-4 py-3 font-[family-name:var(--font-nav)] text-[0.875rem] font-normal text-white sm:text-[1rem]" @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-brand-red after:absolute after:left-1/2 after:top-full after:-translate-x-1/2 after:border-x-[10px] after:border-t-[10px] after:border-x-transparent after:border-t-brand-red' : 'bg-brand-navy'"
                                :aria-selected="tab === '{{ $key }}'">{{ $label }}</button>
                    @endforeach
                </div>

                @if($package->itinerary)
                    <div x-show="tab === 'itinerary'" class="mt-10">
                        <h3 class="text-[1.6rem] tracking-[.06em] text-brand-navy sm:text-[2rem]">Itinerary Details</h3>
                        <ol class="relative mt-8 space-y-6 sm:ml-[3.75rem] sm:border-l-2 sm:border-brand-navy">
                            @foreach($package->itinerary as $day)
                                @php $dt = trim(preg_replace('/^day\s*\d+\s*[:\-–]?\s*/i', '', $day['title'] ?? '')); $img = $day['images'][0] ?? null; @endphp
                                <li class="relative grid gap-5 sm:pl-10 md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
                                    <span class="text-[0.8rem] font-medium uppercase text-brand-navy sm:absolute sm:-left-[3.75rem] sm:top-6 sm:flex sm:w-[5.5rem] sm:items-center sm:gap-2 sm:after:h-px sm:after:flex-1 sm:after:bg-brand-red">Day {{ $loop->iteration }}</span>
                                    <div class="aspect-[16/10] overflow-hidden bg-brand-sky-light">@if($img)<x-picture :path="$img" sizes="(min-width: 768px) 34rem, 100vw" class="h-full w-full object-cover"/>@endif</div>
                                    <div>
                                        <h4 class="font-sans text-[1.25rem] uppercase leading-[1.2] tracking-normal text-brand-navy sm:text-[1.5625rem]">{{ $dt }}</h4>
                                        <div class="mt-3 space-y-2.5 text-[1rem] leading-[1.5] text-ink">
                                            @foreach(preg_split('/\R+/', trim((string) ($day['body'] ?? ''))) as $para)@if(trim($para) !== '')<p>{!! $bold(trim($para)) !!}</p>@endif @endforeach
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
                @if($highlights)
                    <div x-show="tab === 'highlights'" x-cloak class="mt-10">
                        <h3 class="text-[1.6rem] tracking-[.06em] text-brand-navy sm:text-[2rem]">Tour Highlights</h3>
                        <ul class="mt-6 grid gap-4 sm:grid-cols-2">@foreach($highlights as $h)<li class="flex gap-3 text-[0.9rem]"><x-icon name="check" class="mt-1 size-4 shrink-0 text-brand-red"/><span><strong class="font-bold">{{ $h['title'] }}</strong>@if($h['text']) <span class="text-ink-soft">{{ $h['text'] }}</span>@endif</span></li>@endforeach</ul>
                    </div>
                @endif
                @if($package->overnights)
                    <div x-show="tab === 'overnights'" x-cloak class="mt-10">
                        <h3 class="text-[1.6rem] tracking-[.06em] text-brand-navy sm:text-[2rem]">Overnights</h3>
                        <ul class="mt-6 grid gap-3 sm:grid-cols-2">@foreach($package->overnights as $o)<li class="flex gap-3 text-[0.9rem]"><x-icon name="home" class="mt-0.5 size-4 shrink-0 text-brand-red"/>{{ $o['place'] ?? '' }}@if(! empty($o['nights'])) – {{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('Night', $o['nights']) }}@endif</li>@endforeach</ul>
                    </div>
                @endif
                @if($package->inclusions)
                    <div x-show="tab === 'includes'" x-cloak class="mt-10">
                        <h3 class="text-[1.6rem] tracking-[.06em] text-brand-navy sm:text-[2rem]">Package Includes</h3>
                        <ul class="mt-6 grid gap-3 sm:grid-cols-2">@foreach($package->inclusions as $i)<li class="flex gap-3 text-[0.9rem]"><x-icon name="check" class="mt-1 size-4 shrink-0 text-brand-red"/>{{ $i }}</li>@endforeach</ul>
                        @if($package->exclusions)
                            <h4 class="mt-8 text-[1.2rem] tracking-[.05em]">Not included</h4>
                            <ul class="mt-3 list-disc space-y-1.5 pl-6 text-[0.9rem]">@foreach($package->exclusions as $i)<li>{{ $i }}</li>@endforeach</ul>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        @if($package->faqs->isNotEmpty())
            <section class="mx-auto mt-14 max-w-3xl" aria-labelledby="pfaq">
                <h2 id="pfaq" class="text-[1.6rem] tracking-[.06em]">Questions about this trip</h2>
                <div class="mt-4 space-y-3">@foreach($package->faqs as $f)<x-faq-item :question="$f->question">{{ $f->answer }}</x-faq-item>@endforeach</div>
            </section>
        @endif
    </div>
</section>

{{-- ENQUIRE NOW --}}
<section class="bg-brand-navy py-14 lg:py-20" aria-labelledby="enquire-title" id="package-quote">
    <div class="container-x">
        <div class="mx-auto bg-white px-5 py-10 sm:px-10 lg:py-14">
            <div class="mx-auto max-w-xl">
                <h2 id="enquire-title" class="text-center font-display text-[1.9rem] font-medium uppercase leading-[1.4] tracking-[1px] text-brand-navy sm:text-[3rem]">Enquire Now</h2>
                <p class="mt-1 text-center text-[1.125rem] leading-[1.55]">Check availability and start your booking...</p>
                @if($package->price_from)<p class="mt-2 text-center text-[0.85rem] text-ink-soft">@if($package->hasSale())<s>{{ $package->wasLabel() }}</s> · @endif{{ $package->priceLabel() }}</p>@endif
                <div class="mt-6"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$package" :extras="true" submit-label="Submit Enquiry"/></div>
                <button type="button" class="btn btn-outline mt-4 w-full"
                    @click="$store.modal.show({form:'package_question', packageId: {{ $package->id }}, title:'Ask us a question', subtitle: @js($package->title)})">Ask Us a Question</button>
            </div>
        </div>
    </div>
</section>

@include('partials.gst.site-bottom', ['reviewsLight' => true])
@endsection
@section('flush_footer', '1')
