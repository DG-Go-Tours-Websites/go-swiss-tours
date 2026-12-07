{{-- Dark reviews section: heading left, Google rating badge right, three review cards (text as on the source page). --}}
<section class="bg-[radial-gradient(at_12%_8%,rgb(61 113 150/0.35),transparent_55%),radial-gradient(at_88%_92%,rgb(178 86 64/0.18),transparent_55%),linear-gradient(#0f2230,#0a1722)] py-16 text-white lg:py-24" aria-labelledby="rv-{{ $n }}">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-8 max-lg:justify-center">
            @include('partials.gst.heading', ['id' => "rv-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null, 'center' => false, 'dark' => true])
            @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
                <a href="{{ $site['google_reviews_url'] ?: '#' }}" class="flex items-center gap-3 rounded-lg border border-white/15 bg-white/5 px-5 py-3" @if($site['google_reviews_url']) target="_blank" rel="noopener" @endif>
                    <span class="font-serif text-4xl text-white/80">{{ $site['google_rating'] }}</span>
                    <span class="text-[0.7rem] leading-tight"><span class="block text-brand-gold">★★★★★</span><span class="block font-bold">Excellent Rated</span>@if($site['google_reviews_count'] ?? '')<span class="block text-white/60">{{ $site['google_reviews_count'] }}+ verified reviews</span>@endif</span>
                </a>
            @endif
        </div>
        <div data-carousel="md" data-carousel-light class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto max-md:items-start px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($s['items'] ?? [] as [$name, $trip, $text])
                <figure class="w-[85%] shrink-0 snap-center max-md:min-h-[17.5rem] rounded-lg border border-white/15 bg-[linear-gradient(160deg,rgb(255_255_255/0.07),rgb(255_255_255/0.02))] p-5 md:w-auto">
                    <figcaption class="flex items-start justify-between gap-3">
                        <span><span class="block font-display text-[1.125rem] font-bold leading-[1.2] tracking-[1px]">{{ $name }}</span>@if($trip)<span class="mt-1 block font-[family-name:var(--font-ui)] text-[0.75rem] font-semibold uppercase leading-[1.1] tracking-[.18em] text-white/60">{{ $trip }}</span>@endif</span>
                        <span class="text-brand-gold" aria-label="5 stars">★★★★★</span>
                    </figcaption>
                    <x-review-text :text="$text" bp="md" class="mt-5 text-[1rem] leading-[1.8] tracking-[.03em] text-white/90"/>
                </figure>
            @endforeach
        </div>
    </div>
</section>
