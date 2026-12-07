{{-- Photo strip with place names ("Discover the Best of Switzerland"), endless auto-scroll (partials/gst/marquee). --}}
<section class="bg-white py-16 lg:py-24" aria-labelledby="gl-{{ $n }}">
    <div class="container-x">
        @include('partials.gst.heading', ['id' => "gl-$n", 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null, 'text' => $s['text'] ?? null])
    </div>
    {{-- some source photos are broken on goswisstours.com: fall back to the home page's photo of the same place --}}
    @php
        $fallback = ['St. Moritz' => 'place-st-moritz', 'Matterhorn, Zermatt' => 'place-zermatt', 'Lucerne' => 'place-lucerne', 'Lake Geneva, Montreux' => 'place-montreux', 'Jungfraubahn, Jungfrau' => 'place-jungfrau', 'Bern Old Town' => 'place-bern', 'Wengen' => 'place-wengen'];
        $items = collect($s['items'] ?? [])->map(fn ($i) => [$i[0] ?: (isset($fallback[$i[1]]) ? \App\Models\Media::byStem($fallback[$i[1]])?->path : null), $i[1]])->all();
    @endphp
    @include('partials.gst.marquee', ['items' => $items])
</section>
