{{-- Full-width photo hero with the red-framed survey, as on every goswisstours.com page (home, landing and inner pages).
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
{{-- Phones: content starts right under the header, the long text is hidden and the title is smaller, so the survey shows without scrolling --}}
<section class="relative isolate flex overflow-hidden pb-10 pt-[5.25rem] text-center text-white sm:min-h-[44rem] sm:items-center sm:pb-14 sm:pt-36 lg:pt-40" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#0f2230]/60" aria-hidden="true"></div>
    <div class="container-x max-w-6xl">
        @if(! empty($eyebrow))<p class="gst-eyebrow on-dark justify-center"><span class="dot"></span>{{ $eyebrow }}</p>@endif
        <{{ $tag }} id="hero-title" class="mt-3 text-[1.6rem] font-extrabold leading-[1.1] tracking-tight sm:mt-5 sm:text-5xl lg:text-[3.4rem]">
            {{ $title }}
            @if(! empty($accent))<span class="mt-1 block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">{{ $accent }}</span></span>@endif
            @if(! empty($titleAfter))<span class="mt-1 block">{{ $titleAfter }}</span>@endif
        </{{ $tag }}>
        @if(! empty($text))<p class="mx-auto mt-6 hidden max-w-2xl text-base leading-relaxed text-white/95 sm:block sm:text-lg">{!! $text !!}</p>@endif
        <p class="mx-auto mt-3 max-w-xs text-[0.9rem] font-extrabold italic leading-snug sm:mt-6 sm:max-w-none sm:text-xl">Complete The Survey Below For Exclusive Access To Our Top Package Deals</p>
        <div class="mx-auto mt-4 max-w-2xl text-left sm:mt-5"><x-hero-survey/></div>
        @if($trust)
            <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[0.72rem] sm:mt-8 font-bold uppercase tracking-wide max-sm:grid max-sm:grid-cols-3 max-sm:items-start max-sm:gap-x-2 max-sm:text-[0.6rem] max-sm:tracking-normal max-sm:[&>li]:flex-col max-sm:[&>li]:gap-1">
                @foreach($trust as $n => $t)
                    <li class="inline-flex items-center gap-1.5 {{ $n ? 'sm:border-l sm:border-white/30 sm:pl-6' : '' }}"><x-icon :name="['star', 'shield', 'pin'][$n % 3]" class="size-4 text-brand-red"/> {{ $t }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
