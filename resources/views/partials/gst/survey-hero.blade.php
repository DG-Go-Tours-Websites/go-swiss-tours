{{-- Full-width photo hero with the survey (red-box second title line), as on the goswisstours.com inner pages (home, landing and inner pages).
     Vars: $image (media path), $eyebrow, $title, $accent, $titleAfter, $text, $trust (array), $h1 (bool, default true) --}}
@php
    $heroMedia = \App\Models\Media::forPath($image ?? null) ?? \App\Models\Media::byStem('gst-hero');
    $trust = $trust ?? ['Excellent • 182+ Reviews on Google', '120 Switzerland Locations · 89 Personalized Tours', '15 Professional Guides'];
    $tag = ($h1 ?? true) ? 'h1' : 'h2';
@endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
{{-- Header is the white bar above (light_header), so the hero starts right under it. Phones: smaller title, no long text, so the survey shows without scrolling --}}
<section class="relative isolate flex overflow-hidden pb-10 pt-8 text-center text-white sm:min-h-[44rem] sm:items-center sm:pb-14 sm:pt-12" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-black/45 via-black/25 to-black/45" aria-hidden="true"></div>
    <div class="container-x max-w-6xl">
        <{{ $tag }} id="hero-title" class="text-[1.35rem] font-bold uppercase leading-tight tracking-[.1em] sm:text-[2.6rem]">{{ $title }}</{{ $tag }}>
        @if(! empty($accent))<p class="mx-auto mt-2 w-fit bg-brand-red px-4 py-1 font-display text-[1.45rem] font-bold uppercase tracking-[.1em] sm:px-6 sm:text-[2.6rem]">{{ $accent }}</p>@endif
        @if(! empty($titleAfter))<p class="mt-2 text-[1.2rem] uppercase tracking-[.1em] sm:text-[2rem]">{{ $titleAfter }}</p>@endif
        <p class="mx-auto mt-4 max-w-xl font-[family-name:var(--font-ui)] text-[1rem] font-semibold capitalize leading-tight tracking-[.05em] sm:mt-6 sm:text-[1.375rem]">Complete The Survey Below For Exclusive Access To Our Top Package Deals</p>
        <div class="mx-auto mt-4 max-w-[42rem] text-left sm:mt-5"><x-hero-survey/></div>
    </div>
</section>
