{{-- Special offer band, as on goswisstours.com: #fcfbf8 section, navy card with the offer photo on the left (cable car, torn-paper right edge,
     anchored right so the tear shows) and the red "Get $1000 Off" badge (public/images/site/offer-badge.png),
     title, text and an outlined button on the right. Used on the home page and the landing pages. --}}
@props(['id', 'eyebrow' => null, 'title' => '', 'accent' => null, 'stacked' => false, 'button' => 'Claim Your Discount', 'modalTitle', 'prefill', 'pad' => 'py-10 lg:py-14'])
@php $offer = \App\Models\Media::byStem('gst-offer'); @endphp
<section {{ $attributes->class('discount-band relative z-[1] bg-[#fcfbf8] '.$pad) }} aria-labelledby="{{ $id }}">
    <div class="container-x">
        <div class="grid items-center overflow-hidden bg-brand-navy text-white md:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            <div class="relative aspect-[16/10] md:aspect-auto md:h-full md:min-h-[17rem]">
                @if($offer)<x-picture :path="$offer->path" sizes="(min-width: 768px) 40vw, 100vw" class="h-full w-full object-cover object-right"/>@endif
                {{-- red "Get $1000 Off" starburst with a torn-paper rim, on the photo's torn right edge (as on the source) --}}
                <img src="{{ asset('images/site/offer-badge.png') }}" alt="Get $1000 off" width="160" height="160" loading="lazy" class="absolute right-0 top-1/2 size-28 -translate-y-1/2 sm:size-40">
            </div>
            <div class="mobile-center-md px-6 py-8 md:px-10 lg:px-14">
                @if($eyebrow)<p class="gst-eyebrow on-dark">{{ $eyebrow }}</p>@endif
                <h2 id="{{ $id }}" class="text-[1.6rem] font-medium leading-[1.2] tracking-[.1em] sm:text-[2.8125rem]">{{ $title }} @if($accent)<span @class(['block' => $stacked])>{{ $accent }}</span>@endif</h2>
                @if(! $slot->isEmpty())<p class="mt-4 text-[1.125rem] leading-[1.8] text-white">{{ $slot }}</p>@endif
                <button type="button" class="btn btn-outline-light mt-6 text-[1.125rem] sm:text-[1.375rem]" data-title="{{ $modalTitle }}" data-prefill="{{ $prefill }}" @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $button }}</button>
            </div>
        </div>
    </div>
</section>
