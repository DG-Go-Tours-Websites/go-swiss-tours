{{-- Organizer / honeymoon discount band. --}}
@php
    $eyebrow = $s['eyebrow'] ?? 'Organizer Discount';
    $prefill = "I'd like to claim the ".strtolower($eyebrow).'.';
@endphp
@if(! empty($tour))
{{-- tour type pages: as on the home page (no eyebrow), 90px padding like the source --}}
<x-discount-band id="dc-{{ $n }}" :title="$s['title'] ?? ''" :button="$s['button'] ?? 'Get Offer Now!'" pad="py-10 lg:py-[90px]"
    modal-title="Get Offer Now" prefill="I'd like to claim the special offer on 2026 Switzerland tours.">{{ $s['text'] ?? '' }}</x-discount-band>
@else
<x-discount-band id="dc-{{ $n }}" :eyebrow="$eyebrow" :title="$s['title'] ?? ''" :accent="$s['accent'] ?? null" :stacked="true"
    :button="$s['button'] ?? 'Claim Your Discount'" :modal-title="$s['eyebrow'] ?? 'Claim your discount'" :prefill="$prefill">{{ $s['text'] ?? '' }}</x-discount-band>
@endif
