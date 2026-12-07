{{-- PARTNERS (as on goswisstours.com): navy band, centred icon + "OUR PARTNERS", scrolling logo strip (logos in public/images/partners) --}}
@php
    // the partner logos shown on goswisstours.com (public/images/partners): file, name, width, height
    $partners = [
        ['Stagit-logo.webp', 'Stagit.ie', 204, 75],
        ['Go-Euro-Golf.webp', 'Go Euro Golf', 215, 54],
        ['Go-Irish-Tours-Logo.webp', 'Go Irish Tours', 243, 88],
        ['main-logo-transparent-white.webp', 'Go Italia Trips', 975, 256],
        ['Go-Asian-Tours.webp', 'Go Asian Tours', 209, 66],
        ['Henit-Logo.webp', 'Henit', 204, 75],
        ['grt-transparent-logo-white-1.webp', 'Go Rail Travel', 632, 147],
        ['Go-Iceland-Tours.webp', 'Go Iceland Tours', 193, 72],
        ['Go-Scotish-Tours-Logo.webp', 'Go Scottish Tours', 204, 76],
    ];
@endphp
@php $light = $light ?? false; @endphp
<section class="relative {{ $light ? 'bg-white text-brand-navy' : ($bg ?? 'bg-brand-navy').' text-white' }} py-14 sm:py-16" aria-labelledby="partners-title">
    <div class="container-x text-center">
        <x-icon name="book" class="mx-auto size-12" style="stroke-width:1"/>
        <h2 id="partners-title" class="mt-4 text-[1.9rem] font-bold uppercase leading-[1.2] tracking-[.1em] sm:text-[3.125rem] {{ $light ? 'text-brand-navy' : 'text-white' }}">Our Partners</h2>
    </div>
    <div class="mt-8 min-w-0 overflow-hidden">
        <div class="marquee [mask-image:linear-gradient(to_right,transparent,#000_6%,#000_94%,transparent)]" aria-label="Our partner travel brands">
            <div class="marquee-track items-center gap-14 pr-14" style="animation-duration: 40s">
                @foreach([false, true] as $dup)
                    @foreach($partners as [$file, $name, $w, $h])
                        <img src="{{ asset('images/partners/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $dup ? '' : $name }}" @if($dup) aria-hidden="true" @endif
                             loading="lazy" decoding="async" class="h-12 sm:h-14 w-auto max-w-none shrink-0 {{ $light ? 'invert opacity-75' : 'opacity-90' }} hover:opacity-100 transition">
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</section>
