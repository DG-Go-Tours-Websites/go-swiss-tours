{{-- Why Us, laid out like goswisstours.com/why-us: page hero with the survey (layouts/inner), "The Difference Is In The Details",
     "Our Simple Travel Formula", "Your Journey, Made Seamless" (five numbered steps), the counters band, then the shared lower
     sections. Text and counter numbers copied from the source page (also kept in Admin > Pages > Why Us for reference). --}}
@extends('layouts.inner')

@php $band = \App\Models\Media::byStem('gst-band-adventure'); @endphp

@section('after')
    {{-- THE DIFFERENCE / SIMPLE FORMULA --}}
    <section class="bg-white py-14 lg:py-20" aria-labelledby="details-title">
        <div class="container-x grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="mobile-center">
                <h2 id="details-title" class="gst-h2">The Difference Is In The Details</h2>
                <p class="mt-6 text-[1.125rem] leading-[1.8] text-ink-soft">Planning a once-in-a-lifetime trip? Don’t just travel — experience Switzerland the way it was meant to be. At Go Swiss Tours, we go beyond the basics, crafting journeys filled with comfort, flexibility, and breathtaking alpine moments you’ll remember for years.</p>
            </div>
            <div class="mobile-center">
                <h2 class="gst-h2">Our Simple Travel Formula</h2>
                <div class="mt-6 space-y-4 text-[1.125rem] leading-[1.8] text-ink-soft">
                    <p>We make exploring Switzerland effortless, exciting, and completely stress-free. Our streamlined approach gives you the freedom to enjoy the journey while we manage every detail behind the scenes.</p>
                    <p>From romantic escapes to family trips and group travel, each Switzerland itinerary is tailored, organised, and expertly handled from start to finish.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- YOUR JOURNEY, MADE SEAMLESS --}}
    <section class="bg-[#f8f7f0] py-14 lg:py-20" aria-labelledby="journey-title">
        <div class="container-x">
            <h2 id="journey-title" class="gst-h2 text-center uppercase leading-[1.2] lg:!text-[2.5rem]">Your Journey, Made Seamless</h2>
            <ol class="mt-12 space-y-10">
                @foreach([
                    ['Imagine Switzerland', 'Your journey begins with inspiration. As you explore our website, you’ll discover self-drive adventures, private chauffeur journeys, and guided coach tours designed around Switzerland’s alpine beauty. Picture yourself winding through mountain passes, strolling lakeside promenades, or exploring charming old towns. We provide the ideas — you bring the dream to life.'],
                    ['Plan Your Switzerland Journey', 'Once you share your travel dates, interests, and must-see highlights, we begin crafting a custom itinerary tailored to your pace and style. Whether you’re drawn to alpine viewpoints, scenic mountain drives, lakeside towns, or cultural cities — this is where your Switzerland journey starts to take shape, just as you imagined it.'],
                    ['Confirm Your Booking', 'Once your custom Switzerland itinerary is ready, booking is simple and straightforward. You’ll receive a detailed plan outlining accommodations, transport, and experiences. Review, confirm, and we’ll take care of the rest. A complete digital travel pack with maps, vouchers, and insider tips will guide you every step of the way.'],
                    ['Travel With Ease', 'From the moment you arrive in Switzerland, everything is arranged. Your vehicle, routes, accommodations, and guides are ready to go. Whether self-drive, chauffeur-driven, or coach, you’ll have 24/7 support throughout your journey. Simply relax and enjoy Switzerland — we’ll handle the details.'],
                    ['Experience Switzerland', 'This is where it all comes to life. Take in dramatic alpine peaks, stroll through charming old towns, and embrace Switzerland’s culture and natural beauty. From mountain vistas to lakeside promenades and vibrant cities — every moment becomes part of your story.'],
                ] as $i => [$t, $s])
                    <li class="grid items-start gap-4 border-b border-gray-300 pb-10 last:border-0 last:pb-0 md:grid-cols-[9rem_1fr] md:gap-10">
                        <span class="font-display text-[4rem] leading-none text-brand-red max-md:text-center md:text-[5.5rem]" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <div class="max-md:text-center">
                            <p class="font-[family-name:var(--font-ui)] text-[1.375rem] font-light capitalize leading-[1.2] tracking-[1px] text-ink-soft sm:text-[1.75rem]">Step {{ $i + 1 }}</p>
                            <h3 class="mt-2 font-sans text-[1.375rem] leading-[1.2] tracking-[1px]">{{ $t }}</h3>
                            <p class="mt-3 text-[1.125rem] leading-[1.8] text-ink-soft">{{ $s }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- COUNTERS BAND --}}
    <section class="relative isolate overflow-hidden py-16 text-center text-white lg:py-24" aria-labelledby="embark-title">
        @if($band)<x-picture :path="$band->path" sizes="100vw" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
        <div class="absolute inset-0 -z-10 bg-brand-navy/75" aria-hidden="true"></div>
        <div class="container-x">
            <h2 id="embark-title" class="gst-h2 text-white">Embark on Your Next Adventure Book Your Dream Tour Today!</h2>
            <dl class="mt-10 grid grid-cols-2 gap-8 lg:grid-cols-4">
                @foreach([[120, 'Swiss Locations'], [89, 'Personalized Tours'], [15, 'Personal Advisors'], [7, 'Days Support']] as [$n, $l])
                    <div class="flex flex-col-reverse">
                        <dt class="mt-2 font-[family-name:var(--font-ui)] text-[1rem] uppercase leading-[1.2] tracking-[.06em] lg:text-[1.125rem]">{{ $l }}</dt>
                        <dd class="font-display text-[3rem] leading-none lg:text-[3.75rem]" data-count-to="{{ $n }}">{{ $n }}</dd>
                    </div>
                @endforeach
            </dl>
            <button type="button" class="btn btn-white btn-lg mt-10 lg:text-[1.5rem]" @click="$store.modal.show()">Get Quote Now!</button>
        </div>
    </section>
@endsection
