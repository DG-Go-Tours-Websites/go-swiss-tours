@extends('layouts.app')
@section('light_header', '1')

{{-- Landing pages copied from goswisstours.com (tour-type pages, honeymoon, luxury, private, escorted, group, small-group,
     coach sub-pages). Content lives in pages.data.sections (Admin > Pages; seeded by `php artisan source:import` from
     database/seeders/data/source/landings/*.php); one partial per section type in landing/sections.
     The four tour type pages (key tour-*) follow the source's tour pages: cream intro, 1290px package grid without a heading,
     offer, (coach: Why Choose), the Embark band with the page's own counter label, then the shared lower sections
     (cream reviews, payments, partners, the page's own article category, quote band). --}}
@php
    $tour = str_starts_with((string) $page->key, 'tour-') ? substr($page->key, 5) : null;
@endphp
@section('content')
    @if($tour)<div class="gst-boxed">@endif
    @foreach($sections as $n => $s)
        @includeIf('landing.sections.'.($s['type'] ?? 'missing'), ['s' => $s, 'n' => $n, 'tour' => $tour])
    @endforeach
    @if($tour)
        @if($tour === 'coach-tours')@include('partials.gst.why-choose')@endif
        @include('partials.gst.embark', ['toursLabel' => ['self-drive' => 'Self Drive Tours', 'coach-tours' => 'Coach Tours'][$tour] ?? 'Personalized Tours'])
        @include('partials.gst.site-bottom', ['reviewsLight' => true, 'reviewsBoxed' => $tour === 'rail-tours',
            'testimonials' => \App\Models\Testimonial::forPage('tour_type_id', \App\Models\TourType::where('slug', $tour)->value('id')),
            'posts' => \App\Models\Post::featuredArticles(3, ['self-drive' => 'Self Drive', 'coach-tours' => 'Coach Tours'][$tour] ?? 'Chauffeur Driven')])
    </div>
    @endif
@endsection
@section('flush_footer', '1')
