@extends('layouts.app')
@section('light_header', '1')

{{-- Inner page layout as on goswisstours.com (About, Contact, FAQs, Terms, Privacy, Testimonials, Team, Why Us and other content
     pages, Blog): page hero (photo, uppercase title = the h1, subtitle, survey on some pages), full-width content, then the shared
     lower sections (reviews, payments, partners, articles, quote band).
     Hero texts and photos per page are in $heroes below (copied from the source pages); other pages get $heroTitle / $heroText.
     Data (pass with @extends): heroTitle, heroText, heroStem, survey (bool), bottom (bool, default true), reviewsDark (bool: the
     photo reviews band, as on the source's Why Us), quoteOnly (bool: only the quote band, as on Meet Our Team). Sections: main, after. --}}
@php
    $heroes = [
        'about' => ['hero-about', 'About Us', 'We’re here to make your Switzerland journey smooth, inspiring, and truly unforgettable — thoughtfully planned from start to finish.', true],
        'contact' => ['hero-contact', 'Contact Us', 'Have questions or need help planning your trip? Our team is here to assist you every step of the way.', false],
        'faqs' => ['hero-faqs', 'Frequently Asked Questions', 'Helpful answers to make your Switzerland journey smooth and stress-free.', true],
        'terms' => ['hero-terms', 'Terms And Conditions', null, false],
        'privacy' => ['hero-privacy', 'Privacy Policy', null, false],
        'testimonials' => ['hero-testimonials', 'Testimonials', 'See what travelers from around the world are saying about their Switzerland journeys with us.', true],
        'team' => ['hero-team', 'Meet Our Team', 'Meet the passionate travel specialists who bring your Switzerland journey to life.', true],
        'why-us' => ['hero-whyus', 'Why Us?', 'Discover stress-free Switzerland travel, tailored itineraries, and expert support designed to make your journey seamless and unforgettable.', true],
        'blog.index' => ['hero-blog', 'Blogs', 'Explore travel tips, destination guides, and inspiration for your Switzerland journey.', true],
    ];
    // Title sizes that differ from the default (46px bold uppercase) on the source pages
    // Pages whose source hero shows the large survey card (680px, 138x122 tiles)
    $largeSurvey = ['team', 'why-us', 'testimonials', 'blog.index'];
    $titleClasses = ['contact' => 'text-[1.75rem] font-semibold uppercase sm:text-[3.125rem]', 'blog.index' => 'text-[1.75rem] font-bold uppercase sm:text-[2.875rem]', 'terms' => 'text-[2.2rem] font-semibold sm:text-[4.6875rem]', 'privacy' => 'text-[2.2rem] font-semibold sm:text-[4.6875rem]'];
    $routeName = request()->route()?->getName();
    $key = $routeName === 'pages.show' ? request()->route('slug') : $routeName;
    [$hStem, $hTitle, $hText, $hSurvey] = $heroes[$key] ?? ['gst-hero', $heroTitle ?? ($page->title ?? 'Go Swiss Tours'), $heroText ?? null, true];
@endphp
@section('content')
    @include('partials.gst.page-hero', ['stem' => $heroStem ?? $hStem, 'title' => $hTitle, 'subtitle' => $hText, 'survey' => $survey ?? $hSurvey, 'titleClass' => $titleClasses[$key] ?? null, 'subtitleClass' => $key === 'contact' ? 'leading-[1.2] max-sm:max-w-[267px] max-sm:font-[family-name:var(--font-ui)] max-sm:text-[1rem] max-sm:font-semibold max-sm:capitalize max-sm:leading-[1.3] max-sm:tracking-[1px] sm:text-[1.5rem] sm:tracking-[.04em]' : null, 'large' => in_array($key, $largeSurvey, true)])
    @hasSection('main')
        <div class="bg-white">
            <div class="container-x py-14 lg:py-20">@yield('main')</div>
        </div>
    @endif
    @yield('after')
    @if($bottom ?? true)@include('partials.gst.site-bottom', ['reviewsLight' => ! ($reviewsDark ?? false), 'quoteOnly' => $quoteOnly ?? false,
        'reviewsSlider' => $reviewsSlider ?? false, 'afterReviews' => $afterReviews ?? null, 'noArticles' => $noArticles ?? false])@endif
@endsection
@section('flush_footer', '1')
