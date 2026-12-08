{{-- Meet Our Team, laid out like goswisstours.com/meet-our-team (measured 2026-12-08, 1440px): team photo hero with the large survey,
     then consultant cards, four per row (298px, 20px gaps, 40px between rows; 10px padding, 278x250 photo, name Gilda 20px uppercase,
     three lines of intro, small red "See More" that opens the profile pop-up), the Embark band and the quote band (no reviews,
     payments, partners or articles, as on the source). People: Admin > Team. --}}
@extends('layouts.inner', ['sidebar' => false, 'quoteOnly' => true])

@section('after')
    @if($members->isNotEmpty())
    <section class="bg-white py-14 lg:py-[110px]" aria-label="Our travel consultants">
        <div class="container-x" x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
            <ul class="mx-auto grid max-w-[1252px] gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($members as $m)
                    <li class="flex flex-col bg-white p-2.5 pb-5 shadow-[0_0_10px_0_rgb(0_0_0/0.15)]">
                        <div class="aspect-[278/250] overflow-hidden bg-brand-sky">
                            @if($m->image)<x-picture :path="$m->image" sizes="(min-width: 1024px) 18rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover object-top"/>
                            @else<span class="grid h-full w-full place-items-center text-brand-blue/60" aria-hidden="true"><x-icon name="users" class="h-20 w-20"/></span>@endif
                        </div>
                        <div class="flex flex-1 flex-col px-2.5 pt-[30px]">
                            <h2 class="text-[1.25rem] font-semibold uppercase leading-[1.2] tracking-[1px] text-brand-navy">{{ $m->name }}</h2>
                            @if($m->bio)<p class="mt-5 line-clamp-3 text-[1rem] font-light leading-[1.4] text-brand-navy">{{ $m->bio }}</p>@endif
                            <p class="mt-auto pt-5"><button type="button" class="btn btn-primary min-h-[39px] !px-[22px] !py-0 !text-[0.9375rem] !tracking-normal" @click="open = {{ $m->id }}" aria-haspopup="dialog">See More <span class="sr-only">about {{ $m->name }}</span></button></p>
                        </div>
                    </li>
                @endforeach
            </ul>

            @foreach($members as $m)
                @php
                    // The popup text copied from the source starts with the full name as a heading (and an empty photo figure):
                    // use that name as the popup title and drop both from the text.
                    $profile = (string) $m->profile;
                    $fullName = preg_match('#<h2[^>]*>(.*?)</h2>#s', $profile, $nm) ? trim(strip_tags($nm[1])) : $m->name;
                    $profile = trim(preg_replace(['#<h2[^>]*>.*?</h2>#s', '#<figure>\s*</figure>#'], '', $profile, 1));
                @endphp
                <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-brand-navy-dark/80 p-4 backdrop-blur-sm" @click.self="open = null"
                     role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
                    <div class="relative grid max-h-[90vh] w-full max-w-3xl overflow-y-auto bg-white shadow-2xl sm:grid-cols-[0.8fr_1.2fr]" @click.stop>
                        <button type="button" class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-navy shadow hover:bg-brand-gold" @click="open = null" aria-label="Close profile"><x-icon name="x" class="h-5 w-5"/></button>
                        <div class="relative min-h-56 bg-brand-sky sm:min-h-full">@if($m->image)<x-picture :path="$m->image" sizes="(min-width: 640px) 20rem, 92vw" class="absolute inset-0 h-full w-full object-cover object-top"/>@endif</div>
                        <div class="p-6 sm:p-8">
                            <h3 id="member-{{ $m->id }}-name" class="text-2xl font-bold text-brand-blue sm:text-3xl">{{ $fullName }}</h3>
                            @if($m->role)<p class="mt-1 text-xs font-bold uppercase tracking-[0.16em] text-ink-soft">{{ $m->role }}</p>@endif
                            <div class="gst-prose mt-5 text-[0.95rem]">
                                @if($profile !== '' && str_contains($profile, '<')){!! \App\Support\Html::clean($profile) !!}
                                @else @foreach(preg_split('/\R{2,}/', trim(($profile ?: (string) $m->bio))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach @endif
                            </div>
                            <button type="button" class="btn btn-primary mt-7" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                    @click="open = null; $store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }} a question</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- EMBARK ON YOUR NEXT ADVENTURE (shared with the home and tour type pages) --}}
    @include('partials.gst.embark')
@endsection
