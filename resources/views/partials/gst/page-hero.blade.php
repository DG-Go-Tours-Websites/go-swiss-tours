{{-- Inner page hero as on goswisstours.com (About, Contact, FAQs, Terms, Privacy, Testimonials, Team, Why Us, Blog): photo,
     uppercase page title (the page's h1), subtitle, then the red "Complete the survey" bar and the survey when $survey is true.
     Vars: $stem (seed image stem), $title, $subtitle, $survey (bool), $large (the source's large survey card: 680px, 138x122 tiles; 60px padding). --}}
@php $heroMedia = \App\Models\Media::byStem($stem ?? '') ?? \App\Models\Media::byStem('gst-hero'); @endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate overflow-hidden text-center text-white {{ ($survey ?? false) ? (! empty($large) ? 'pb-20 pt-[45px] sm:pb-[70px] sm:pt-[60px]' : 'pb-20 pt-[45px] sm:pb-14 sm:pt-16') : 'flex min-h-[300px] items-center py-16 sm:min-h-[24rem]' }}" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-black/35" aria-hidden="true"></div>
    <div class="container-x max-w-4xl">
        <h1 id="hero-title" class="{{ $titleClass ?? 'text-[1.25rem] font-bold uppercase sm:text-[2.875rem]' }} leading-[1.3] tracking-[1px] sm:leading-[1.2] sm:tracking-[.02em] [text-shadow:0_2px_8px_rgb(0_0_0/.35)]">{{ $title }}</h1>
        @if(! empty($subtitle))<p class="mx-auto mt-[15px] max-w-2xl {{ $subtitleClass ?? 'text-[1.125rem] leading-[1.2] tracking-[1px] sm:mt-4 sm:text-[1.5rem] sm:tracking-[.04em]' }}">{{ $subtitle }}</p>@endif
        @if($survey ?? false)
            <p class="mx-auto mt-[15px] max-w-[38rem] bg-brand-red px-[5px] py-2.5 text-[1rem] font-semibold uppercase leading-[1.2] tracking-[1px] sm:mt-6 sm:px-4 sm:py-2 sm:text-[1.1rem] sm:leading-tight">Complete the survey below for exclusive access to our top package deals</p>
            <div class="mx-auto mt-5 max-w-[42.5rem] text-left"><x-hero-survey :large="! empty($large)"/></div>
        @endif
    </div>
</section>
