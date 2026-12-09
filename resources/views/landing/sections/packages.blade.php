{{-- Package grid ("Our most-loved journeys"): the packages named in the section, in that order, optionally in labelled groups. --}}
@php
    $groups = $s['groups'] ?? [[null, $s['packages'] ?? []]];
    $groups = array_values(array_filter(array_map(fn ($g) => [$g[0], collect($g[1])->map(fn ($slug) => $packagesBySlug[$slug] ?? null)->filter()->values()], $groups), fn ($g) => $g[1]->isNotEmpty()));
@endphp
@if($groups && ! empty($tour))
{{-- Tour type pages, as on goswisstours.com: no heading, 1290px wide, three 410px cards with 30px gaps (cards keep their own height),
     90px top / 20px bottom padding (the offer band below adds its own). --}}
<section class="bg-white pb-5 pt-14 lg:pt-[90px]" aria-label="{{ $s['title'] ?? 'Packages' }}">
    <div class="container-x">
        @foreach($groups as [$label, $list])
            @if($label)<h3 class="mt-12 text-center text-2xl italic text-brand-blue">{{ $label }}</h3>@endif
            <div class="mx-auto grid max-w-[1290px] items-start gap-[30px] sm:grid-cols-2 lg:grid-cols-3">
                @foreach($list as $p)<x-gst-package-card :package="$p" compact/>@endforeach
            </div>
        @endforeach
    </div>
</section>
@elseif($groups)
<section class="bg-white bg-[radial-gradient(rgb(0_0_0/0.07)_1px,transparent_1px)] [background-size:14px_14px] py-16 lg:py-24" aria-labelledby="pk-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "pk-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
        @foreach($groups as [$label, $list])
            @if($label)<h3 class="mt-12 text-center text-2xl italic text-brand-blue">{{ $label }}</h3>@endif
            <div class="mx-auto mt-10 grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($list as $p)<x-gst-package-card :package="$p" compact/>@endforeach
            </div>
        @endforeach
    </div>
</section>
@endif
