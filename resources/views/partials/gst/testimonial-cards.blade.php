{{-- Testimonial cards in the goswisstours.com style: white card, red quote corner, round photo, name, date, stars.
     Vars: $testimonials (collection), $limit (default 3), $title (optional heading), $titleTag (h2 default; h1 on /testimonials), $tint (default true: #f3faff next to white sections; false = always white) --}}
@php $list = $testimonials->take($limit ?? 3); @endphp
@if($list->isNotEmpty())
{{-- data-tint-near-white: app.js (initTintNearWhite) turns the background #f3faff when the section above or below is white --}}
<section class="bg-white py-14" @if($tint ?? true) data-tint-near-white @endif aria-label="What our travelers say">
    <div class="container-x">
        @if(! empty($title))@php $tt = $titleTag ?? 'h2'; @endphp<{{ $tt }} class="mb-10 text-center text-2xl font-extrabold sm:text-3xl">{!! $title !!}</{{ $tt }}>@endif
        <div data-carousel="md" class="-mx-4 flex snap-x snap-mandatory gap-6 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($list as $r)
                <figure class="relative w-[85%] shrink-0 snap-center overflow-hidden bg-white px-6 pb-8 pt-7 text-center shadow-[4px_6px_14px_rgb(0_0_0/0.18)] md:w-auto">
                    <span class="absolute -right-3 -top-3 grid size-20 place-items-end rounded-bl-full bg-brand-red pb-4 pr-6 text-3xl font-serif text-white" aria-hidden="true">”</span>
                    @if($r->photo)<x-picture :path="$r->photo" :alt="''" sizes="56px" class="mx-auto size-14 rounded-full object-cover"/>@else<span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-sky text-lg font-bold text-brand-blue">{{ mb_substr($r->name, 0, 1) }}</span>@endif
                    <figcaption class="mt-3"><span class="block font-display text-[1.125rem] font-bold leading-none text-brand-blue">{{ $r->name }}</span>@if($r->source)<span class="block text-sm text-ink-soft">{{ $r->source }}</span>@endif</figcaption>
                    <p class="mt-3 text-brand-gold" aria-label="5 out of 5 stars">★★★★★</p>
                    <blockquote class="mt-3 text-[1rem] leading-[1.8] tracking-[.03em] text-ink-soft">{{ trim($r->quote, '“”" ') }}</blockquote>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
