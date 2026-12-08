@if(! empty($tour))
{{-- Tour type pages, as on goswisstours.com: cream #f8f7f0 band, 90px padding, photo left (5px corners) stretched to the text
     column's height, heading (45px, no eyebrow), text and a large Get Quote button; 40px gap, columns of 625px at 1440px. --}}
<section class="bg-[#f8f7f0] py-14 lg:py-[90px]" aria-labelledby="intro-{{ $n }}">
    <div class="container-x"><div class="mx-auto grid max-w-[1290px] gap-10 lg:grid-cols-2 lg:items-stretch">
        <div class="relative aspect-[3/2] overflow-hidden rounded-[5px] bg-brand-sky-light lg:aspect-auto lg:min-h-[340px]">
            @if(! empty($s['image']))<x-picture :path="$s['image']" sizes="(min-width: 1024px) 40rem, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
        </div>
        <div class="mobile-center self-center lg:px-2.5">
            <h2 id="intro-{{ $n }}" class="text-[2rem] font-bold leading-[1.1] tracking-[1px] text-ink lg:text-[2.8125rem]">{{ $s['title'] ?? '' }}@if(! empty($s['accent'])) {{ $s['accent'] }}@endif</h2>
            <div class="mt-5 space-y-4 text-[1.125rem] leading-[1.8] tracking-[.03em] text-ink-soft">
                @foreach($s['paras'] ?? [] as $para)<p>{{ $para }}</p>@endforeach
            </div>
            @if(! empty($s['button']))<button type="button" class="btn btn-primary btn-lg mt-11 min-w-[17rem] max-sm:min-w-0" @click="$store.modal.show()">{{ $s['button'] }}</button>@endif
        </div>
    </div></div>
</section>
@else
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
@endif
