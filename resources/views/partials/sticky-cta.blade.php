{{-- "Consult with our Travel Specialists" bar, as on every goswisstours.com page (`.sticky-footer-cta`, measured 2026-12-08 at 1440px):
     fixed to the bottom of the screen on desktop, #f5f5f5, 70px tall, shadow 0 -5px 10px rgba(0,0,0,.14); hidden at the top of the page and
     slides up once the visitor scrolls. Columns in the 1290px container: text (Gilda 22px, 37.5%), phone (Gilda 28px, 500), then the red
     Request a Quote button (Tenor 18px light, 2.16px tracking, 50px). On a package page the button asks for a quote for that package.
     Phones keep `partials/mobile-cta` instead. --}}
@php
    $ctaPackage = isset($package) && $package instanceof \App\Models\Package ? $package : null;
    $ctaPhone = $site['phone'] ?? null;
@endphp
{{-- keeps the footer's copyright bar clear of the fixed bar at the very bottom of the page --}}
<div class="hidden h-[70px] lg:block" aria-hidden="true"></div>
<div x-data="{ on: false }" x-init="on = window.scrollY > 300" @scroll.window.throttle.100ms="on = window.scrollY > 300"
     x-show="on" x-cloak
     x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
     x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full opacity-0"
     class="fixed inset-x-0 bottom-0 z-40 hidden bg-[#f5f5f5] shadow-[0_-5px_10px_rgb(0_0_0/.14)] lg:block" data-sticky-cta>
    <div class="container-x grid h-[70px] max-w-[calc(1290px+3rem)] grid-cols-[37.5%_29.6%_auto] items-center gap-x-[9px]">
        <p class="font-display text-[1.25rem] leading-[22px] tracking-[1.32px] text-brand-navy xl:text-[1.375rem]">Consult with our Travel Specialists at</p>
        <p>@if($ctaPhone)<a href="tel:{{ preg_replace('/[^+\d]/', '', $ctaPhone) }}" class="whitespace-nowrap font-display text-[1.75rem] font-medium leading-[42px] text-brand-navy transition-colors hover:text-brand-red">{{ ($site['phone_display'] ?? null) ?: $ctaPhone }}</a>@endif</p>
        @if($ctaPackage)
            <button type="button" class="btn btn-primary h-[50px] shrink-0 justify-self-start !px-[15px] !py-0 font-light uppercase !tracking-[2.16px] xl:!px-[30px]" data-title="Get a quote: {{ $ctaPackage->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $ctaPackage->id }}, ...$el.dataset})">Request a Quote <x-icon name="arrow-right" class="ml-2 size-5"/></button>
        @else
            <button type="button" class="btn btn-primary h-[50px] shrink-0 justify-self-start !px-[15px] !py-0 font-light uppercase !tracking-[2.16px] xl:!px-[30px]"
                    @click="$store.modal.show()">Request a Quote <x-icon name="arrow-right" class="ml-2 size-5"/></button>
        @endif
    </div>
</div>
