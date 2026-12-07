{{-- Info cards (honeymoon, luxury, ... landing pages): [title, text, [three checks]]. --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="cd-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "cd-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <div class="mx-auto mt-12 grid max-w-6xl gap-6 md:grid-cols-3">
            @foreach($s['items'] ?? [] as [$title, $text, $checks])
                <article class="flex flex-col bg-brand-mist p-6 shadow-md">
                    <h3 class="text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-3 text-[0.9rem] leading-relaxed text-ink-soft">{{ $text }}</p>
                    @if($checks)
                        <ul class="mt-4 space-y-2 text-[0.85rem] font-semibold">
                            @foreach($checks as $c)<li class="flex items-center gap-2"><x-icon name="check" class="size-4 text-brand-red"/>{{ $c }}</li>@endforeach
                        </ul>
                    @endif
                    <div class="mt-auto pt-6">
                        <button type="button" class="btn btn-primary btn-sm" data-title="Get a quote: {{ $title }}" data-prefill="Interested in: {{ $title }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
