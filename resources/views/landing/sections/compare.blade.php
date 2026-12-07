{{-- "Why travelers choose Go Swiss Tours": centred heading, then With us (dark, photo) vs Doing it yourself (pale). --}}
<section class="bg-white" aria-labelledby="cmp-{{ $n }}">
    <div class="container-x py-16 lg:py-20">
        @include('partials.gst.heading', ['id' => "cmp-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
    </div>
    <div class="grid lg:grid-cols-2">
        <div class="relative isolate overflow-hidden px-6 py-14 text-white sm:px-12 lg:pl-[max(2.5rem,calc((100vw-80rem)/2+1.5rem))]">
            @if(! empty($s['image']))<x-picture :path="$s['image']" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
            <div class="absolute inset-0 -z-10 bg-[#2b4565]/90" aria-hidden="true"></div>
            <p class="inline-flex items-center gap-1.5 text-[0.875rem] leading-[1.6] tracking-[.03em]"><x-icon name="check" class="size-3.5 text-[#7cc0ea]"/> 240+ Five-Star Travelers</p>
            <h3 class="mt-2 text-[1.4375rem] font-bold leading-[1.2] tracking-[.06em]">{{ $s['us_title'] ?? 'With Go Swiss Tours' }}</h3>
            <ul class="mt-6 max-w-xl space-y-3">
                @foreach($s['us'] ?? [] as [$t, $sub])
                    <li class="flex gap-3 rounded border border-white/25 bg-white/10 px-4 py-3">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-sm bg-white text-[#2b4565]"><x-icon name="check" class="size-3.5"/></span>
                        <span><span class="block font-display text-[1.25rem] font-medium leading-[1.2] tracking-[1px]">{{ $t }}</span><span class="block text-[1rem] leading-[1.5] text-white/80">{{ $sub }}</span></span>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn-pill mt-8 w-full max-w-xl" @click="$store.modal.show()">Start Your Journey Today <x-icon name="arrow-right" class="size-4"/></button>
        </div>
        <div class="saltire bg-[#c7ddec] px-6 py-14 sm:px-12 lg:pr-[max(2.5rem,calc((100vw-80rem)/2+1.5rem))]">
            <p class="inline-flex items-center gap-1.5 text-[0.875rem] leading-[1.6] tracking-[.03em] text-ink"><x-icon name="calendar" class="size-3.5 text-brand-red"/> The DIY Travel Problem</p>
            <h3 class="mt-2 text-[1.4375rem] font-bold leading-[1.2] tracking-[.06em] text-ink">Doing it <span class="italic text-brand-blue">Yourself</span></h3>
            <ul class="mt-6 max-w-xl space-y-3">
                @foreach($s['diy'] ?? [] as [$t, $sub])
                    <li class="flex gap-3 rounded bg-white px-4 py-3 shadow-sm">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-sm bg-brand-red text-white"><x-icon name="x" class="size-3.5"/></span>
                        <span><span class="block font-display text-[1.25rem] font-medium leading-[1.2] tracking-[1px] text-ink">{{ $t }}</span><span class="block text-[1rem] leading-[1.5] text-ink-soft">{{ $sub }}</span></span>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn-pill mt-8 w-full max-w-xl" @click="$store.modal.show()">Let Us Handle Everything <x-icon name="arrow-right" class="size-4"/></button>
        </div>
    </div>
</section>
