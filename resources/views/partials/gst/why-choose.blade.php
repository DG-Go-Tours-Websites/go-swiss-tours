{{-- "Why Choose Go Swiss Tours?" (home and About, as on goswisstours.com): photo left, four points with navy (#303b6d) icon squares right; the icons are the source's (partials/gst/why-icon) --}}
<section class="bg-white py-14 lg:py-24" aria-labelledby="conf-title">
    <div class="container-x">
        <div class="text-center">
            <p class="gst-eyebrow">The Ultimate Swiss Travel Experience</p>
            <h2 id="conf-title" class="gst-h2 mt-4">Why Choose Go Swiss Tours?</h2>
        </div>
        <div class="mt-10 grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
            <div class="aspect-[4/3] overflow-hidden bg-brand-sky-light">@if($why = \App\Models\Media::byStem('gst-why'))<x-picture :path="$why->path" sizes="(min-width: 1024px) 40rem, 100vw" class="h-full w-full object-cover"/>@endif</div>
            <ul>
                @foreach([[0, 'Curated Swiss Journeys', 'Carefully planned itineraries featuring Switzerland’s iconic cities, alpine views, and lakeside towns.'],
                          [1, 'Local Expertise', 'Switzerland travel specialists sharing insider tips and trusted local recommendations.'],
                          [2, 'Tailored to Your Style', 'Choose self-drive freedom, chauffeur comfort, or coach ease — built around your pace.'],
                          [3, 'Seamless Travel', 'From routes and timings to accommodations and logistics, every detail is handled.']] as [$ic, $t, $s])
                    <li class="flex items-center gap-5 border-b border-brand-navy/15 py-5 last:border-0">
                        <span class="grid size-[60px] shrink-0 place-items-center bg-[#303b6d] text-white sm:size-[77px]">@include('partials.gst.why-icon', ['i' => $ic, 'class' => 'size-10 sm:size-[51px]'])</span>
                        <div><h3 class="text-[1.25rem] font-medium leading-[1.2] tracking-[.06em] lg:text-[1.5rem]">{{ $t }}</h3><p class="mt-1 text-[1rem] leading-[1.6] tracking-[.02em] text-ink-soft">{{ $s }}</p></div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

