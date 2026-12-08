{{-- Phones only: Call and quote buttons pinned to the bottom of every public page. The spacer keeps the footer's
     last row visible above the bar. Sits under the header/mobile menu (z-40) and the popup form (z-60). --}}
@php $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? ''); @endphp
<div class="h-[calc(4.25rem+env(safe-area-inset-bottom))] bg-[#1e2231] md:hidden" aria-hidden="true"></div>
<nav aria-label="Quick contact" class="fixed inset-x-0 bottom-0 z-30 flex gap-2 border-t border-gray-200 bg-white px-3 pt-2.5 pb-[calc(0.625rem+env(safe-area-inset-bottom))] shadow-[0_-6px_18px_rgb(0_0_0/0.15)] md:hidden">
    @if($tel)
        <a href="tel:{{ $tel }}" class="btn btn-outline-blue btn-sm !min-h-12 min-w-0 flex-1 !px-2 !text-[0.875rem] !tracking-[.03em] whitespace-nowrap"><x-icon name="phone" class="size-4"/> {{ $site['phone_display'] ?: $site['phone'] }}</a>
    @endif
    <button type="button" class="btn btn-primary btn-sm !min-h-12 min-w-0 flex-1 !px-2 !text-[0.875rem] !tracking-[.03em]" @click="$store.modal.show()">Get Free Quote</button>
</nav>
