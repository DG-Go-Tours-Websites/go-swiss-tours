{{-- Organizer / honeymoon discount band, as on goswisstours.com: gradient + two faint shield saltires that
     spill into the neighbouring sections (so only the x axis is clipped). --}}
@props(['id', 'eyebrow' => 'Organizer Discount', 'title' => '', 'accent' => null, 'stacked' => false, 'button' => 'Claim Your Discount', 'modalTitle', 'prefill'])
<section {{ $attributes->class('discount-band relative z-[1] overflow-x-clip bg-[linear-gradient(180deg,#fff_0%,#eaf3f9_35%,#eaf3f9_65%,#fff_100%)] py-20') }} aria-labelledby="{{ $id }}">
    <div class="relative mx-auto max-w-[1390px] px-5">
        @foreach(['left', 'right'] as $side)
            <x-shield-saltire :id="$id.'-'.$side" :class="'discount-shield-'.$side"/>
        @endforeach
        <div class="relative grid items-center gap-8 md:grid-cols-[2fr_1fr] lg:grid-cols-[1fr_2fr_1fr] lg:gap-0">
            <div class="mobile-center-md lg:col-start-2">
                <p class="gst-eyebrow"><span class="dot"></span>{{ $eyebrow }}</p>
                <h2 id="{{ $id }}" class="mt-4 text-2xl font-bold sm:text-4xl">{{ $title }} @if($accent)<span @class(['block' => $stacked])><span class="gst-accent">{{ $accent }}</span></span>@endif</h2>
                @if(! $slot->isEmpty())<p class="mt-5 text-base font-light leading-relaxed text-ink [&_strong]:font-medium">{{ $slot }}</p>@endif
                <ul class="mt-7 flex flex-wrap gap-x-5 gap-y-1 text-[0.8rem] text-ink">
                    @foreach(['25% deposit secures your dates', 'Free consultation', 'Fully protected'] as $x)<li class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-3.5 text-brand-blue"/>{{ $x }}</li>@endforeach
                </ul>
            </div>
            <div class="text-center">
                <button type="button" class="btn-pill" data-title="{{ $modalTitle }}" data-prefill="{{ $prefill }}" @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $button }}</button>
            </div>
        </div>
    </div>
</section>
