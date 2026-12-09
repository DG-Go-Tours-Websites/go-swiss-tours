@props(['path' => null, 'alt' => null, 'sizes' => '100vw', 'priority' => false, 'class' => '', 'hires' => false, 'defer' => false])
@php $m = \App\Models\Media::forPath($path); @endphp
@if($m)
    {{-- default src is 1920px (hires: 2560px); browsers pick from srcset up to 3840px.
         defer: no src until the photo is near the screen (initDeferImages in app.js), so a long page does not fetch every photo at load --}}
    @php $src = $m->url($hires ? max(array_filter($m->widths, fn ($w) => $w <= 2560) ?: [max($m->widths)]) : max(array_filter($m->widths, fn ($w) => $w <= 1920) ?: [min($m->widths)])); @endphp
    <img @if($defer) data-defer data-src="{{ $src }}" data-srcset="{{ $m->srcset() }}" @else src="{{ $src }}" srcset="{{ $m->srcset() }}" @endif sizes="{{ $sizes }}"
         width="{{ $m->width }}" height="{{ $m->height }}" alt="{{ $alt ?? $m->alt }}"
         @if($priority) fetchpriority="high" loading="eager" @elseif($defer) decoding="async" @else loading="lazy" fetchpriority="low" @endif @unless($defer) decoding="async" @endunless class="{{ $class }}">
@else
    {{-- No image uploaded yet: clearly labelled placeholder --}}
    <div class="{{ $class }} bg-brand-sky grid place-items-center text-ink-soft text-sm font-bold" role="img" aria-label="Image placeholder">[Image placeholder]</div>
@endif
