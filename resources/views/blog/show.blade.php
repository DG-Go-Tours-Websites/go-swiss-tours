{{-- Blog post, laid out like the goswisstours.com posts: article + "More reasons to choose us" sidebar (no photo hero),
     then Contact Us Today. --}}
@extends('layouts.app')
@section('solid_header', '1')

@section('content')
<div class="container-x grid items-start gap-12 py-12 lg:grid-cols-[minmax(0,1fr)_19rem] lg:gap-16 lg:py-16">
    <article class="min-w-0">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft"><a class="underline" href="{{ route('blog.index') }}">Blog</a> <span aria-hidden="true">/</span> {{ $post->category ?: 'Travel guide' }}</nav>
        <h1 class="mt-3 text-3xl font-semibold leading-[1.2] tracking-[1px] sm:text-[3.125rem]">{{ $post->title }}</h1>
        <p class="mt-2 text-sm text-ink-soft">{{ $post->published_at->format('F j, Y') }} &middot; {{ $post->readingMinutes() }} min read</p>
        @if($post->image)
            <div class="mt-6 overflow-hidden rounded-2xl bg-brand-sky"><x-picture :path="$post->image" priority sizes="(min-width: 1024px) 50rem, 100vw" class="max-h-[30rem] w-full object-cover"/></div>
        @endif
        @php
            $t = preg_replace('/[^a-z]/', '', strtolower($post->title));
            $body = preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $t ? '' : $m[0], (string) $post->body);
        @endphp
        <div class="gst-prose mt-8">{!! $body !!}</div>
        <p class="mt-10"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
    </article>
    @include('partials.gst.sidebar')
</div>
@include('partials.gst.contact-today')
@endsection
@section('flush_footer', '1')
