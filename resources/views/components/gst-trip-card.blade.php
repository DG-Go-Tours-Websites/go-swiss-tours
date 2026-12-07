{{-- Package card from the goswisstours.com tour-type pages: photo, "Custom built itinerary", title, Google stars,
     PACKAGE INCLUSIONS (2x2 with icons, from the tour type), price with the old "From" price crossed out, quote + more info. --}}
@props(['package'])
@php
    $p = $package;
    $cover = $p->coverPath();
    $type = $p->tourType?->slug;
    $incl = match ($type) {
        'self-drive' => [['car', 'Premium Rental Car'], ['clock', 'Flexible Pace'], ['home', '3-4 Star Hotels'], ['book', 'Curated Activity']],
        'chauffeur-driven' => [['chauffeur', 'Chauffeur-Guided'], ['diamond', 'Exclusive Tours'], ['home', '4-5 Star Hotels'], ['book', 'Curated Activities']],
        default => [['bus', 'Coach-Guided'], ['user', 'Expert Guide'], ['home', '3-4 Star Hotels'], ['book', 'Curated Activities']],
    };
    $google = ($site['google_rating_enabled'] ?? '0') === '1';
@endphp
<article {{ $attributes->merge(['class' => 'flex flex-col bg-[#f4f4f4] shadow-[0_6px_16px_-6px_rgb(0_0_0/0.25)]']) }}>
    <a href="{{ $p->url() }}" class="block aspect-[4/3] overflow-hidden bg-brand-sky" tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" sizes="(min-width: 1024px) 24rem, 85vw" class="h-full w-full object-cover transition duration-500 hover:scale-105"/>@endif
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-4">
        <p class="inline-flex items-center gap-1.5 text-[0.6rem] font-extrabold uppercase tracking-[0.12em] text-brand-blue"><x-icon name="document" class="size-3"/> Custom built itinerary</p>
        <h3 class="mt-1.5 text-lg font-medium leading-snug text-ink"><a href="{{ $p->url() }}" class="hover:text-brand-blue">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
        @if($google)<p class="mt-1 text-[0.65rem] font-semibold text-ink-soft"><span class="text-brand-gold">★★★★★</span> Excellent Reviews On Google</p>@endif
        <p class="mt-4 border-t border-gray-300 pt-3 text-[0.6rem] font-bold uppercase tracking-[0.16em] text-ink-soft">Package inclusions:</p>
        <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-2 text-[0.78rem] text-brand-blue">
            @foreach($incl as [$ic, $label])<li class="flex items-center gap-1.5"><x-icon :name="$ic" class="size-3.5 shrink-0"/>{{ $label }}</li>@endforeach
        </ul>
        <div class="mt-4 flex items-end gap-2">
            @if($p->price_from)
                <span class="text-[2rem] font-medium leading-none text-brand-blue">${{ number_format($p->price_from) }}</span>
                @if($p->hasSale())<span class="pb-1 text-[0.62rem] text-ink-soft line-through">From ${{ number_format($p->price_was) }}</span>@endif
            @else
                <span class="text-base font-semibold text-brand-blue">Price on request</span>
            @endif
        </div>
        @if($p->price_from)<p class="text-[0.65rem] text-ink-soft">per traveller</p>@endif
        <div class="mt-auto flex items-center justify-between gap-3 pt-5">
            <button type="button" class="btn btn-primary btn-sm"
                    data-title="Get a quote: {{ $p->title }}" @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get free quote</button>
            <a href="{{ $p->url() }}" class="inline-flex items-center gap-1 text-[0.75rem] font-semibold text-ink-soft hover:text-brand-blue">More Info <span class="sr-only">about {{ $p->title }}</span><x-icon name="arrow-right" class="size-3.5"/></a>
        </div>
    </div>
</article>
