{{-- Why Us, laid out like goswisstours.com/why-us (measured 2026-12-08, 1440px: content 1290px wide): page hero with the large survey
     (layouts/inner), "The Difference Is In The Details" (text left, photo right) and "Our Simple Travel Formula" (photo left, text right),
     630x400 photos, 90px padding, 40px between the rows; the navy "Your Journey, Made Seamless" band (five red numerals with the step
     names in a row); one band per step (white / #f8f7f0, 632px tall) with "Step N" (Tenor 28px red), the step title (45px navy) and text
     beside the source's pinned, tilted 540x432 photo (public/images/site/whyus-step-N.webp), alternating sides; then the Embark band
     and the shared lower sections with the photo reviews band. Text copied from the source page (also in Admin > Pages > Why Us for reference). --}}
@extends('layouts.inner', ['reviewsDark' => true])

@php
    $details = \App\Models\Media::byStem('whyus-details');
    $formula = \App\Models\Media::byStem('whyus-formula');
    $steps = [
        ['Imagine Switzerland', 'Imagine Switzerland', 'Your journey begins with inspiration. As you explore our website, you’ll discover self-drive adventures, private chauffeur journeys, and guided coach tours designed around Switzerland’s alpine beauty. Picture yourself winding through mountain passes, strolling lakeside promenades, or exploring charming old towns. We provide the ideas — you bring the dream to life.', 'A traveler with a backpack looking over a Swiss valley'],
        ['Plan Your Trip', 'Plan Your Switzerland Journey', 'Once you share your travel dates, interests, and must-see highlights, we begin crafting a custom itinerary tailored to your pace and style. Whether you’re drawn to alpine viewpoints, scenic mountain drives, lakeside towns, or cultural cities — this is where your Switzerland journey starts to take shape, just as you imagined it.', 'A red pin on Switzerland on a map'],
        ['Confirm Your Booking', 'Confirm Your Booking', 'Once your custom Switzerland itinerary is ready, booking is simple and straightforward. You’ll receive a detailed plan outlining accommodations, transport, and experiences. Review, confirm, and we’ll take care of the rest. A complete digital travel pack with maps, vouchers, and insider tips will guide you every step of the way.', 'A traveler resting in an alpine meadow below snowy peaks'],
        ['Travel With Ease', 'Travel With Ease', 'From the moment you arrive in Switzerland, everything is arranged. Your vehicle, routes, accommodations, and guides are ready to go. Whether self-drive, chauffeur-driven, or coach, you’ll have 24/7 support throughout your journey. Simply relax and enjoy Switzerland — we’ll handle the details.', 'A car parked by a Swiss lake and mountains'],
        ['Experience Switzerland', 'Experience Switzerland', 'This is where it all comes to life. Take in dramatic alpine peaks, stroll through charming old towns, and embrace Switzerland’s culture and natural beauty. From mountain vistas to lakeside promenades and vibrant cities — every moment becomes part of your story.', 'A hiker on a rock above a wide Swiss valley'],
    ];
@endphp

@section('after')
    {{-- THE DIFFERENCE IS IN THE DETAILS / OUR SIMPLE TRAVEL FORMULA --}}
    <section class="bg-white py-14 lg:py-[90px]" aria-labelledby="details-title">
        <div class="container-x"><div class="mx-auto max-w-[1290px] space-y-10">
            <div class="grid gap-8 lg:grid-cols-2 lg:gap-[30px]">
                <div class="mobile-center">
                    <h2 id="details-title" class="gst-h2 !leading-[1.3] max-md:!text-[1.875rem]">The Difference Is In The Details</h2>
                    <p class="mt-5 max-w-[36rem] text-[1rem] leading-[1.3] text-ink-soft max-lg:mx-auto md:text-[1.125rem] md:leading-[1.8] md:tracking-[.03em]">Planning a once-in-a-lifetime trip? Don’t just travel — experience Switzerland the way it was meant to be. At Go Swiss Tours, we go beyond the basics, crafting journeys filled with comfort, flexibility, and breathtaking alpine moments you’ll remember for years.</p>
                </div>
                <div class="relative aspect-[630/400] overflow-hidden bg-brand-sky-light">@if($details)<x-picture :path="$details->path" sizes="(min-width: 1024px) 40rem, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif</div>
            </div>
            <div class="grid gap-8 lg:grid-cols-2 lg:gap-[30px]">
                <div class="relative aspect-[630/400] overflow-hidden bg-brand-sky-light max-lg:order-2">@if($formula)<x-picture :path="$formula->path" sizes="(min-width: 1024px) 40rem, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif</div>
                <div class="mobile-center lg:pl-10">
                    <h2 class="text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] text-ink md:text-[2rem] lg:text-[2.8125rem]">Our Simple Travel Formula</h2>
                    <div class="mt-5 max-w-[36rem] space-y-4 text-[1rem] leading-[1.3] text-ink-soft max-lg:mx-auto md:text-[1.125rem] md:leading-[1.8] md:tracking-[.03em]">
                        <p>We make exploring Switzerland effortless, exciting, and completely stress-free. Our streamlined approach gives you the freedom to enjoy the journey while we manage every detail behind the scenes.</p>
                        <p>From romantic escapes to family trips and group travel, each Switzerland itinerary is tailored, organised, and expertly handled from start to finish.</p>
                    </div>
                </div>
            </div>
        </div></div>
    </section>

    {{-- YOUR JOURNEY, MADE SEAMLESS: navy band, five red numerals with the step names --}}
    <section class="bg-brand-navy pb-14 pt-12 text-center text-white lg:pb-[90px] lg:pt-[60px]" aria-labelledby="journey-title">
        <div class="container-x">
            <h2 id="journey-title" class="text-[1.5625rem] font-bold uppercase leading-[1.2] tracking-[1px] text-white md:text-[1.75rem] lg:text-[2.5rem]">Your Journey, Made Seamless</h2>
            <ol class="mx-auto mt-10 flex max-w-[1290px] flex-col items-center gap-y-5 md:flex-row md:flex-wrap md:justify-center md:gap-x-11 md:gap-y-6 lg:mt-[63px]">
                @foreach($steps as $i => [$short])
                    <li class="flex items-center max-md:w-[230px]">
                        <span class="font-display text-[3.75rem] leading-none text-brand-red lg:text-[4.25rem]" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <span class="sr-only">Step {{ $i + 1 }}:</span>
                        <span class="ml-1.5 text-left text-[1.375rem] leading-[1.2] tracking-[1px] md:text-[1.125rem] lg:text-[1.375rem]">@php $w = explode(' ', $short); $last = array_pop($w); @endphp<span class="block">{{ implode(' ', $w) }}</span><span class="block">{{ $last }}</span></span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- THE FIVE STEPS: text beside the pinned, tilted photo, alternating sides, white / cream bands --}}
    @foreach($steps as $i => [$short, $title, $text, $alt])
        @php $photoLeft = $i % 2 === 1; @endphp
        <section class="{{ $photoLeft ? 'bg-[#f8f7f0]' : 'bg-white' }} py-14 lg:flex lg:min-h-[632px] lg:items-center lg:py-[90px]" aria-labelledby="step-{{ $i + 1 }}">
            <div class="container-x w-full"><div class="mx-auto grid max-w-[1290px] items-center gap-10 lg:grid-cols-2">
                <div @class(['md:max-lg:text-center', 'lg:order-2 lg:pl-10' => $photoLeft, 'lg:pr-10' => ! $photoLeft])>
                    <p class="font-[family-name:var(--font-ui)] text-[1.875rem] font-light italic leading-[1.2] tracking-[1px] text-brand-red md:text-[1.5rem] lg:text-[1.75rem]">Step {{ $i + 1 }}</p>
                    <h2 id="step-{{ $i + 1 }}" class="mt-3.5 text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] text-brand-navy md:text-[2rem] lg:text-[2.8125rem]">{{ $title }}</h2>
                    <p class="mt-[30px] max-w-[36rem] text-[1rem] leading-[1.3] text-ink-soft md:text-[1.125rem] md:leading-[1.8] md:tracking-[.03em] md:max-lg:mx-auto">{{ $text }}</p>
                </div>
                <div @class(['flex justify-center', 'lg:order-1' => $photoLeft])>
                    <img src="{{ asset('images/site/whyus-step-'.($i + 1).'.webp') }}" alt="{{ $alt }}" width="540" height="432" loading="lazy" class="h-auto w-full max-w-[540px]">
                </div>
            </div></div>
        </section>
    @endforeach

    {{-- EMBARK ON YOUR NEXT ADVENTURE (shared with the home and tour type pages) --}}
    @include('partials.gst.embark')
@endsection
