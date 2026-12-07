{{-- Pale blue band with saltire shapes: "Want a fully customized ... tour?" --}}
<section class="saltire bg-[#e7f6ff] py-16 text-center lg:py-20" aria-labelledby="cu-{{ $n }}">
    <div class="container-x max-w-3xl">
        @include('partials.gst.heading', ['id' => "cu-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        @if(! empty($s['button']))
            <button type="button" class="btn-pill mt-8" data-title="Build my custom tour" data-prefill="I'd like a fully customized tour." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">{{ $s['button'] }} <x-icon name="arrow-right" class="size-4"/></button>
        @endif
    </div>
</section>
