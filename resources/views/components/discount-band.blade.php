{{-- Special offer band, as on goswisstours.com: cream section, navy card with the offer photo on the left (cable car + "Get $1,000 Off" badge),
     title, text and an outlined button on the right. Used on the home page and the landing pages. --}}
@props(['id', 'eyebrow' => null, 'title' => '', 'accent' => null, 'stacked' => false, 'button' => 'Claim Your Discount', 'modalTitle', 'prefill'])
@php $offer = \App\Models\Media::byStem('gst-offer'); @endphp
<section {{ $attributes->class('discount-band relative z-[1] bg-[#f8f7f0] py-10 lg:py-14') }} aria-labelledby="{{ $id }}">
    <div class="container-x">
        <div class="grid items-center overflow-hidden bg-brand-navy text-white md:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            <div class="aspect-[16/10] md:aspect-auto md:h-full md:min-h-[17rem]">
                @if($offer)<x-picture :path="$offer->path" sizes="(min-width: 768px) 40vw, 100vw" class="h-full w-full object-cover"/>@endif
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
