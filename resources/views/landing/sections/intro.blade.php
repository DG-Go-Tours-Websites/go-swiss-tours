{{-- Photo left, text right: eyebrow, heading, paragraphs, check list (or the "More reasons" box), button. The check list is hidden on phones. --}}
<section class="saltire bg-white py-16 lg:py-24" aria-labelledby="intro-{{ $n }}">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div class="relative">
            @if(! empty($s['image']))<x-picture :path="$s['image']" sizes="(min-width: 1024px) 40rem, 100vw" class="aspect-[4/3] max-h-[38rem] w-full rounded-2xl object-cover shadow-xl sm:aspect-[5/4] lg:aspect-[4/5]"/>@endif
            @if(! empty($s['image2']))<x-picture :path="$s['image2']" sizes="16rem" class="absolute -bottom-8 -right-4 hidden w-60 rounded-xl border-4 border-white object-cover shadow-xl sm:block"/>@endif
        </div>
        <div>
            @include('partials.gst.heading', ['id' => "intro-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'center' => false])
            <div class="mt-6 space-y-4 text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink">
                @foreach($s['paras'] ?? [] as $para)<p>{{ $para }}</p>@endforeach
            </div>
            @if(! empty($s['checks']))
                <ul class="mt-8 max-w-xl divide-y divide-gray-200 max-md:hidden">
                    @foreach($s['checks'] as [$t, $sub])
                        <li class="flex gap-3 py-4">
                            <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full border border-brand-blue text-brand-blue"><x-icon name="check" class="size-3"/></span>
                            <span><span class="block text-[0.95rem] font-bold text-ink">{{ $t }}</span><span class="mt-1 block text-[0.85rem] leading-relaxed text-ink-soft">{{ $sub }}</span></span>
                        </li>
                    @endforeach
                </ul>
            @endif
            @if(! empty($s['reasons']))<div class="mt-8 max-w-sm">@include('partials.gst.reasons')</div>@endif
            @if(! empty($s['button']))<button type="button" class="btn-pill mt-8" @click="$store.modal.show()">{{ $s['button'] }} <x-icon name="arrow-right" class="size-4"/></button>@endif
        </div>
    </div>
</section>
