{{-- Google reviews as shown on goswisstours.com (Trustindex widget there; the copied list is in
     database/seeders/data/source/google-reviews.php). Optional: $light (white background, used on /testimonials), $level (h1|h2). --}}
@php $reviews = require base_path('database/seeders/data/source/google-reviews.php'); $light = $light ?? false; @endphp
<section class="{{ $light ? 'bg-white text-ink' : 'bg-[radial-gradient(at_12%_8%,rgb(61 113 150/0.35),transparent_55%),linear-gradient(#0f2230,#0a1722)] text-white' }} py-16 lg:py-24" aria-labelledby="gr-{{ $n }}">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-8 max-lg:justify-center">
            @include('partials.gst.heading', ['id' => "gr-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'center' => false, 'dark' => ! $light, 'level' => $level ?? 'h2'])
            @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
                <p class="flex items-center gap-3 rounded-lg border px-5 py-3 {{ $light ? 'border-gray-200 bg-brand-sky-light' : 'border-white/15 bg-white/5' }}"><span class="font-serif text-4xl {{ $light ? 'text-ink' : 'text-white/80' }}">{{ $site['google_rating'] }}</span><span class="text-[0.7rem] leading-tight"><span class="block text-brand-gold">★★★★★</span><span class="block font-bold">Excellent Rated</span>@if($site['google_reviews_count'] ?? '')<span class="block {{ $light ? 'text-ink-soft' : 'text-white/60' }}">{{ $site['google_reviews_count'] }}+ verified reviews</span>@endif</span></p>
            @endif
        </div>
        {{-- phones: a carousel, except on the light (Testimonials page) version, which stays a stacked list --}}
        <div @if(! $light) data-carousel="sm" data-carousel-light @endif @class(['mt-12 gap-5 sm:columns-2 lg:columns-3', 'columns-1' => $light,
            '-mx-4 flex snap-x snap-mandatory items-start overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:mx-0 sm:block sm:overflow-visible sm:px-0 sm:pb-0' => ! $light])>
            @foreach($reviews as [$name, $text])
                <figure class="mb-5 break-inside-avoid rounded-lg bg-white p-5 text-ink {{ $light ? 'shadow-[0_6px_18px_-10px_rgb(0_0_0/0.25)] ring-1 ring-gray-200' : 'w-[85%] shrink-0 snap-center max-sm:min-h-[17.5rem] sm:w-auto' }}">
                    <figcaption class="flex items-center justify-between gap-3"><span class="font-bold">{{ $name }}</span><span class="text-[0.65rem] text-ink-soft">Posted on Google</span></figcaption>
                    <p class="mt-1 text-brand-gold" aria-label="5 stars">★★★★★</p>
                    @if($light)
                        <blockquote class="mt-2 text-[0.85rem] leading-relaxed text-ink-soft">{{ $text }}</blockquote>
                    @else
                        <x-review-text :text="$text" class="mt-2 text-[0.85rem] leading-relaxed text-ink-soft"/>
                    @endif
                </figure>
            @endforeach
        </div>
    </div>
</section>
