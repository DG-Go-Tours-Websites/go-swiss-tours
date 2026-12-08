{{-- Blog, laid out like goswisstours.com/blog (2026-12-08): "Blogs" survey hero (large card), the posts as article cards
     (partials/gst/article-card) three per row, 410px wide with 30px gaps, 90px above and below, then the Embark band and the
     shared lower sections without Our Articles (cream reviews, payments, partners, quote band). Posts: Admin > Posts. --}}
@extends('layouts.inner', ['sidebar' => false, 'noArticles' => true])

@section('after')
    <section class="bg-white py-14 lg:py-[90px]" aria-labelledby="blog-title">
        <div class="container-x">
            <h2 id="blog-title" class="sr-only">Switzerland Travel Blog</h2>
            @if($posts->isEmpty())
                <p class="text-center text-ink-soft">No posts yet.</p>
            @else
                <div class="mx-auto grid max-w-[1290px] gap-[30px] md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        @include('partials.gst.article-card', ['post' => $post])
                    @endforeach
                </div>
            @endif
            @if($posts->hasPages())<div class="mt-12">{{ $posts->links() }}</div>@endif
        </div>
    </section>
    @include('partials.gst.embark')
@endsection
