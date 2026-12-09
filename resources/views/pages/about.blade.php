{{-- About Us, laid out like goswisstours.com/about-us: page hero with the survey, cream promises band, "Our Story, Your Swiss
     Adventure" (photo + text), "What Sets Us Apart" (three navy cards), "Our Story" (text + photo), Why Choose Go Swiss Tours,
     then the shared lower sections. Text copied from the source page (also kept in Admin > Pages > About for reference). --}}
@extends('layouts.inner', ['afterReviews' => 'partials.gst.embark'])

@php $story = \App\Models\Media::byStem('about-story'); $story2 = \App\Models\Media::byStem('about-story-2'); @endphp

@section('after')
    <h2 class="sr-only">About Go Swiss Tours</h2>
    {{-- PROMISES --}}
    <section class="bg-[#f7f2e6] max-md:pb-5" aria-label="Why travelers book with us">
        <div data-carousel="md" class="container-x flex snap-x snap-mandatory scroll-px-4 gap-4 overflow-x-auto py-7 [scrollbar-width:none] max-md:pb-2 md:grid md:grid-cols-2 md:gap-6 md:overflow-visible lg:grid-cols-4 [&::-webkit-scrollbar]:hidden">
            @foreach([[0, 'Best Value', 'Quality and transparent pricing for all tours.'], [1, 'Trusted Expertise', 'Switzerland travel specialists crafting seamless journeys.'],
                      [2, 'Expert Guides', 'Knowledgeable guides showcasing Switzerland.'], [3, '24/7 Support', 'Dedicated support for your Switzerland journey.']] as [$ic, $t, $s])
                <div class="flex w-[calc(100%-54px)] shrink-0 snap-start items-center gap-4 max-md:justify-center md:w-auto">
                    @include('partials.gst.promise-icon', ['i' => $ic, 'class' => 'size-[30px] shrink-0 md:size-[50px]'])
                    <div class="max-md:max-w-[150px]"><h3 class="font-[family-name:var(--font-ui)] text-[1rem] font-medium md:text-[1.25rem] leading-[1.2] tracking-[.06em]">{{ $t }}</h3><p class="mt-1 font-[family-name:var(--font-nav)] text-[0.8125rem] leading-[1.6] md:text-[0.875rem] tracking-[.02em] text-ink-soft">{{ $s }}</p></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- OUR STORY, YOUR SWISS ADVENTURE --}}
    <section class="bg-[#f8f7f0] py-14 lg:py-20" aria-labelledby="story-title">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="aspect-[6/5] overflow-hidden bg-brand-sky-light">@if($story)<x-picture :path="$story->path" sizes="(min-width: 1024px) 38rem, 100vw" class="h-full w-full object-cover"/>@endif</div>
            <div class="mobile-center">
                <h2 id="story-title" class="gst-h2 max-md:!text-[1.875rem] max-md:!leading-[1.3]">Our Story, Your Swiss Adventure</h2>
                <div class="mt-6 space-y-4 text-[1rem] leading-[1.3] text-ink-soft md:text-[1.125rem] md:leading-[1.5]">
                    <p>At Go Swiss Tours, we specialise in crafting unforgettable journeys across one of the world’s most breathtaking destinations. From the dramatic peaks of the Swiss Alps to crystal-clear lakes and charming historic cities, our tours are designed to immerse you in the true essence of Switzerland.</p>
                    <p>Whether you’re seeking the freedom of a self-drive adventure, the comfort of a private chauffeur, or the ease of a coach tour, we create seamless, flexible travel experiences tailored to you. Our mission is simple: to help travelers experience Switzerland at its finest — without the stress of planning.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- WHAT SETS US APART --}}
    <section class="bg-[#f8f5f0] py-14 lg:py-20" aria-labelledby="apart-title">
        <div class="container-x">
            <h2 id="apart-title" class="gst-h2 text-center max-md:!text-[1.875rem] max-md:!leading-[1.3]">What Sets Us Apart</h2>
            <div data-carousel="md" class="-mx-4 mt-10 flex snap-x snap-mandatory scroll-px-4 gap-4 overflow-x-auto px-4 [scrollbar-width:none] md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0 [&::-webkit-scrollbar]:hidden">
                @foreach([['Custom-Tailored Journeys', 'Switzerland itineraries built around your style — self-drive, chauffeur, or coach.'],
                          ['Stress-Free Travel', 'We handle the details so you can simply enjoy Switzerland.'],
                          ['A Personal Touch', 'Every journey is tailored to your pace and preferences.']] as [$t, $s])
                    <div class="flex min-h-[12rem] w-[calc(100%-54px)] shrink-0 snap-start flex-col items-center justify-center bg-brand-navy px-8 py-10 text-center text-white max-md:px-6 md:w-auto">
                        <h3 class="text-[1.4rem] leading-[1.2] tracking-[.04em] lg:text-[1.625rem]">{{ $t }}</h3>
                        <p class="mt-3 text-[1rem] leading-[1.5] md:text-[1.125rem]">{{ $s }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- OUR STORY --}}
    <section class="bg-white py-14 lg:py-20" aria-labelledby="our-story-title">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="mobile-center">
                <h2 id="our-story-title" class="gst-h2 max-md:!text-[1.5625rem] max-md:!leading-[1.3]">Our Story</h2>
                <div class="mt-6 space-y-4 text-[1rem] leading-[1.3] text-ink-soft md:text-[1.125rem] md:leading-[1.5]">
                    <p>Go Swiss Tours was born from a passion for travel and a deep appreciation for Switzerland’s alpine beauty. What began as sharing insider knowledge has grown into a trusted travel company serving couples, families, and explorers from around the world.</p>
                    <p>Over time, we’ve learned that travelers want the freedom to explore without stress — knowing every detail is expertly arranged. That’s why our tours focus on flexibility, thoughtful planning, and 24/7 support.</p>
                    <p>Today, we’re proud to help travelers experience Switzerland in seamless, memorable, and inspiring ways.</p>
                </div>
            </div>
            <div class="aspect-[6/5] overflow-hidden bg-brand-sky-light">@if($story2)<x-picture :path="$story2->path" sizes="(min-width: 1024px) 38rem, 100vw" class="h-full w-full object-cover"/>@endif</div>
        </div>
    </section>

    <div class="max-md:hidden">@include('partials.gst.why-choose')</div>
@endsection
