{{-- FAQs, laid out like goswisstours.com/frequently-asked-questions: page hero with the survey, then the numbered questions
     under their headings (General Information, Booking & Payments ...), first one open with a navy bar.
     Questions and headings: Admin > FAQs ("Shows on" = General, "Heading on the FAQs page"). --}}
@extends('layouts.inner')

@section('main')
    <h2 class="sr-only">Frequently Asked Questions (FAQs)</h2>
    @if($faqs->isEmpty())
        <p class="text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
    @else
        @php $n = 0; @endphp
        @foreach($faqs->groupBy(fn ($f) => $f->group ?: '') as $group => $items)
            @if($group !== '')<h3 class="{{ $loop->first ? '' : 'mt-12' }} font-display text-[1.25rem] uppercase leading-[1.3] tracking-[1px] text-ink-soft">{{ $group }}</h3>@endif
            <div class="mt-5 space-y-3">
                @foreach($items as $faq)
                    @php $n++; @endphp
                    <details class="group border border-gray-300 bg-white open:border-brand-navy" @if($n === 1) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 font-display text-[1.125rem] font-semibold leading-[1.5] text-brand-navy group-open:bg-brand-navy group-open:text-white">
                            <span>{{ $n }}. {{ $faq->question }}</span>
                            <x-icon name="chevron-down" class="size-5 shrink-0 transition-transform group-open:rotate-180"/>
                        </summary>
                        <div class="gst-prose px-5 py-5 max-md:font-[family-name:var(--font-nav)] max-md:[&_*]:text-[1rem] md:px-8">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                    </details>
                @endforeach
            </div>
        @endforeach
    @endif
@endsection

{{-- As on the source's FAQs page: "Embark on Your Next Adventure" between the questions and the reviews --}}
@section('after')
    @include('partials.gst.embark')
@endsection
