{{-- Dark navy split: "Why travellers choose ..." text and list on the left, photo on the right. --}}
<section class="bg-[linear-gradient(135deg,#0b2438,#14213d_60%,#2a2238)] py-16 text-white lg:py-24" aria-labelledby="why-{{ $n }}">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div>
            @include('partials.gst.heading', ['id' => "why-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'center' => false, 'dark' => true])
            @if(! empty($s['kicker']))<p class="mt-5 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-white/70">{{ $s['kicker'] }}</p>@endif
            @if(! empty($s['lead']))<p class="mt-3 text-lg font-semibold leading-relaxed">{{ $s['lead'] }}</p>@endif
            @foreach($s['paras'] ?? [] as $para)<p class="mt-3 text-[0.95rem] leading-relaxed text-white/85">{{ $para }}</p>@endforeach
            @if(! empty($s['list']))
                <ul class="mt-6 max-w-lg divide-y divide-white/15 border-y border-white/15">
                    @foreach($s['list'] as $i => $item)
                        @php [$head, $rest] = array_pad(explode(' — ', $item, 2), 2, null); @endphp
                        <li class="flex gap-3 py-3.5 text-[0.9rem] leading-relaxed text-white/85">
                            <span class="grid size-7 shrink-0 place-items-center rounded-md border border-white/20"><x-icon :name="['car', 'pin', 'document'][$i % 3]" class="size-3.5"/></span>
                            <span>@if($rest)<strong class="font-semibold text-white">{{ $head }}</strong> — {{ $rest }}@else{{ $item }}@endif</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            @foreach($s['after'] ?? [] as [$t, $sub])
                <p class="mt-6 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-white/70">{{ $t }}</p>
                <p class="mt-2 max-w-lg text-[0.95rem] leading-relaxed text-white/85">{{ $sub }}</p>
            @endforeach
            @if(! empty($s['button']))<button type="button" class="btn-pill mt-8" @click="$store.modal.show()">{{ $s['button'] }}</button>@endif
        </div>
        @if(! empty($s['image']))<x-picture :path="$s['image']" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-2xl"/>@endif
    </div>
</section>
