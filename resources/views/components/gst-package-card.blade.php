{{-- Package card in the goswisstours.com home-carousel style: photo with a review badge, navy body, "From $was" + price + "% OFF",
     PACKAGE INCLUSIONS (the tour type's list, saltire bullets), GET A QUOTE / MORE INFO. --}}
@props(['package'])
@php
    $p = $package;
    $cover = $p->coverPath();
    $off = ($p->price_was && $p->price_from && $p->price_was > $p->price_from) ? (int) round(100 - $p->price_from / $p->price_was * 100) : null;
    $incl = $p->tourType?->inclusionList() ?? [];
@endphp
<article {{ $attributes->merge(['class' => 'flex flex-col bg-brand-navy text-white shadow-xl']) }}>
    <a href="{{ $p->url() }}" class="relative block aspect-[5/3] overflow-hidden bg-brand-navy-dark" tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" sizes="(min-width: 1024px) 26rem, 85vw" class="h-full w-full object-cover"/>@endif
        <span class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-brand-navy to-transparent"></span>
        @if(($site['google_rating_enabled'] ?? '0') === '1' && ($site['google_rating'] ?? ''))
            <span class="absolute right-3 top-3 inline-flex items-center gap-1 bg-brand-red px-2 py-1 text-[0.62rem] font-bold uppercase text-white">
                <x-icon name="star" class="size-3"/> {{ $site['google_rating'] }} Excellent reviews on Google</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5">
        <h3 class="min-h-[3.2rem] text-lg font-bold leading-snug"><a href="{{ $p->url() }}" class="hover:text-brand-gold">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
        <div class="mt-4 flex items-center gap-3 border-b border-white/25 pb-4">
            @if($p->price_from)
                @if($off)<span class="text-[0.7rem] text-white/70 line-through">From ${{ number_format($p->price_was) }}</span>@endif
                <span class="text-2xl font-extrabold">${{ number_format($p->price_from) }}</span>
                @if($off)<span class="bg-brand-red/30 px-2 py-0.5 text-[0.62rem] font-semibold text-[#ff8a84]">{{ $off }}% OFF</span>@endif
            @else
                <span class="text-sm font-semibold text-white/85">Price on request</span>
            @endif
        </div>
        @if($incl)
            <p class="mt-4 text-[0.78rem] font-extrabold uppercase tracking-wide">Package inclusions:</p>
            <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5 text-[0.82rem]">
                @foreach(array_slice($incl, 0, 4) as $i)
                    <li class="flex items-start gap-2 leading-snug"><img src="{{ asset('images/site/saltire-x.svg') }}" alt="" width="12" height="12" class="mt-[0.2em] size-3 shrink-0">{{ $i }}</li>
                @endforeach
            </ul>
        @endif
        <div class="mt-auto grid grid-cols-2 gap-3 pt-5">
            <button type="button" class="btn-box red" data-title="Get a quote: {{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get a Quote</button>
            <a href="{{ $p->url() }}" class="btn-box ghost">More Info</a>
        </div>
    </div>
</article>
