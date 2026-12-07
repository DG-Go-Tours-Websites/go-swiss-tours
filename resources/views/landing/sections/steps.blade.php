{{-- "How it works": three steps on a dark background. --}}
<section class="bg-[radial-gradient(at_12%_8%,rgb(61 113 150/0.32),transparent_55%),radial-gradient(at_88%_92%,rgb(178 86 64/0.16),transparent_55%),linear-gradient(#0f2230,#0a1722)] py-16 text-center text-white lg:py-24" aria-labelledby="st-{{ $n }}">
    <div class="container-x max-w-6xl">
        @include('partials.gst.heading', ['id' => "st-$n", 'eyebrow' => $s['eyebrow'] ?? 'How it works', 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null, 'dark' => true])
        <ol data-carousel="md" data-carousel-light class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:mt-14 md:grid md:grid-cols-3 md:gap-5 md:overflow-visible md:px-0">
            @foreach($s['items'] ?? [] as $i => [$t, $sub])
                <li class="w-[85%] shrink-0 snap-center rounded-lg border border-white/10 md:w-auto bg-[radial-gradient(circle,transparent_20%,#203646_100%),repeating-linear-gradient(45deg,rgb(255_255_255/0.03)_0_1px,transparent_1px_20px)] px-6 py-10">
                    <span class="mx-auto grid size-12 place-items-center rounded-full border {{ $i === 1 ? 'border-brand-red text-brand-red' : 'border-brand-blue text-[#7cc0ea]' }}"><x-icon :name="['home', 'calendar', 'car'][$i % 3]" class="size-5"/></span>
                    <p class="mt-5 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/60">Step 0{{ $i + 1 }}/0{{ count($s['items']) }}</p>
                    <h3 class="mt-2 text-xl font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-[0.85rem] leading-relaxed text-white/80">{{ $sub }}</p>
                </li>
            @endforeach
        </ol>
        @if(! empty($s['button']))<button type="button" class="btn-pill mt-12" @click="$store.modal.show()">{{ $s['button'] }} <x-icon name="arrow-right" class="size-4"/></button>@endif
        @if(! empty($s['note']))<p class="mt-4 flex items-center justify-center gap-1.5 text-[0.7rem] text-white/80"><x-icon name="shield" class="size-3.5"/> {{ $s['note'] }}</p>@endif
    </div>
</section>
