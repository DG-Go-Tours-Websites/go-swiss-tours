{{-- Early-bird pricing band over a photo. --}}
<section class="relative isolate overflow-hidden py-24 text-white lg:py-32" aria-labelledby="eb-{{ $n }}">
    @if(! empty($s['image']))<x-picture :path="$s['image']" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#22394d]/95 via-[#22394d]/70 to-transparent max-lg:bg-[#22394d]/70" aria-hidden="true"></div>
    <div class="container-x">
        <div class="mobile-center max-w-md">
            <p class="gst-eyebrow on-dark"><span class="dot"></span>{{ $s['eyebrow'] ?? 'Early-bird pricing' }}</p>
            <h2 id="eb-{{ $n }}" class="mt-4 text-4xl font-extrabold leading-tight sm:text-5xl">{{ $s['title'] ?? '' }}@if(! empty($s['accent']))<span class="block font-normal italic"><span class="underline decoration-brand-red decoration-2 underline-offset-[0.2em]">{{ $s['accent'] }}</span></span>@endif</h2>
            @if(! empty($s['text']))<p class="mt-5 font-semibold leading-relaxed">{{ $s['text'] }}</p>@endif
            <button type="button" class="btn-pill mt-8" data-title="Early-bird pricing" data-prefill="I'd like to know how to save with early-bird pricing." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $s['button'] ?? 'Learn how to save up to 25%' }}</button>
            @if(! empty($s['note']))<p class="mt-4 inline-flex items-center gap-1.5 text-[0.7rem] text-white/80"><x-icon name="shield" class="size-3.5"/> {{ $s['note'] }}</p>@endif
        </div>
    </div>
</section>
