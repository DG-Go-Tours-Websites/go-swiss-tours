{{-- Blog, laid out like goswisstours.com/blogs: survey hero, latest post large with the next four listed beside it,
     then the rest in a grid; testimonials and Contact Us Today. Posts: Admin > Posts (copied by `php artisan source:import`). --}}
@extends('layouts.inner', ['sidebar' => false])

@section('main')
    <h2 class="sr-only">Switzerland Travel Blog</h2>
    @php $page1 = $posts->currentPage() === 1; $lead = $page1 ? $posts->first() : null; $side = $page1 ? $posts->slice(1, 4) : collect(); $rest = $page1 ? $posts->slice(5) : $posts; @endphp
    @if($posts->isEmpty())
        <p class="text-ink-soft">No posts yet.</p>
    @endif
    @if($lead)
        <div class="grid gap-10 lg:grid-cols-[1.4fr_1fr]">
            <article class="group">
                <a href="{{ route('blog.show', $lead->slug) }}" class="block aspect-[4/3] overflow-hidden rounded-2xl bg-brand-sky" tabindex="-1" aria-hidden="true">
                    @if($lead->image)<x-picture :path="$lead->image" sizes="(min-width: 1024px) 44rem, 100vw" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                </a>
                <h2 class="mt-5 text-[1.25rem] font-semibold leading-[1.3] tracking-[.03em]"><a href="{{ route('blog.show', $lead->slug) }}" class="hover:text-brand-blue">{{ $lead->title }}</a></h2>
                <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-ink-soft">{{ $lead->published_at->format('F j, Y') }}</p>
                <p class="mt-3 text-ink-soft">{{ \Illuminate\Support\Str::limit($lead->excerpt, 260) }}</p>
                <a href="{{ route('blog.show', $lead->slug) }}" class="mt-4 inline-flex rounded-full bg-brand-orange px-5 py-2 text-[1rem] font-semibold uppercase leading-none tracking-[.08em] text-brand-navy">Read more <span class="sr-only">: {{ $lead->title }}</span></a>
            </article>
            <ul class="space-y-6">
                @foreach($side as $p)
                    <li class="group grid grid-cols-[7rem_1fr] items-center gap-4">
                        <a href="{{ route('blog.show', $p->slug) }}" class="block aspect-square overflow-hidden rounded-xl bg-brand-sky" tabindex="-1" aria-hidden="true">@if($p->image)<x-picture :path="$p->image" sizes="7rem" class="h-full w-full object-cover"/>@endif</a>
                        <div><h2 class="text-[1.25rem] font-semibold leading-[1.3] tracking-[.03em]"><a href="{{ route('blog.show', $p->slug) }}" class="hover:text-brand-blue">{{ $p->title }}</a></h2>
                            <p class="mt-1 text-xs text-ink-soft">{{ $p->published_at->format('M j, Y') }}</p></div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    @if($rest->isNotEmpty())
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($rest as $p)
                <article class="group flex flex-col">
                    <a href="{{ route('blog.show', $p->slug) }}" class="block aspect-[3/2] overflow-hidden rounded-2xl bg-brand-sky" tabindex="-1" aria-hidden="true">@if($p->image)<x-picture :path="$p->image" sizes="(min-width: 1024px) 24rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif</a>
                    @if($p->category)<p class="mt-4 text-[0.875rem] text-brand-blue">{{ $p->category }}</p>@endif
                    <h2 class="mt-1 text-[1.25rem] font-semibold leading-[1.3] tracking-[.03em]"><a href="{{ route('blog.show', $p->slug) }}" class="hover:text-brand-blue">{{ $p->title }}</a></h2>
                    <p class="mt-2 flex-1 text-[1rem] text-ink-soft">{{ \Illuminate\Support\Str::limit($p->excerpt, 180) }}</p>
                    <a href="{{ route('blog.show', $p->slug) }}" class="mt-4 self-start rounded-full bg-brand-orange px-5 py-2 text-[1rem] font-semibold uppercase leading-none tracking-[.08em] text-brand-navy">Read more <span class="sr-only">: {{ $p->title }}</span></a>
                </article>
            @endforeach
        </div>
    @endif
    <div class="mt-12">{{ $posts->links() }}</div>
@endsection
