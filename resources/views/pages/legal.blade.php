{{-- Terms and Conditions / Privacy Policy, laid out like goswisstours.com/terms-and-conditions and /privacy-policy (measured 2026-12-09):
     500px photo hero with a navy layer (terms #1c2532 at 50%, privacy #183448 at 41%), Gilda 75px title (36px on phones) and the
     "Last Updated" line (Inter 24px medium), then the text in a 1290px column: Inter navy #222b52, 28px bold headings (25px on phones),
     19px / 28.5px text (18px / 27px on phones), 20px between blocks. Then Embark, the dark photo reviews, payments, partners,
     articles and the quote band. The text is Admin > Pages (Terms / Privacy); the "Last Updated: ..." paragraph at its top is shown in the hero. --}}
@extends('layouts.app')
@section('light_header', '1')

@php
    $isTerms = request()->routeIs('terms');
    $lastUpdated = null;
    $body = preg_replace_callback('~^\s*<p>\s*(Last Updated:[^<]*)</p>~i', function ($m) use (&$lastUpdated) { $lastUpdated = trim($m[1]); return ''; }, $content);
    $hero = \App\Models\Media::byStem($isTerms ? 'hero-terms' : 'hero-privacy');
@endphp
@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
    <section class="relative isolate flex h-[500px] flex-col justify-center overflow-hidden px-[15px] py-[60px] text-center text-white md:px-[60px] md:pb-[60px] md:pt-[150px]" aria-labelledby="hero-title">
        @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
        <span class="absolute inset-0 -z-10 {{ $isTerms ? 'bg-[#1c2532]/50' : 'bg-[#183448]/[.41]' }}" aria-hidden="true"></span>
        <div class="mx-auto w-full max-w-[1290px]">
            <h1 id="hero-title" class="text-[2.25rem] font-semibold leading-[1.3] tracking-[1px] md:text-[4.6875rem]">{{ $isTerms ? 'Terms And Conditions' : 'Privacy Policy' }}</h1>
            @if($lastUpdated)<p class="mb-[14.4px] mt-[5px] font-[family-name:var(--font-nav)] text-[1.5rem] font-medium leading-[1.125]">{{ $lastUpdated }}</p>@endif
        </div>
    </section>

    <div class="bg-white px-[15px] {{ $isTerms ? 'pb-[45px] pt-[45px] md:pb-[90px] md:pt-[90px]' : 'pb-[60px] pt-10 max-md:px-2.5 md:pb-[90px] md:pt-[60px]' }} md:px-[60px]">
        <div class="gst-legal mx-auto max-w-[1290px]">{!! $body !!}</div>
    </div>

    @include('partials.gst.embark')
    @include('partials.gst.site-bottom', ['reviewsLight' => false])
@endsection
@section('flush_footer', '1')
