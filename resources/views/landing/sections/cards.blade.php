{{-- Link cards (Coach Tours hub: Scotland Tours / Scotland and Ireland). --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="cd-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "cd-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <div class="mx-auto mt-12 grid max-w-4xl gap-6 md:grid-cols-2">
            @foreach($s['items'] ?? [] as $it)
                <article class="flex flex-col overflow-hidden bg-[#f4f4f4] shadow-md">
                    <a href="{{ $it['url'] }}" class="block aspect-[16/10] overflow-hidden" tabindex="-1" aria-hidden="true">@if(! empty($it['image']))<x-picture :path="$it['image']" sizes="(min-width: 768px) 28rem, 100vw" class="h-full w-full object-cover"/>@endif</a>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-xl font-bold text-ink"><a href="{{ $it['url'] }}" class="hover:text-brand-blue">{{ $it['title'] }}</a></h3>
                        <p class="mt-3 text-[0.9rem] leading-relaxed text-ink-soft">{{ $it['text'] }}</p>
                        <div class="mt-auto flex items-center justify-between gap-3 pt-6">
                            <button type="button" class="btn btn-primary btn-sm" data-title="Get a quote: {{ $it['title'] }}" data-prefill="Interested in: {{ $it['title'] }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                            <a href="{{ $it['url'] }}" class="inline-flex items-center gap-1 text-[0.8rem] font-semibold text-brand-blue">More info <span class="sr-only">about {{ $it['title'] }}</span><x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
