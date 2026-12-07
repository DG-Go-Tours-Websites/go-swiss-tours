{{-- goswisstours.com landing-page section heading (eyebrow 12px semibold, letter-spacing .18em, as on the source landings): eyebrow with red dot, H2 with an italic blue accent line underlined in red, intro.
     Vars: $id, $eyebrow, $title, $accent, $text, $center (bool), $dark (bool), $level (h2|h1) --}}
@php $center = $center ?? true; $dark = $dark ?? false; $tag = $level ?? 'h2'; @endphp
<div class="{{ $center ? 'mx-auto max-w-3xl text-center' : 'mobile-center max-w-2xl' }}">
    @if(! empty($eyebrow))<p class="gst-eyebrow !text-[0.75rem] !font-semibold !tracking-[.18em] {{ $center ? 'justify-center' : '' }} {{ $dark ? 'on-dark' : '' }}"><span class="dot"></span>{{ $eyebrow }}</p>@endif
    <{{ $tag }} @if(! empty($id)) id="{{ $id }}" @endif class="gst-h2 mt-4 !leading-[1.1] !tracking-[1px] {{ $dark ? '!text-white' : '' }}">{{ $title ?? '' }}@if(! empty($accent))<span class="block"><span class="gst-accent {{ $dark ? 'on-dark' : '' }}">{{ $accent }}</span></span>@endif</{{ $tag }}>
    @if(! empty($text))<p class="mt-5 text-[1.125rem] leading-[1.8] tracking-[.03em] {{ $dark ? 'font-semibold text-white/90' : 'text-ink' }}">{{ $text }}</p>@endif
</div>
