{{-- Review quote. Below the carousel breakpoint ($bp = sm|md) long text is cut to $limit characters with a
     "Read more" button; from that width up the full text always shows. --}}
@props(['text', 'bp' => 'sm', 'limit' => 140])
@php
    $long = mb_strlen($text) > $limit;
    [$small, $full] = $bp === 'md' ? ['md:hidden', 'max-md:hidden'] : ['sm:hidden', 'max-sm:hidden'];
@endphp
<div x-data="{ open: false }" {{ $attributes }}>
    <blockquote>
        @if($long)
            <span class="{{ $small }}" x-show="! open">{{ \Illuminate\Support\Str::limit($text, $limit, '…', preserveWords: true) }}</span>
            <span class="{{ $full }}" :class="open && '!inline'">{{ $text }}</span>
        @else
            {{ $text }}
        @endif
    </blockquote>
    @if($long)
        <button type="button" class="{{ $small }} mt-2 py-1 font-bold underline underline-offset-4" :aria-expanded="open.toString()" aria-expanded="false" @click="open = ! open" x-text="open ? 'Read less' : 'Read more'">Read more</button>
    @endif
</div>
