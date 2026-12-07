{{-- Package page, laid out like goswisstours.com/package/*: survey hero, title + description, day-by-day accordion
     with two photos per day, Highlights / Overnights / Package Includes tabs; sidebar with the price and quote form,
     "More reasons to choose us" and the quiz / past-customer prompts; related trips, testimonials, Contact Us Today. --}}
@extends('layouts.inner', ['heroImage' => $package->images->first()?->path])

@section('main')
    <h1 class="text-3xl font-bold leading-tight text-brand-blue sm:text-4xl">{{ $package->title }}</h1>
    <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-[0.8rem] font-semibold uppercase tracking-wide text-ink-soft">
        <span>{{ $package->tourType->name }}</span><span>{{ $package->nights + 1 }} days / {{ $package->nights }} nights</span>
        @if($package->destination)<a class="text-brand-blue underline underline-offset-2" href="{{ route('destinations.show', $package->destination->slug) }}">{{ $package->destination->name }}</a>@endif
    </p>

    @if($package->is_sample)
        <p class="mt-6 rounded-xl border-2 border-brand-gold bg-brand-sky-light p-4 font-bold">SAMPLE package: itinerary, inclusions and pricing are placeholders and will be replaced.</p>
    @endif

    <div class="gst-prose mt-6 text-[1.02rem]">{!! $package->description !!}</div>

    @if($package->itinerary)
        <section class="mt-10" aria-labelledby="itinerary">
            <h2 id="itinerary" class="sr-only">Day-by-day itinerary</h2>
            <div class="space-y-1.5">
                @foreach($package->itinerary as $day)
                    @php $dt = trim($day['title'] ?? ''); $dt = preg_match('/^day\s*\d/i', $dt) ? $dt : 'Day '.$loop->iteration.': '.$dt; @endphp
                    <details class="group border border-brand-blue/40 bg-white" @if($loop->first) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-3 py-2.5 text-[0.8rem] font-bold uppercase tracking-wide text-ink group-open:bg-brand-blue group-open:text-white">
                            <span>{{ $dt }}</span><x-icon name="chevron-down" class="size-4 shrink-0 transition-transform group-open:rotate-180"/>
                        </summary>
                        <div class="p-4">
                            @if(! empty($day['images']))
                                <div class="mb-4 grid grid-cols-2 gap-3 sm:px-8">
                                    @foreach(array_slice($day['images'], 0, 2) as $img)<x-picture :path="$img" sizes="(min-width: 1024px) 18rem, 45vw" class="aspect-[16/9] w-full object-cover"/>@endforeach
                                </div>
                            @endif
                            <div class="space-y-3 text-[0.9rem] leading-relaxed text-ink">@foreach(preg_split('/\R+/', trim((string) ($day['body'] ?? ''))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach</div>
                        </div>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    @php
        $highlights = $package->highlightItems();
        $tabs = array_filter(['highlights' => $highlights ? 'Highlights' : null, 'overnights' => $package->overnights ? 'Overnights' : null, 'includes' => $package->inclusions ? 'Package Includes' : null]);
    @endphp
    @if($tabs)
        <section class="mt-10" x-data="{ tab: '{{ array_key_first($tabs) }}' }" aria-label="Trip details">
            <div class="grid gap-1.5 sm:grid-flow-col" role="tablist">
                @foreach($tabs as $key => $label)
                    <button type="button" role="tab" class="flex items-center justify-center gap-2 border-2 border-brand-blue px-4 py-3 text-[0.85rem] font-bold" @click="tab = '{{ $key }}'"
                            :class="tab === '{{ $key }}' ? 'bg-white text-brand-blue' : 'bg-brand-blue text-white'" :aria-selected="tab === '{{ $key }}'">
                        {{ $label }} <x-icon :name="['highlights' => 'pin', 'overnights' => 'home', 'includes' => 'menu'][$key]" class="size-4"/></button>
                @endforeach
            </div>
            <div class="pt-5 text-[0.9rem] text-ink">
                @if($highlights)
                    <ul x-show="tab === 'highlights'" class="list-disc space-y-2.5 pl-6">@foreach($highlights as $h)<li>{{ $h['title'] }}@if($h['text']) <span class="text-ink-soft">{{ $h['text'] }}</span>@endif</li>@endforeach</ul>
                @endif
                @if($package->overnights)
                    <ul x-show="tab === 'overnights'" x-cloak class="list-disc space-y-2.5 pl-6">
                        @foreach($package->overnights as $o)<li>{{ $o['place'] ?? '' }}@if(! empty($o['nights'])) – {{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('Night', $o['nights']) }}@endif</li>@endforeach
                    </ul>
                @endif
                @if($package->inclusions)
                    <ul x-show="tab === 'includes'" x-cloak class="list-disc space-y-2.5 pl-6">@foreach($package->inclusions as $i)<li>{{ $i }}</li>@endforeach</ul>
                @endif
            </div>
        </section>
    @endif

    @if($package->exclusions)
        <section class="mt-8" aria-labelledby="excl"><h2 id="excl" class="text-xl font-bold">Not included</h2>
            <ul class="mt-3 list-disc space-y-1.5 pl-6 text-[0.9rem]">@foreach($package->exclusions as $i)<li>{{ $i }}</li>@endforeach</ul></section>
    @endif

    @if($package->faqs->isNotEmpty())
        <section class="mt-10" aria-labelledby="pfaq">
            <h2 id="pfaq" class="text-2xl font-bold">Questions about this trip</h2>
            <div class="mt-4 space-y-3">@foreach($package->faqs as $f)<x-faq-item :question="$f->question">{{ $f->answer }}</x-faq-item>@endforeach</div>
        </section>
    @endif
@endsection

@section('sidebar_top')
    <div class="border-[5px] border-brand-orange bg-white p-5 shadow-card" id="package-quote">
        <p class="text-2xl font-extrabold leading-tight text-brand-navy">@if($package->hasSale())<s class="block text-base font-semibold text-ink-soft decoration-brand-red">{{ $package->wasLabel() }}</s>@endif{{ $package->priceLabel() }}</p>
        @if($package->is_sample)<p class="text-xs text-ink-soft">Sample price: placeholder only</p>@endif
        <h2 class="mt-2 text-xl font-bold">Get a quote for this trip</h2>
        <div class="mt-4"><x-enquiry-form form-id="package-quote" form-name="package_quote" :package="$package" :extras="true"/></div>
        <button type="button" class="btn btn-outline mt-4 w-full"
            @click="$store.modal.show({form:'package_question', packageId: {{ $package->id }}, title:'Ask us a question', subtitle: @js($package->title)})">Ask Us a Question</button>
    </div>
@endsection

@section('after')
    @if($related->isNotEmpty())
        <section class="bg-brand-sky-light py-16" aria-labelledby="related">
            <div class="container-x">
                @include('partials.gst.heading', ['id' => 'related', 'eyebrow' => 'Signature Journeys', 'title' => 'You may also', 'accent' => 'like these trips'])
                <div class="mx-auto mt-10 grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach($related as $p)<x-gst-trip-card :package="$p"/>@endforeach</div>
            </div>
        </section>
    @endif
@endsection
