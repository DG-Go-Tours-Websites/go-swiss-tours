{{-- Content pages copied from goswisstours.com (England, Wales, Private Escorted, Discover Switzerland, the older itinerary
     pages ...): survey hero, the page text, then the packages the source page lists. Edit in Admin > Pages. --}}
@extends('layouts.inner', ['heroTitle' => $hero[0] ?? 'Find the best value vacation', 'heroAccent' => $hero[1] ?? 'Trip To Switzerland'])

@section('main')
    <h2 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">{{ $h1 ?? $page->title }}</h2>
    <div class="gst-prose mt-6">{!! $content !!}</div>
    <p class="mt-10"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
@endsection

@section('after')
    @if($packages->isNotEmpty())
        <section class="bg-brand-sky-light py-16" aria-labelledby="page-pkgs">
            <div class="container-x">
                @include('partials.gst.heading', ['id' => 'page-pkgs', 'eyebrow' => 'Signature Journeys', 'title' => 'Our most-loved', 'accent' => 'Journeys'])
                <div class="mx-auto mt-10 grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($packages as $p)<x-gst-package-card :package="$p" compact/>@endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
