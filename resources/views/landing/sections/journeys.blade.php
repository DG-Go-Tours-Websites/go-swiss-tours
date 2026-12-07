{{-- Three photo cards ("Three unforgettable self-drive journeys", "Choose your travel style" ...). A carousel on phones. --}}
<section class="bg-brand-sky-light py-16 lg:py-24" aria-labelledby="jr-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "jr-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-auto md:grid md:max-w-6xl md:grid-cols-3 md:gap-5 md:overflow-visible md:px-0 md:pb-0">
            @foreach($s['items'] ?? [] as $it)
                <article class="flex w-[85%] shrink-0 snap-center flex-col overflow-hidden rounded-lg bg-white shadow-lg md:w-auto">
                    <div class="aspect-[16/10] overflow-hidden bg-brand-sky">@if(! empty($it['image']))<x-picture :path="$it['image']" sizes="(min-width: 768px) 24rem, 100vw" class="h-full w-full object-cover"/>@endif</div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="text-xl font-bold text-ink">{{ $it['title'] }}</h3>
                        @if(! empty($it['sub']))<p class="mt-1 text-[0.85rem] italic text-brand-blue">{{ $it['sub'] }}</p>@endif
                        @if(! empty($it['best']))<p class="mt-4 text-[0.6rem] font-bold uppercase tracking-[0.16em] text-ink-soft">Best for</p><p class="text-[0.72rem] font-bold uppercase tracking-wide text-brand-red">{{ $it['best'] }}</p>@endif
                        <p class="mt-4 text-[0.88rem] leading-relaxed text-ink-soft">{{ $it['text'] }}</p>
                        <ul class="mt-4 space-y-1.5 text-[0.82rem] text-ink">
                            @foreach($it['list'] ?? [] as $li)<li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 text-brand-blue"/>{{ $li }}</li>@endforeach
                        </ul>
                        <div class="mt-auto grid gap-3 pt-6 md:grid-cols-2">
                            <button type="button" class="btn btn-primary btn-sm" data-title="Get a quote: {{ $it['title'] }}" data-prefill="Interested in: {{ $it['title'] }}." @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a Quote</button>
                            <button type="button" class="btn btn-outline-blue btn-sm" data-title="Ask us a question" data-prefill="Question about {{ $it['title'] }}: " @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask a Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
