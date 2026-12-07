{{-- Four feature cards with round icons ("Why self-drive beats every other option", "The standards we hold" ...). A carousel on phones. --}}
@php $known = ['car', 'pin', 'book', 'headset', 'user', 'clock', 'shield', 'bus', 'check', 'calendar', 'home', 'star', 'diamond', 'chauffeur', 'document']; @endphp
<section class="saltire bg-white py-16 lg:py-24" aria-labelledby="ft-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "ft-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        <div data-carousel="sm" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:mx-auto sm:grid sm:max-w-6xl sm:grid-cols-2 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-4">
            @foreach($s['items'] ?? [] as $i => [$ic, $t, $sub])
                <div class="w-[80%] shrink-0 snap-center rounded-md border border-gray-200 bg-white p-5 shadow-sm sm:w-auto">
                    <span class="grid size-10 place-items-center rounded-full {{ $i % 2 ? 'bg-brand-red/10 text-brand-red' : 'bg-brand-sky text-brand-blue' }}"><x-icon :name="in_array($ic, $known, true) ? $ic : 'sparkle'" class="size-5"/></span>
                    <h3 class="mt-4 text-[1.25rem] font-semibold leading-[1.2] tracking-[1px] text-ink lg:text-[1.375rem]">{{ $t }}</h3>
                    <p class="mt-3 text-[1rem] leading-[1.5] text-ink-soft">{{ $sub }}</p>
                </div>
            @endforeach
        </div>
        @if(! empty($s['button']))<p class="mt-10 text-center"><button type="button" class="btn-pill" @click="$store.modal.show()">{{ $s['button'] }}</button></p>@endif
    </div>
</section>
