{{-- Package card price (right-aligned): crossed-out old price over the price, or "Get a quote". Used by <x-gst-package-card>. --}}
@props(['package', 'off' => null])
@php $p = $package; @endphp
<p {{ $attributes->merge(['class' => 'shrink-0 text-right']) }}>
    @if($p->price_from)
        @if($off)<span class="block font-[family-name:var(--font-nav)] text-[0.875rem] font-medium leading-none tracking-[1px] text-[#a3a3a3] line-through">${{ number_format($p->price_was) }}/pp</span>@endif
        <span @class(['block font-[family-name:var(--font-ui)] text-[1.3125rem] font-medium leading-none tracking-[1px] text-[#303b6d]', 'mt-[5px]' => $off])>${{ number_format($p->price_from) }}/pp</span>
    @else
        <span class="font-[family-name:var(--font-ui)] text-[1rem] text-[#303b6d]">Get a quote</span>
    @endif
</p>
