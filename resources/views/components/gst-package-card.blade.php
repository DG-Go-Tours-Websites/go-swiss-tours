{{-- Package card in the goswisstours.com home-carousel style: photo with a red "% Off" ribbon, "N people booked this month",
     title + crossed-out price and price, reviews, 2x2 package inclusions, More Info and a red Get a Quote button. --}}
@props(['package'])
@php
    $p = $package;
    $cover = $p->coverPath();
    $off = ($p->price_was && $p->price_from && $p->price_was > $p->price_from) ? (int) round(100 - $p->price_from / $p->price_was * 100) : null;
    $incl = $p->tourType?->inclusionList() ?? [];
@endphp
<article {{ $attributes->merge(['class' => 'relative flex flex-col bg-white text-brand-navy shadow-[0_4px_24px_rgba(34,43,82,.12)]']) }}>
    <a href="{{ $p->url() }}" class="relative block aspect-[4/3] overflow-hidden bg-brand-sky-light" tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" sizes="(min-width: 1024px) 24rem, 85vw" class="h-full w-full object-cover"/>@endif
    </a>
    @if($off)
        <span class="absolute left-0 top-4 inline-flex items-center gap-1.5 bg-brand-red py-1 pl-3 pr-5 font-[family-name:var(--font-nav)] text-[1.125rem] font-medium leading-[1.5] text-white [clip-path:polygon(0_0,100%_0,calc(100%-10px)_50%,100%_100%,0_100%)]"><x-icon name="tag" class="size-3.5"/>{{ $off }}% Off</span>
    @endif
    <div class="flex flex-1 flex-col p-4">
        @if($p->booked_month)
            <p class="flex items-center gap-1.5 text-[0.875rem] uppercase leading-[1.5] tracking-[.06em]"><x-icon name="bookmark" class="size-3"/>{{ $p->booked_month }} people booked this month</p>
        @endif
        <div class="mt-3 flex items-start justify-between gap-3">
            <h3 class="min-h-[3.75rem] text-[1.25rem] font-semibold capitalize leading-[1.5] tracking-[.06em]"><a href="{{ $p->url() }}" class="hover:text-brand-red">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
            <p class="shrink-0 text-right leading-tight">
                @if($p->price_from)
                    @if($off)<span class="block font-[family-name:var(--font-nav)] text-[0.875rem] font-medium leading-none tracking-[1px] text-ink-soft line-through">${{ number_format($p->price_was) }}/pp</span>@endif
                    <span class="text-[1.05rem] text-brand-navy">${{ number_format($p->price_from) }}<span class="text-[0.8rem]">/pp</span></span>
                @else
                    <span class="text-[0.8rem] font-semibold">Get a quote</span>
                @endif
            </p>
        </div>
        @if($p->review_count)
            <p class="mt-3 flex items-center gap-1.5 text-[0.875rem] capitalize leading-[1.5] tracking-[.06em]"><x-icon name="star" class="size-3.5 text-brand-gold"/>{{ $p->review_count }} Customer Reviews</p>
        @endif
        @if($incl)
            <p class="mt-4 text-[1rem] font-semibold leading-[1.2] tracking-[.06em]">Package Inclusions:</p>
            <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1.5 text-[0.9375rem]">
                @foreach(array_slice($incl, 0, 4) as $i)
                    <li class="flex items-start gap-1.5 leading-[1.5]"><x-icon name="check" class="mt-[0.1em] size-3 shrink-0 text-brand-navy"/>{{ $i }}</li>
                @endforeach
            </ul>
        @endif
        <a href="{{ $p->url() }}" class="mt-4 text-[0.875rem] tracking-[.03em] text-ink-soft hover:text-brand-red">More Info &rarr;</a>
        <button type="button" class="btn btn-primary mt-3 w-full !font-light" data-title="Get a quote: {{ $p->title }}"
                @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get a Quote</button>
    </div>
</article>
