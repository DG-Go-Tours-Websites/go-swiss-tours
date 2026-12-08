{{-- Blog post, laid out like the goswisstours.com posts (2026-12-08): full-width featured photo (1290px container, 500px tall),
     then the title, date + reading time and the article text at the photo's width (1290px, as on the source), previous / next
     post links, Related Blogs (three article cards, same category first) and the quote band (no sidebar, as on the source).
     Article type: .gst-article in app.css (18px Lato text, Lato 32px medium navy section headings, as on the source). --}}
@extends('layouts.app')
@section('light_header', '1')

@section('content')
@php
    // drop a copied first heading that repeats the title
    $t = preg_replace('/[^a-z]/', '', strtolower($post->title));
    $body = preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $t ? '' : $m[0], (string) $post->body);
    // previous = the next older post, next = the next newer one, in the blog's own order
    $list = \App\Models\Post::published()->get(['id', 'slug', 'title']);
    $at = $list->search(fn ($x) => $x->id === $post->id);
    $older = $at === false ? null : $list->get($at + 1);
    $newer = ($at === false || $at === 0) ? null : $list->get($at - 1);
    // Related Blogs: three other posts, same category first, then the newest ones
    $related = \App\Models\Post::published()->whereKeyNot($post->id)->where('title', '!=', $post->title)->get()
        ->sortByDesc(fn ($x) => $x->category === $post->category)->unique('title')->take(3);
@endphp
<article class="bg-white pb-14 lg:pb-[90px]">
    @if($post->image)
        <div class="container-x pt-2 sm:pt-6">
            <div class="mx-auto max-w-[1290px] overflow-hidden bg-brand-sky-light">
                <x-picture :path="$post->image" priority sizes="(min-width: 1338px) 1290px, 100vw" class="h-[240px] w-full object-cover sm:h-[380px] lg:h-[500px]"/>
            </div>
        </div>
    @endif
    <div class="container-x">
        <div class="mx-auto max-w-[1290px]">
            <nav aria-label="Breadcrumb" class="mt-8 font-[family-name:var(--font-nav)] text-[0.875rem] text-ink-soft lg:mt-10">
                <a href="{{ route('blog.index') }}" class="hover:text-brand-red">Blog</a>
                <span aria-hidden="true" class="mx-1.5">/</span>{{ $post->category ?: 'Travel Guide' }}
            </nav>
            <h1 class="mt-3 font-display text-[2rem] font-bold leading-[1.2] tracking-[1px] text-brand-navy sm:text-[2.5rem] lg:text-[3.125rem]">{{ $post->title }}</h1>
            <p class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-1 text-[1rem] text-ink-soft sm:text-[1.125rem]">
                <span class="inline-flex items-center gap-2"><svg viewBox="0 0 448 512" class="size-4 text-brand-red" fill="currentColor" aria-hidden="true"><path d="M12 192h424c6.6 0 12 5.4 12 12v260c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V204c0-6.6 5.4-12 12-12zm436-44v-36c0-26.5-21.5-48-48-48h-48V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H160V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H48C21.5 64 0 85.5 0 112v36c0 6.6 5.4 12 12 12h424c6.6 0 12-5.4 12-12z"/></svg><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('F j, Y') }}</time></span>
                <span class="inline-flex items-center gap-2"><svg viewBox="0 0 24 24" class="size-4 text-brand-red" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ $post->readingMinutes() }} min read</span>
            </p>
            <div class="mt-6 h-px bg-[#e5e1d6]" aria-hidden="true"></div>
            <div class="gst-prose gst-article mt-8">{!! $body !!}</div>

            @if($older || $newer)
                {{-- previous / next, as on the source: small uppercase label, red title, red chevrons, a divider between --}}
                <nav aria-label="More posts" class="mt-12 grid border-y border-[#e5e1d6] sm:grid-cols-2">
                    <div class="py-5 sm:pr-6">
                        @if($older)
                            <a href="{{ route('blog.show', $older->slug) }}" class="group flex items-center gap-3">
                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-brand-red" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>
                                <span class="min-w-0"><span class="block font-[family-name:var(--font-nav)] text-[0.8125rem] uppercase tracking-[.08em] text-ink-soft">Previous</span>
                                    <span class="mt-1 block truncate text-[1rem] text-brand-red group-hover:text-brand-red-dark">{{ $older->title }}</span></span>
                            </a>
                        @endif
                    </div>
                    <div class="border-t border-[#e5e1d6] py-5 sm:border-l sm:border-t-0 sm:pl-6">
                        @if($newer)
                            <a href="{{ route('blog.show', $newer->slug) }}" class="group flex items-center justify-end gap-3 text-right">
                                <span class="min-w-0"><span class="block font-[family-name:var(--font-nav)] text-[0.8125rem] uppercase tracking-[.08em] text-ink-soft">Next</span>
                                    <span class="mt-1 block truncate text-[1rem] text-brand-red group-hover:text-brand-red-dark">{{ $newer->title }}</span></span>
                                <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-brand-red" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
                            </a>
                        @endif
                    </div>
                </nav>
            @endif
        </div>
    </div>
</article>
@if($related->isNotEmpty())
    {{-- Related Blogs: the blog's article cards (partials/gst/article-card), three per row with 30px gaps --}}
    <section class="border-t border-[#e5e1d6] bg-white py-14 lg:py-[90px]" aria-labelledby="related-title">
        <div class="container-x">
            <div class="mx-auto max-w-[1290px]">
                <h2 id="related-title" class="gst-h2 text-center">Related Blogs</h2>
                <div class="mt-10 grid gap-[30px] md:grid-cols-2 lg:mt-[50px] lg:grid-cols-3">
                    @foreach($related as $r)
                        @include('partials.gst.article-card', ['post' => $r])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
@include('partials.gst.site-bottom', ['quoteOnly' => true])
@endsection
@section('flush_footer', '1')
