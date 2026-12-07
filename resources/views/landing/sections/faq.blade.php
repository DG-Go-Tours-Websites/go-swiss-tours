{{-- "Your Questions, Answered": native <details> so it works without JavaScript. --}}
<section class="bg-white bg-[radial-gradient(rgb(0_0_0/0.07)_1px,transparent_1px)] [background-size:14px_14px] py-16 lg:py-24" aria-labelledby="faq-{{ $n }}" id="faq">
    <div class="container-x max-w-3xl">
        @include('partials.gst.heading', ['id' => "faq-$n", 'eyebrow' => $s['eyebrow'] ?? 'Frequently Asked Question', 'title' => $s['title'] ?? 'Your Questions,', 'accent' => $s['accent'] ?? 'Answered'])
        <div class="mt-10 space-y-3">
            @foreach($s['items'] ?? [] as [$q, $a])
                <details class="group bg-[#f2f2f2]">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-3.5 font-display text-[1.125rem] font-semibold leading-[1.5] text-ink">
                        <span>{{ $q }}</span>
                        <span class="grid size-6 shrink-0 place-items-center rounded-full border border-brand-red text-brand-red transition-transform group-open:rotate-90"><x-icon name="arrow-right" class="size-3"/></span>
                    </summary>
                    <p class="px-4 pb-4 text-[1rem] leading-[1.6] text-ink-soft">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
