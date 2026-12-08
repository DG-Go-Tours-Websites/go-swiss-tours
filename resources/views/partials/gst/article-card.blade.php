{{-- Article card as on goswisstours.com (Our Articles and the Blog page): 240px photo, cream body (30px padding) with tag icon +
     category and calendar icon + date (Inter 14px navy), Gilda 20px semibold title, 245px navy rule, red READ MORE with a thin arrow,
     soft shadow. Vars: $post, $class (extra classes on the article). --}}
<article class="flex flex-col shadow-[0_5px_10px_-4px_rgb(0_0_0/.17)] {{ $class ?? '' }}">
    <a href="{{ route('blog.show', $post->slug) }}" class="block h-[240px] overflow-hidden bg-brand-sky-light" tabindex="-1" aria-hidden="true">@if($post->image)<x-picture :path="$post->image" sizes="(min-width: 768px) 26rem, 85vw" class="h-full w-full object-cover"/>@endif</a>
    <div class="flex flex-1 flex-col items-start bg-[#f8f7f0]/65 p-[30px] text-brand-navy">
        <p class="flex flex-wrap items-center gap-x-[15px] gap-y-1 font-[family-name:var(--font-nav)] text-[0.875rem] leading-[1.5]">
            <span class="inline-flex items-center gap-[5px]"><svg viewBox="0 0 640 512" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M497.9 225.9 286.1 14.1A48 48 0 0 0 252.1 0H48C21.5 0 0 21.5 0 48v204.1a48 48 0 0 0 14.1 33.9l211.9 211.9c18.7 18.7 49.1 18.7 67.9 0l204.1-204.1c18.7-18.7 18.7-49.1 0-67.9zM112 160c-26.5 0-48-21.5-48-48s21.5-48 48-48 48 21.5 48 48-21.5 48-48 48zm513.9 133.8L421.8 497.9c-18.7 18.7-49.1 18.7-67.9 0l-.4-.4 174.1-174.1c17-17 26.4-39.6 26.4-63.6s-9.4-46.6-26.4-63.6L331.4 0h48.7a48 48 0 0 1 33.9 14.1l211.9 211.9c18.7 18.7 18.7 49.1 0 67.8z"/></svg>{{ $post->category ?: 'Travel Guide' }}</span>
            @if($post->published_at)<span class="h-3.5 w-px bg-brand-navy" aria-hidden="true"></span>@endif
            @if($post->published_at)<span class="inline-flex items-center gap-[5px]"><svg viewBox="0 0 448 512" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M12 192h424c6.6 0 12 5.4 12 12v260c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V204c0-6.6 5.4-12 12-12zm436-44v-36c0-26.5-21.5-48-48-48h-48V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H160V12c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v52H48C21.5 64 0 85.5 0 112v36c0 6.6 5.4 12 12 12h424c6.6 0 12-5.4 12-12z"/></svg><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('F j, Y') }}</time></span>@endif
        </p>
        <h3 class="mt-[25px] font-display text-[1.25rem] font-semibold leading-[1.3] tracking-[.6px] text-brand-navy [text-wrap:wrap]"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-red">{{ $post->title }}</a></h3>
        <span class="mt-[22px] block h-px w-[245px] max-w-full bg-brand-navy" aria-hidden="true"></span>
        <a href="{{ route('blog.show', $post->slug) }}" class="mt-[26px] inline-flex items-center gap-[7px] font-[family-name:var(--font-nav)] text-[1rem] font-semibold uppercase leading-none tracking-[.08em] text-brand-red hover:text-brand-red-dark">Read More<span class="sr-only">: {{ $post->title }}</span>
            <svg viewBox="0 0 24 24" class="h-4 w-3.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12h19M15 6l6 6-6 6"/></svg></a>
    </div>
</article>
