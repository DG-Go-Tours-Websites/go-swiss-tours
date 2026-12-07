{{-- 6. OUR DIFFERENCE (dark, split layout) --}}
<section class="relative isolate overflow-hidden py-16 sm:py-24 bg-brand-navy text-white" aria-labelledby="why-title">
    <div class="container-x relative grid gap-14 lg:grid-cols-[0.8fr_1.2fr] ">
        <div>
            <p class="eyebrow text-brand-gold">Why {{ $site['brand_name'] }}</p>
            <h2 id="why-title" class="mt-4 text-white">{{ $page->text('why_title', 'Why travelers choose us') }}</h2>
            <span class="flag-rule" aria-hidden="true"></span>
            <p class="mt-5 text-base sm:text-lg text-white/85">{{ $page->text('why_intro', 'Switzerland is easier to enjoy when the planning is done for you.') }}</p>
            <button type="button" class="btn btn-primary mt-8" @click="$store.modal.show()">Start planning</button>
        </div>
        <ul data-carousel="sm" data-carousel-light class="-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-x-10 sm:gap-y-8 sm:overflow-visible sm:px-0 sm:pb-0 [&::-webkit-scrollbar]:hidden">
            @foreach([
                ['adjust', 'Choose how you travel', 'Drive yourself, relax with a private driver, join a coach tour, or ride the scenic railways.'],
                ['pin', 'Beyond the usual stops', 'Zurich, Lucerne, Zermatt, St. Moritz, Interlaken and the lakeside towns in between, planned around Switzerland’s scenic railways and mountain roads.'],
                ['check', 'Built around you', 'Tell us your dates, group size and budget and we shape the trip to fit.'],
                ['chat', 'A real person replies', 'Send your details and a member of the team follows up with your quote.'],
            ] as [$ic, $t, $d])
                <li class="w-[78%] shrink-0 snap-center rounded-xl border border-white/20 bg-white/10 p-5 sm:w-auto sm:shrink sm:rounded-none sm:border-0 sm:border-t sm:border-white/25 sm:bg-transparent sm:p-0 sm:pt-5">
                    <span class="grid place-items-center w-11 h-11 rounded-full border border-brand-gold text-brand-gold"><x-icon :name="$ic" class="w-6 h-6"/></span>
                    <h3 class="mt-4">{{ $t }}</h3>
                    <p class="mt-2 text-white/80">{{ $d }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
