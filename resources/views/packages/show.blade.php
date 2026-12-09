{{-- Package page, laid out like goswisstours.com/package/* (measured 2026-12-08, 1290px content width):
     700px photo hero (pin icon, Gilda 45px title, the package tagline, large survey card, three glass badges), cream facts band
     (duration / price / people going with the source's line icons and dashed dividers), "Package Itinerary" + description,
     five tabs: Itinerary Details (timeline, one photo per day), Tour Highlights (per-day accordion: ticked points + two photos),
     Overnights ("Accommodations" lines + note), Package Includes (groups with a heading) and Map (route map image; tab hidden
     when the package has none), "Enquire Now" form on navy, the shared lower sections (the "Consult with our Travel
     Specialists" bar is `partials/sticky-cta`, on every page). Tab data: Admin > Packages (copied by `source:import`). --}}
@extends('layouts.app')
@section('light_header', '1')

@php
    $hero = \App\Models\Media::forPath($package->coverPath()) ?? \App\Models\Media::byStem('gst-hero');
    $route = collect($package->overnights ?? [])->pluck('place')->filter()->unique()->implode(', ');
    $days = $package->day_highlights ?: [];
    $oldHighlights = $days ? [] : $package->highlightItems();
    $groups = $package->inclusion_groups ?: ($package->inclusions ? [['heading' => '', 'items' => $package->inclusions]] : []);
    $accommodations = $package->accommodations ?: collect($package->overnights ?? [])->map(fn ($o) => trim(($o['nights'] ?? '').' '.\Illuminate\Support\Str::plural('night', (int) ($o['nights'] ?? 1)).' in '.($o['place'] ?? '')))->all();
    $map = $package->map_image ? \App\Models\Media::forPath($package->map_image) : null;
    $tabs = array_filter([
        'itinerary' => $package->itinerary ? 'Itinerary Details' : null,
        'highlights' => ($days || $oldHighlights) ? 'Tour Highlights' : null,
        'overnights' => $accommodations ? 'Overnights' : null,
        'includes' => $groups ? 'Package Includes' : null,
        'map' => $map ? 'Map' : null,
    ]);
    // the accommodation note was appended to the description by older imports; it now shows in the Overnights tab
    $description = $package->accommodation_note
        ? str_replace('<p>'.e($package->accommodation_note).'</p>', '', (string) $package->description)
        : (string) $package->description;
    $bold = fn (string $p) => preg_replace('/^(Drive|Overnight|Travel|Train|Rail|Transfer|Coach|Meals?)\s*:/u', '<strong>$1</strong>:', e($p));
    $tick = '<svg viewBox="0 0 20 20" class="mt-[0.3em] size-[19px] shrink-0" aria-hidden="true"><rect width="20" height="20" rx="3" fill="#2f4256"/><path d="m5 10.5 3.2 3.2L15.5 6.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
@endphp

@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="(max-width: 639px) 50vw, 100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- HERO, as on the source: pin icon, Gilda 45px bold title, Lato 17px tagline, the large survey card (680px), three glass badges --}}
<section class="relative isolate overflow-hidden pb-[45px] pt-[45px] text-center text-white sm:pb-[90px] sm:pt-[90px] lg:min-h-[700px]" aria-labelledby="hero-title">
    @if($hero)<x-picture :path="$hero->path" priority hires sizes="(max-width: 639px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/40" aria-hidden="true"></div>
    <div class="container-x">
        <img src="{{ asset('images/site/pkg-pin.png') }}" alt="" width="50" height="50" class="mx-auto size-[30px] sm:size-[50px]">
        <h1 id="hero-title" class="mx-auto mt-5 max-w-[60rem] text-[1.75rem] font-bold leading-[1.2] tracking-normal max-sm:[text-wrap:wrap] sm:text-[2.8125rem] sm:leading-none">{{ $package->title }}</h1>
        @if($package->tagline || $route)<p class="mx-auto mt-5 max-w-[44rem] text-[1rem] leading-[1.8] sm:text-[1.0625rem] sm:leading-[1.7]">{{ $package->tagline ?: $route }}</p>@endif
        <div class="mx-auto mt-[30px] max-w-[42.5rem] text-left sm:mt-6"><x-hero-survey :large="true" pkg-mobile/></div>
        <ul class="mx-auto mt-[53px] grid max-w-[280px] gap-[15px] text-left sm:mt-5 sm:max-w-[42.5rem] sm:grid-cols-3">
            @foreach([['pkg-badge-travelers.png', 44, 'Trusted by <span class="text-[#fec42d]">10,000+</span>', 'Luxury Travelers'],
                      ['pkg-badge-rated.png', 22, 'Rated <span class="text-[#fec42d]">4.9/5</span> on Google', '& Trip Advisor'],
                      ['pkg-badge-years.png', 22, 'Tailored Adventure', 'for Over <span class="text-[#fec42d]">10 Years</span>']] as [$img, $w, $a, $b])
                <li class="flex items-center gap-2 rounded-[7px] border border-white/60 bg-white/20 p-[7px] pl-[42px] backdrop-blur-sm sm:gap-4 sm:pl-4">
                    <span class="flex w-[44px] shrink-0 justify-center sm:w-auto"><img src="{{ asset('images/site/'.$img) }}" alt="" width="{{ $w }}" height="22" class="shrink-0"></span>
                    <span class="font-[family-name:var(--font-nav)] text-[0.6875rem] font-semibold leading-[1.3] tracking-[1px]">{!! $a !!}<br>{!! $b !!}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- DURATION / PRICE / PEOPLE GOING: 64px line icons, Gilda 24px labels, Lato 32px bold red values, dashed dividers --}}
<section class="bg-[#f2ebe2] max-sm:pb-[35px]" aria-label="Trip facts">
    <dl data-carousel="sm" x-data x-init="if (innerWidth < 640) $nextTick(() => $el.scrollTo({left: $el.children[2]?.offsetLeft || 0}))" class="container-x relative grid max-w-[calc(1290px+3rem)] gap-8 py-8 text-center max-sm:flex max-sm:snap-x max-sm:snap-mandatory max-sm:gap-0 max-sm:overflow-x-auto max-sm:px-0 max-sm:pb-[5px] max-sm:pt-9 max-sm:[scrollbar-width:none] sm:grid-cols-[1fr_auto_1fr_auto_1fr] sm:gap-0 sm:py-[25px]">
        @foreach([['pkg-duration.webp', 'Duration', ($package->nights + 1).' Days / '.$package->nights.' Nights'],
                  ['pkg-price.webp', 'Price', $package->price_from ? '$'.number_format($package->price_from) : 'Get a quote'],
                  ['pkg-people.webp', 'People Going', $package->booked_month ? $package->booked_month.'+ Booked' : 'Small groups']] as $n => [$icon, $label, $value])
            @if($n)<div class="hidden h-[155px] w-[101px] self-center bg-contain bg-center bg-no-repeat sm:block" style="background-image:url('{{ asset('images/site/pkg-separator.png') }}')" aria-hidden="true"></div>@endif
            <div class="flex flex-col items-center max-sm:w-full max-sm:shrink-0 max-sm:snap-center">
                <dt class="flex flex-col items-center font-display text-[1.25rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy max-sm:font-[family-name:var(--font-nav)] max-sm:text-[1.125rem] max-sm:leading-[1.2] sm:text-[1.5rem]"><img src="{{ asset('images/site/'.$icon) }}" alt="" width="64" height="64" class="size-14 sm:size-16"><span class="mt-[18px] sm:mt-[19px]">{{ $label }}</span></dt>
                <dd class="text-[1.5rem] font-bold leading-[1.5] text-brand-red sm:text-[2rem]">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</section>

{{-- PACKAGE ITINERARY + TABS --}}
<section class="bg-white pb-[10px] pt-8 sm:pb-14 sm:pt-12 lg:pb-[90px] lg:pt-[60px]" aria-labelledby="itinerary-title">
    <div class="container-x max-w-[calc(1290px+3rem)]">
        <div class="mx-auto max-w-[60.5rem] text-center [&_p]:max-sm:mx-auto [&_p]:max-sm:max-w-[270px]">
            <p class="font-[family-name:var(--font-ui)] text-[1.25rem] font-light uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[1.875rem]">Package</p>
            <h2 id="itinerary-title" class="font-display text-[2rem] font-medium uppercase leading-[1.2] tracking-[1px] text-brand-navy sm:text-[3rem]">Itinerary</h2>
            @if($package->route)
                {{-- rail packages (as on the source): a short subtitle and the route, places with a pin icon between blue arrows --}}
                <p class="mt-1 mb-[14px] text-[1rem] leading-[29px] text-brand-navy max-sm:mb-[19px] max-sm:mt-0 sm:text-[1.125rem]">{{ $package->route_title ?: strip_tags($description) }}</p>
                <p class="text-[1rem] leading-[29px] text-brand-navy sm:text-[1.125rem]" aria-label="Route: {{ implode(', ', $package->route) }}">
                    @foreach($package->route as $place)
                        <span class="sm:whitespace-nowrap"><img src="/images/site/pkg-route-pin.svg" alt="" width="12" height="16" class="mr-[5px] inline-block align-[-2px]">{{ $place }}@unless($loop->last)<img src="/images/site/pkg-route-arrow.svg" alt="" width="22" height="15" class="ml-px inline-block align-[-1px]">@endunless</span>
                    @endforeach
                </p>
            @else
                <div class="mt-3 space-y-3 text-[1rem] leading-[29px] max-sm:mt-0 sm:text-[1.0625rem] sm:leading-[1.6] text-brand-navy sm:text-[1.125rem]">{!! $description !!}</div>
            @endif
            @if($package->is_sample)<p class="mt-6 border-2 border-brand-gold bg-brand-sky-light p-4 font-bold">SAMPLE package: itinerary, inclusions and pricing are placeholders and will be replaced.</p>@endif
        </div>

        @if($tabs)
            <div class="mt-[65px] max-lg:-mb-[25px] sm:mt-12 lg:mt-20" x-data="{ tab: '{{ array_key_first($tabs) }}' }">
                {{-- tabs as on the source: navy, the open one red with a small arrow under it, uppercase Inter 16px, 54px tall, 5px gaps --}}
                <div class="hidden flex-wrap gap-[5px] lg:flex" role="tablist" aria-label="Trip details">
                    @foreach($tabs as $key => $label)
                        <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" class="relative min-h-[54px] flex-auto px-6 font-[family-name:var(--font-nav)] text-[0.875rem] font-normal uppercase text-white transition-colors sm:text-[1rem]" @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-brand-red after:absolute after:left-1/2 after:top-full after:-translate-x-1/2 after:border-x-[16px] after:border-t-[16px] after:border-x-transparent after:border-t-brand-red' : 'bg-brand-navy hover:bg-[#2c3767]'"
                                :aria-selected="tab === '{{ $key }}'">{{ $label }}</button>
                    @endforeach
                </div>

                @if($package->itinerary)
                    {{-- ITINERARY DETAILS: vertical navy line, "DAY N" + red tick, 590px photo, Inter title and text --}}
                    @include('packages.partials.mbar', ['key' => 'itinerary', 'label' => $tabs['itinerary']])
                    <div x-show="tab === 'itinerary'" id="panel-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" class="mt-[60px] max-lg:mb-[85px] lg:mt-[70px]">
                        <h3 class="text-[1.5rem] font-normal tracking-[1px] text-brand-navy max-sm:pl-[27px] sm:text-[2.5rem]">Itinerary Details</h3>
                        <ol class="relative mt-5 space-y-[22px] max-sm:space-y-[30px] max-sm:pb-3 max-sm:pt-5 max-sm:before:absolute max-sm:before:bottom-0 max-sm:before:left-[70px] max-sm:before:top-0 max-sm:before:w-[3px] max-sm:before:bg-brand-navy sm:mt-8 sm:space-y-[22px] lg:mt-[50px] lg:before:absolute lg:before:bottom-0 lg:before:left-[93px] lg:before:top-0 lg:before:w-[3px] lg:before:bg-brand-navy">
                            @foreach($package->itinerary as $day)
                                @php $dt = trim(preg_replace('/^day\s*\d+\s*[:\-–]?\s*/i', '', $day['title'] ?? '')); $img = $day['images'][0] ?? null; @endphp
                                <li class="relative grid gap-5 max-sm:grid-cols-[91px_minmax(0,1fr)] max-sm:gap-0 lg:grid-cols-[150px_590px_minmax(0,1fr)] lg:gap-0">
                                    <span class="font-[family-name:var(--font-nav)] text-[1rem] font-medium uppercase text-[#333] max-sm:col-start-1 max-sm:row-start-1 max-sm:mt-[7px] max-sm:flex max-sm:items-center max-sm:gap-[11px] max-sm:self-start max-sm:pl-4 max-sm:text-[0.75rem] max-sm:normal-case max-sm:after:h-[2px] max-sm:after:w-7 max-sm:after:bg-brand-red lg:mt-[50px] lg:flex lg:self-start lg:items-center lg:gap-2.5 lg:pl-2.5 lg:text-[1.125rem] lg:after:mr-2.5 lg:after:h-[2px] lg:after:flex-1 lg:after:bg-brand-red">Day {{ $loop->iteration }}</span>
                                    <div class="aspect-[590/368] overflow-hidden bg-brand-sky-light max-sm:col-start-2 max-sm:row-start-1 max-sm:mr-1 max-sm:aspect-[265/200]">@if($img)<x-picture :path="$img" sizes="(min-width: 1024px) 590px, 100vw" class="h-full w-full object-cover"/>@endif</div>
                                    <div class="max-sm:col-start-2 max-sm:mr-1 max-sm:pt-[35px] lg:pl-8 lg:pr-12 lg:pt-2.5">
                                        <h4 class="font-[family-name:var(--font-nav)] text-[1.25rem] font-normal uppercase leading-[1.2] tracking-normal text-ink max-sm:text-[1.375rem] max-sm:leading-[30px] sm:text-[1.5625rem]">{{ $dt }}</h4>
                                        <div class="mt-4 space-y-3.5 font-[family-name:var(--font-nav)] text-[1rem] font-normal leading-[1.5] text-[#333] max-sm:mt-[21px] max-sm:space-y-[15px] max-sm:after:block max-sm:after:h-[2px] max-sm:after:w-[132px] max-sm:after:bg-brand-red max-sm:after:content-[''] max-sm:after:!mt-[25px]">
                                            @foreach(preg_split('/\R+/', trim((string) ($day['body'] ?? ''))) as $para)@if(trim($para) !== '')<p>{!! $bold(trim($para)) !!}</p>@endif @endforeach
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if($days || $oldHighlights)
                    {{-- TOUR HIGHLIGHTS: per-day accordion (first day open) on a navy timeline with dots, ticked points left, two photos right --}}
                    @include('packages.partials.mbar', ['key' => 'highlights', 'label' => $tabs['highlights']])
                    <div x-show="tab === 'highlights'" x-cloak id="panel-highlights" role="tabpanel" aria-labelledby="tab-highlights" class="mt-[60px] max-lg:mb-[85px] lg:mt-[70px]">
                        <h3 class="text-[1.75rem] font-normal tracking-[1px] text-brand-navy sm:text-[2.5rem]">Tour Highlights</h3>
                        @if($days)
                            <ol class="relative mt-8 border-b border-[#ccc] before:absolute before:-top-6 before:bottom-0 before:left-[18px] before:w-[3px] before:bg-[#183448] sm:before:left-[26px] lg:mt-[50px]" x-data="{ open: 0 }">
                                @foreach($days as $i => $d)
                                    <li class="relative border-t border-[#ccc] before:absolute before:-top-[9px] before:left-[11px] before:size-[17px] before:rounded-full before:bg-[#183448] sm:before:left-[19px]">
                                        <h4 class="m-0">
                                            <button type="button" class="w-full py-[18px] pl-12 pr-2.5 text-left font-[family-name:var(--font-nav)] text-[1.125rem] font-normal uppercase leading-[1.2] tracking-normal text-brand-navy sm:py-[30px] sm:pl-[70px] sm:text-[1.625rem]"
                                                    @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}" aria-controls="hl-{{ $i }}">{{ $d['title'] ?: 'Tour Highlights' }}</button>
                                        </h4>
                                        <div id="hl-{{ $i }}" x-show="open === {{ $i }}" @if($i) x-cloak @endif class="grid gap-6 pb-8 pl-12 pr-2.5 sm:pl-[70px] lg:grid-cols-[minmax(0,1fr)_490px] lg:gap-[120px] lg:pb-[30px]">
                                            <ul class="space-y-[15px]">
                                                @foreach($d['items'] ?? [] as $item)
                                                    <li class="flex gap-[15px] font-[family-name:var(--font-nav)] text-[1.0625rem] font-light leading-[1.5] text-[#333] sm:text-[1.25rem]">{!! $tick !!}<span>{{ $item }}</span></li>
                                                @endforeach
                                            </ul>
                                            @if(! empty($d['images']))
                                                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-1">
                                                    @foreach(array_slice($d['images'], 0, 2) as $img)
                                                        <div class="h-[200px] overflow-hidden bg-brand-sky-light"><x-picture :path="$img" sizes="(min-width: 1024px) 490px, (min-width: 640px) 45vw, 100vw" class="h-full w-full object-cover"/></div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <ul class="mt-8 grid gap-4 sm:grid-cols-2">@foreach($oldHighlights as $h)<li class="flex gap-[15px] font-[family-name:var(--font-nav)] text-[1.0625rem] font-light leading-[1.5] text-[#333]">{!! $tick !!}<span><strong class="font-semibold">{{ $h['title'] }}</strong>@if($h['text']) {{ $h['text'] }}@endif</span></li>@endforeach</ul>
                        @endif
                    </div>
                @endif

                @if($accommodations)
                    {{-- OVERNIGHTS ("Accommodations" on the source): ticked lines and the upgrade note between two navy rules on the timeline --}}
                    @include('packages.partials.mbar', ['key' => 'overnights', 'label' => $tabs['overnights']])
                    <div x-show="tab === 'overnights'" x-cloak id="panel-overnights" role="tabpanel" aria-labelledby="tab-overnights" class="mt-[60px] max-lg:mb-[85px] lg:mt-[70px]">
                        <h3 class="text-[1.75rem] font-normal tracking-[1px] text-brand-navy sm:text-[2.5rem]">Accommodations</h3>
                        @include('packages.partials.tab-box', ['groups' => [['heading' => '', 'items' => $accommodations]], 'note' => $package->accommodation_note, 'tick' => $tick])
                    </div>
                @endif

                @if($groups)
                    @include('packages.partials.mbar', ['key' => 'includes', 'label' => $tabs['includes']])
                    <div x-show="tab === 'includes'" x-cloak id="panel-includes" role="tabpanel" aria-labelledby="tab-includes" class="mt-[60px] max-lg:mb-[85px] lg:mt-[70px]">
                        <h3 class="text-[1.75rem] font-normal tracking-[1px] text-brand-navy sm:text-[2.5rem]">Package Includes</h3>
                        @include('packages.partials.tab-box', ['groups' => $groups, 'note' => null, 'tick' => $tick])
                        @if($package->exclusions)
                            <h4 class="mt-8 font-[family-name:var(--font-nav)] text-[1.25rem] font-normal tracking-normal text-brand-navy">Not included</h4>
                            <ul class="mt-3 list-disc space-y-1.5 pl-6 text-[1rem]">@foreach($package->exclusions as $i)<li>{{ $i }}</li>@endforeach</ul>
                        @endif
                    </div>
                @endif

                @if($map)
                    {{-- MAP: the package's route map, centred, 765px wide as on the source --}}
                    @include('packages.partials.mbar', ['key' => 'map', 'label' => $tabs['map']])
                    <div x-show="tab === 'map'" x-cloak id="panel-map" role="tabpanel" aria-labelledby="tab-map" class="mt-[60px] max-lg:mb-[85px] lg:mt-[60px]">
                        <h3 class="sr-only">Route map</h3>
                        <x-picture :path="$map->path" :alt="'Route map: '.$package->title" sizes="(min-width: 820px) 765px, 100vw" class="mx-auto h-auto w-full max-w-[765px]"/>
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
<section class="bg-brand-navy py-14 lg:py-[70px]" aria-labelledby="enquire-title" id="package-quote">
    <div class="container-x max-w-[calc(1290px+3rem)]">
        <div class="mx-auto bg-white px-[35px] py-10 sm:px-10 lg:py-[70px] [&_.field-input]:max-sm:rounded-none [&_.field-input]:max-sm:border-[#333]">
            <div class="mx-auto max-w-[42rem]">
                <h2 id="enquire-title" class="text-center font-display text-[1.75rem] font-medium uppercase leading-[1.4] tracking-[1px] text-brand-navy sm:text-[3rem]">Enquire Now</h2>
                <p class="mt-1 text-center text-[1.25rem] leading-[1.55] text-brand-navy sm:text-[1.125rem]">Check availability and start your booking...</p>
                <div class="mt-8"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$package" :extras="true" submit-label="Submit Enquiry"/></div>
                <button type="button" class="btn btn-outline mt-4 w-full"
                    @click="$store.modal.show({form:'package_question', packageId: {{ $package->id }}, title:'Ask us a question', subtitle: @js($package->title)})">Ask Us a Question</button>
            </div>
        </div>
    </div>
</section>

{{-- YOU MIGHT ALSO LIKE: other packages of the same tour type --}}
@if($related->isNotEmpty())
<section class="bg-white py-14 lg:py-[90px]" aria-labelledby="related-title">
    <div class="container-x max-w-[calc(1290px+3rem)]">
        <h2 id="related-title" class="gst-h2 text-center text-brand-navy">You Might Also Like</h2>
        <div data-carousel="md" class="relative mt-10 flex snap-x snap-mandatory gap-[15px] overflow-x-auto [scrollbar-width:none] md:grid md:grid-cols-2 md:gap-[30px] md:overflow-visible lg:grid-cols-3">
            @foreach($related as $rel)<div class="w-[calc(100%-47px)] shrink-0 snap-start md:w-auto"><x-gst-package-card :package="$rel" compact/></div>@endforeach
        </div>
    </div>
</section>
@endif

@php
    $articleCategory = ['self-drive' => 'Self Drive', 'coach-tours' => 'Coach Tours'][$package->tourType?->slug] ?? 'Chauffeur Driven';
@endphp
@include('partials.gst.site-bottom', ['reviewsLight' => true, 'posts' => \App\Models\Post::featuredArticles(3, $articleCategory)])

@endsection
@section('flush_footer', '1')
