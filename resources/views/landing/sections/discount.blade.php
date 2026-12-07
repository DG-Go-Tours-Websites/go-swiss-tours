{{-- Organizer / honeymoon discount band. --}}
@php
    $eyebrow = $s['eyebrow'] ?? 'Organizer Discount';
    $prefill = "I'd like to claim the ".strtolower($eyebrow).'.';
@endphp
<x-discount-band id="dc-{{ $n }}" :eyebrow="$eyebrow" :title="$s['title'] ?? ''" :accent="$s['accent'] ?? null" :stacked="true"
    :button="$s['button'] ?? 'Claim Your Discount'" :modal-title="$s['eyebrow'] ?? 'Claim your discount'" :prefill="$prefill">{{ $s['text'] ?? '' }}</x-discount-band>
