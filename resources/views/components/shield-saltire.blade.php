{{-- Faint shield saltire decoration, as on goswisstours.com. Position it with .discount-shield-left / -right. --}}
@props(['id'])
<svg {{ $attributes->class('discount-shield') }} viewBox="0 0 200 200" aria-hidden="true" focusable="false">
    <clipPath id="{{ $id }}"><path d="M100,8 L180,30 V110 Q180,160 100,192 Q20,160 20,110 V30 Z"/></clipPath>
    <path d="M100,8 L180,30 V110 Q180,160 100,192 Q20,160 20,110 V30 Z" fill="#046cac"/>
    <path d="M20,30 L180,192 M180,30 L20,192" stroke="#fff" stroke-width="22" clip-path="url(#{{ $id }})"/>
</svg>
