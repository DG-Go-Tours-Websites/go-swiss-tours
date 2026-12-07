@extends('layouts.app')

{{-- Inner page layout copied from goswisstours.com (About, Contact, FAQ, Terms, package and blog pages ...):
     photo hero with the survey, content column + "More reasons to choose us" sidebar, then optional extra sections,
     testimonial cards and "Contact Us Today".
     Data (pass with @extends): heroImage, heroEyebrow, heroTitle, heroAccent, heroText (HTML), sidebar (bool),
     testimonialsOn (bool), contactToday (bool). Sections: main, after. --}}
@section('content')
    @include('partials.gst.survey-hero', [
        'image' => $heroImage ?? null, 'eyebrow' => $heroEyebrow ?? 'Authentic Switzerland Experiences',
        'title' => $heroTitle ?? 'Find the best value vacation', 'accent' => $heroAccent ?? 'Trip To Switzerland',
        'text' => $heroText ?? 'Explore Switzerland by <strong>self-drive</strong>, <strong>chauffeur-driven</strong>, <strong>coach</strong> or <strong>rail</strong>: alpine peaks, crystal-clear lakes and storybook towns, expertly arranged.',
        'h1' => false,
    ])
    @if(View::hasSection('main') || ($sidebar ?? true))
    <div class="container-x py-14 lg:py-20 {{ ($sidebar ?? true) ? 'grid items-start gap-12 lg:grid-cols-[minmax(0,1fr)_19rem] lg:gap-16' : '' }}">
        <div class="min-w-0">@yield('main')</div>
        @if($sidebar ?? true)@include('partials.gst.sidebar')@endif
    </div>
    @endif
    @yield('after')
    @if($testimonialsOn ?? true)
        @include('partials.gst.testimonial-cards', ['testimonials' => $testimonials ?? \App\Models\Testimonial::forPage(), 'title' => 'See <span class="text-brand-blue">what people are saying</span> about this trip'])
    @endif
    @if($contactToday ?? true)@include('partials.gst.contact-today')@endif
@endsection
@section('flush_footer', '1')
