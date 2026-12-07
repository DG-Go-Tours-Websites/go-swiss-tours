{{-- Package card in the goswisstours.com home-carousel style (sizes, colours and spacing measured on the source card, 2026-12-07):
     photo (392:300) with a red "% Off" ribbon, "N people booked this month", title + crossed-out price and price, reviews,
     2x2 package inclusions, More Info and a red Get a Quote button. Used everywhere a package is listed as a card. --}}
@props(['package'])
@php
    $p = $package;
    $cover = $p->coverPath();
    $off = ($p->price_was && $p->price_from && $p->price_was > $p->price_from) ? (int) round(100 - $p->price_from / $p->price_was * 100) : null;
    $incl = $p->tourType?->inclusionList() ?? [];
@endphp
<article {{ $attributes->merge(['class' => 'relative flex flex-col bg-white text-brand-navy shadow-[0_5px_20px_-3px_rgb(0_0_0/.18)]']) }}>
    <a href="{{ $p->url() }}" class="relative block aspect-[392/300] overflow-hidden bg-brand-sky-light" tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" sizes="(min-width: 1024px) 25rem, 90vw" class="h-full w-full object-cover"/>@endif
    </a>
    @if($off)
        <span class="absolute left-0 top-[22px] inline-flex items-center gap-1.5 bg-brand-red py-1.5 pl-3 pr-5 font-[family-name:var(--font-nav)] text-[1.125rem] font-medium leading-[1.5] text-white [clip-path:polygon(0_0,100%_0,calc(100%-10px)_50%,100%_100%,0_100%)]"><x-icon name="tag" class="size-3.5"/>{{ $off }}% Off</span>
    @endif
    <div class="flex flex-1 flex-col p-5">
        @if($p->booked_month)
            <p class="flex items-center gap-1 text-[0.875rem] uppercase leading-[1.5] tracking-[.06em] text-brand-navy">
                <svg viewBox="0 0 384 512" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M0 48V487.7C0 501.1 10.9 512 24.3 512c5 0 9.9-1.5 14-4.4L192 400 345.7 507.6c4.1 2.9 9 4.4 14 4.4c13.4 0 24.3-10.9 24.3-24.3V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48z"/></svg>
                {{ $p->booked_month }} people booked this month
            </p>
        @endif
        <div @class(['flex items-center justify-between gap-4', 'mt-[33px]' => $p->booked_month])>
            <h3 class="text-[1.25rem] font-semibold capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]"><a href="{{ $p->url() }}" class="hover:text-brand-red">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
            <p class="shrink-0 text-right">
                @if($p->price_from)
                    @if($off)<span class="block font-[family-name:var(--font-nav)] text-[0.875rem] font-medium leading-none tracking-[1px] text-[#a3a3a3] line-through">${{ number_format($p->price_was) }}/pp</span>@endif
                    <span @class(['block font-[family-name:var(--font-ui)] text-[1.3125rem] font-medium leading-none tracking-[1px] text-[#303b6d]', 'mt-[5px]' => $off])>${{ number_format($p->price_from) }}/pp</span>
                @else
                    <span class="font-[family-name:var(--font-ui)] text-[1rem] text-[#303b6d]">Get a quote</span>
                @endif
            </p>
        </div>
        @if($p->review_count)
            <p class="mt-[33px] flex items-center gap-1 text-[0.875rem] capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]">
                <svg viewBox="0 0 576 512" class="size-4 shrink-0 text-[#e7ac22]" fill="currentColor" aria-hidden="true"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                {{ $p->review_count }} Customer Reviews
            </p>
        @endif
        @if($incl)
            <p class="mt-[25px] text-[1rem] font-semibold leading-[1.2] tracking-[.06em]">Package Inclusions:</p>
            <ul class="mt-3 grid grid-cols-2 gap-y-2 text-[0.9375rem]">
                @foreach(array_slice($incl, 0, 4) as $i)
                    <li class="flex items-start gap-1 pr-2 leading-[1.5]"><x-icon name="check" class="mt-[0.2em] size-4 shrink-0 text-brand-navy"/>{{ $i }}</li>
                @endforeach
            </ul>
        @endif
        <a href="{{ $p->url() }}" class="mt-[25px] inline-flex items-center gap-1 self-start text-[0.875rem] font-semibold leading-none tracking-[.06em] text-[#7f858d] hover:text-brand-red">More Info
            <svg viewBox="0 0 24 24" class="size-[15px]" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17M16 8l4 4-4 4"/></svg></a>
        <button type="button" class="btn btn-primary mt-7 w-full !py-[14px] !text-[1.25rem] !font-light" data-title="Get a quote: {{ $p->title }}"
                @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get a Quote</button>
    </div>
</article>
