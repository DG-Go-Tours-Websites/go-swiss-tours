{{-- 10b. PARTNERS: sister travel brands, scrolling logo strip (logos in public/images/partners) --}}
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
    <div class="container-x grid gap-10 lg:grid-cols-[minmax(0,26rem)_1fr] lg:items-center">
        <div class="lg:border-r {{ $light ? 'lg:border-brand-navy/15' : 'lg:border-white/15' }} lg:pr-10">
            <p class="eyebrow {{ $light ? 'text-brand-red-dark' : 'text-brand-gold' }}">Our Partners</p>
            <h2 id="partners-title" class="mt-4 {{ $light ? 'text-brand-navy' : 'text-white' }}">Our Partners</h2>
            <span class="flag-rule" aria-hidden="true"></span>
            <p class="mt-5 text-base sm:text-lg {{ $light ? 'text-ink-soft' : 'text-white/85' }}">Specialist travel brands, each an expert in its own region, working together to craft journeys worth remembering.</p>
        </div>
        <div class="min-w-0 overflow-hidden ">
        <div class="marquee [mask-image:linear-gradient(to_right,transparent,#000_8%,#000_92%,transparent)]" aria-label="Our partner travel brands">
            <div class="marquee-track items-center gap-14 pr-14" style="animation-duration: 40s">
                @foreach([false, true] as $dup)
                    @foreach($partners as [$file, $name, $w, $h])
                        <img src="{{ asset('images/partners/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $dup ? '' : $name }}" @if($dup) aria-hidden="true" @endif
                             loading="lazy" decoding="async" class="h-12 sm:h-14 w-auto max-w-none shrink-0 {{ $light ? 'invert opacity-75' : 'opacity-80' }} hover:opacity-100 transition">
                    @endforeach
                @endforeach
            </div>
        </div>
        </div>
    </div>
</section>
