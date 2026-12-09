{{-- Package card in the goswisstours.com home-carousel style (sizes, colours and spacing measured on the source card, 2026-12-07):
     photo (392:300) with a red "% Off" ribbon, "N people booked this month", title (on its own line), reviews,
     2x2 package inclusions, Customer Reviews with the crossed-out price and price on the right (on the More Info row when
     there is no review count), and a red Get a Quote button.
     Rail packages (with a `route`) follow the source's rail card instead: title with the price on its right, Customer Reviews, "Tour Locations:"
     (the route with pin icons and arrows, two lines at most) in place of the inclusions, and a red More Info.
     Used everywhere a package is listed as a card. $compact (home package rows): on phones the source's mobile card instead, a 200px photo,
     the booked line, the title with the price on its right, More Info and the button (no reviews row, no inclusions). --}}
@props(['package', 'compact' => false, 'defer' => false])
@php
    $p = $package;
    $cover = $p->coverPath();
    $off = ($p->price_was && $p->price_from && $p->price_was > $p->price_from) ? (int) round(100 - $p->price_from / $p->price_was * 100) : null;
    $incl = $p->tourType?->inclusionList() ?? [];
    $route = $p->route ?: null;
@endphp
<article {{ $attributes->merge(['class' => 'relative flex flex-col bg-white text-brand-navy shadow-[0_5px_20px_-3px_rgb(0_0_0/.18)]']) }}>
    <a href="{{ $p->url() }}" @class(['relative block aspect-[392/300] overflow-hidden bg-brand-sky-light', 'max-md:aspect-auto max-md:h-[200px]' => $compact]) tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" :defer="$defer" sizes="(min-width: 1024px) 25rem, 90vw" class="h-full w-full object-cover"/>@endif
    </a>
    @if($off)
        {{-- ribbon as on the source: 6px 18px padding, Inter 18px/27px, 16px filled tag icon, 14px arrow point on the right --}}
        <span class="absolute left-0 top-[22px] inline-flex items-center gap-1.5 bg-brand-red py-1.5 pl-[18px] pr-[32px] font-[family-name:var(--font-nav)] text-[1.125rem] font-medium leading-[27px] text-white [clip-path:polygon(0_0,calc(100%-14px)_0,100%_50%,calc(100%-14px)_100%,0_100%)]"><svg viewBox="0 0 512 512" class="size-4 shrink-0" fill="currentColor" aria-hidden="true"><circle cx="256" cy="346.9" r="17.1"/><circle cx="256" cy="165.1" r="17.1"/><path d="M498.2 13.8C489.3 4.9 477.5 0 464.9 0H285.4c-12.6 0-24.4 4.9-33.3 13.8L13.8 252C4.9 261 0 272.8 0 285.4s4.9 24.4 13.8 33.3l179.5 179.5c8.9 8.9 20.7 13.8 33.3 13.8s24.4-4.9 33.3-13.8L498.2 260c8.9-8.9 13.8-20.8 13.8-33.4V47.1c0-12.6-4.9-24.4-13.8-33.3zM256 118c26 0 47.1 21.1 47.1 47.1s-21.1 47.1-47.1 47.1-47.1-21.1-47.1-47.1S230 118 256 118zm0 276c-26 0-47.1-21.1-47.1-47.1s21.1-47.1 47.1-47.1 47.1 21.1 47.1 47.1S282 394 256 394zm96.4-123H159.6c-8.3 0-15-6.7-15-15s6.7-15 15-15h192.8c8.3 0 15 6.7 15 15s-6.7 15-15 15zm64.3-160.7c-8.3 0-15-6.7-15-15s6.7-15 15-15 15 6.7 15 15-6.7 15-15 15z"/></svg>{{ $off }}% Off</span>
    @endif
    <div class="flex flex-1 flex-col p-5">
        @if($p->booked_month)
            <p class="flex items-center gap-1 text-[0.875rem] uppercase leading-[1.5] tracking-[.06em] text-brand-navy">
                <svg viewBox="0 0 384 512" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M0 48V487.7C0 501.1 10.9 512 24.3 512c5 0 9.9-1.5 14-4.4L192 400 345.7 507.6c4.1 2.9 9 4.4 14 4.4c13.4 0 24.3-10.9 24.3-24.3V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48z"/></svg>
                {{ $p->booked_month }} people booked this month
            </p>
        @endif
        @if($route)
            {{-- rail card: the title has its own full-width line (as on the other cards); the price sits on the right of the Customer Reviews row (on phones, beside the title) --}}
            <div @class(['max-md:flex max-md:items-center max-md:justify-between max-md:gap-4' => $compact, 'mt-[33px]' => $p->booked_month, 'max-md:mt-[30px]' => $compact && $p->booked_month])>
            <h3 @class(['text-[1.25rem] font-semibold capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]', 'max-md:min-w-0 max-md:flex-1 max-md:text-[1rem] max-md:tracking-[.03em]' => $compact])><a href="{{ $p->url() }}" class="hover:text-brand-red">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
            @if($compact)<div class="shrink-0 md:hidden"><x-gst-package-price :package="$p" :off="$off"/></div>@endif
            </div>
            @if($p->review_count)
                <div @class(['mt-5 flex items-end justify-between gap-4', 'max-md:mt-[30px]' => $compact])>
                <p class="flex items-center gap-1 pb-0.5 text-[0.875rem] capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]">
                    <svg viewBox="0 0 576 512" class="size-4 shrink-0 text-[#e7ac22]" fill="currentColor" aria-hidden="true"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                    {{ $p->review_count }} Customer Reviews
                </p>
                <div @class(['max-md:hidden' => $compact])><x-gst-package-price :package="$p" :off="$off"/></div>
                </div>
            @endif
            <p class="mt-[25px] text-[1rem] font-semibold leading-[1.2] tracking-[.06em]">Tour Locations:</p>
            <p class="mt-5 line-clamp-2 text-[1.125rem] leading-[27px] text-brand-navy" aria-label="Tour locations: {{ implode(', ', $route) }}">
                @foreach($route as $place)
                    <span class="whitespace-nowrap"><img src="/images/site/pkg-route-pin.svg" alt="" width="12" height="16" class="mr-[5px] inline-block align-[-2px]">{{ $place }}@unless($loop->last)<img src="/images/site/pkg-route-arrow.svg" alt="" width="22" height="15" class="ml-px inline-block align-[-1px]">@endunless</span>
                @endforeach
            </p>
        @else
        {{-- title on its own full-width line; the price sits on the right of the Customer Reviews row --}}
        <div @class(['max-md:flex max-md:items-center max-md:justify-between max-md:gap-4' => $compact, 'mt-[33px]' => $p->booked_month, 'max-md:mt-[30px]' => $compact && $p->booked_month])>
        <h3 @class(['text-[1.25rem] font-semibold capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]', 'max-md:min-w-0 max-md:flex-1 max-md:text-[1rem] max-md:tracking-[.03em]' => $compact])><a href="{{ $p->url() }}" class="hover:text-brand-red">{{ \Illuminate\Support\Str::title($p->title) }}</a></h3>
        @if($compact)<div class="shrink-0 md:hidden"><x-gst-package-price :package="$p" :off="$off"/></div>@endif
        </div>
        @if($p->review_count)
            {{-- Customer Reviews left, the price on the right --}}
            <div @class(['mt-5 flex items-end justify-between gap-4', 'max-md:hidden' => $compact])>
            <p class="flex items-center gap-1 pb-0.5 text-[0.875rem] capitalize leading-[1.5] tracking-[.06em] text-[#1f2a44]">
                <svg viewBox="0 0 576 512" class="size-4 shrink-0 text-[#e7ac22]" fill="currentColor" aria-hidden="true"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                {{ $p->review_count }} Customer Reviews
            </p>
            <x-gst-package-price :package="$p" :off="$off"/>
            </div>
        @endif
        @if($incl)
            <div @class(['max-md:hidden' => $compact])>
            <p class="mt-[25px] text-[1rem] font-semibold leading-[1.2] tracking-[.06em]">Package Inclusions:</p>
            <ul class="mt-3 grid grid-cols-2 gap-y-2 text-[0.9375rem]">
                @foreach(array_slice($incl, 0, 4) as $i)
                    <li class="flex items-start gap-1 pr-2 leading-[1.5]"><x-icon name="check" class="mt-[0.2em] size-4 shrink-0 text-brand-navy"/>{{ $i }}</li>
                @endforeach
            </ul>
            </div>
        @endif
        @endif
        <div class="mt-auto flex items-end justify-between gap-4 pt-[25px]">
        <a href="{{ $p->url() }}" class="inline-flex items-center gap-1 pb-0.5 text-[0.875rem] font-semibold leading-none tracking-[.06em] {{ $route ? 'text-brand-red hover:text-brand-red-dark' : 'text-[#5f656d] hover:text-brand-red' }}">More Info<span class="sr-only"> about {{ $p->title }}</span>
            <svg viewBox="0 0 24 24" class="size-[15px]" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h17M16 8l4 4-4 4"/></svg></a>
        @unless($p->review_count)<div @class(['max-md:hidden' => $compact])><x-gst-package-price :package="$p" :off="$off"/></div>@endunless
        </div>
        <button type="button" class="btn btn-primary mt-7 w-full !py-[14px] !text-[1.25rem] !font-light" data-title="Get a quote: {{ $p->title }}"
                @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get a Quote</button>
    </div>
</article>
