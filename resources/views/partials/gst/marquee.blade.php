{{-- Endless auto-scrolling photo strip ("Discover the Best of Switzerland").
     $items = [[path, label], ...]. The set is rendered twice (second copy hidden from screen readers)
     and the track slides by exactly one set, so the loop has no seam. Pauses on hover/focus;
     with reduced motion it stops and becomes a normal swipe row. Fade at both edges via .gst-marquee mask. --}}
@php $items = array_values(array_filter($items ?? [], fn ($i) => ! empty($i[0]))); @endphp
@if($items)
<div class="gst-marquee mt-10" style="--marquee-duration: {{ max(20, count($items) * 7) }}s">
    <div class="gst-marquee-track">
        @foreach([false, true] as $copy)
            @foreach($items as [$path, $label])
                <figure class="relative mr-3 h-60 w-[80vw] shrink-0 overflow-hidden rounded-xl sm:w-[26rem] lg:h-72" @if($copy) aria-hidden="true" @endif>
                    <x-picture :path="$path" :alt="$copy ? '' : null" sizes="(min-width: 640px) 26rem, 80vw" class="h-full w-full object-cover"/>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0a1722]/85 to-transparent px-4 pb-3 pt-10 text-left font-semibold text-white">{{ $label }}</figcaption>
                </figure>
            @endforeach
        @endforeach
    </div>
</div>
@endif
