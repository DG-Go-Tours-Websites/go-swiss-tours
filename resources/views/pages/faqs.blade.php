{{-- FAQs, laid out like goswisstours.com/frequently-asked-questions: intro, numbered questions in an accordion.
     Questions: Admin > FAQs ("Shows on" = General). --}}
@extends('layouts.inner', ['testimonialsOn' => false])

@section('main')
    <h1 class="text-3xl font-extrabold text-brand-blue sm:text-4xl">Frequently Asked Questions (FAQs)</h1>
    <div class="gst-prose mt-5">
        <p>We understand that planning a trip can raise a lot of questions, so we’ve compiled a list of answers to some of the most common inquiries from our travelers.</p>
        <p>Whether you’re looking for details on our tours, booking process, or inclusions, you’ll find everything you need here. If you can’t find what you’re looking for, feel free to reach out to us directly – we’re happy to help!</p>
    </div>
    @if($faqs->isEmpty())
        <p class="mt-8 text-ink-soft">Our FAQs are on their way. In the meantime, ask us anything and we will reply personally.</p>
    @else
        <div class="mt-8 divide-y divide-gray-200 border-y border-gray-200">
            @foreach($faqs as $faq)
                <details class="group" @if($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-[0.95rem] font-semibold text-ink">
                        <span>{{ $loop->iteration }}. {{ $faq->question }}</span>
                        <x-icon name="chevron-down" class="size-5 shrink-0 text-brand-blue transition-transform group-open:rotate-180"/>
                    </summary>
                    <div class="gst-prose pb-5 text-[0.95rem] text-ink-soft">{!! \App\Support\Html::clean(str_starts_with(trim($faq->answer), '<') ? $faq->answer : '<p>'.e($faq->answer).'</p>') !!}</div>
                </details>
            @endforeach
        </div>
    @endif
@endsection
