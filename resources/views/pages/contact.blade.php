{{-- Contact Us, laid out like goswisstours.com/contact-us: page hero, left column (help text, head office, email, phone,
     operating hours, Facebook), "Send Us a Message" form on navy right. Contact details: Admin > Site settings; hours copied from the source. --}}
@extends('layouts.inner')

@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $site['phone_display'] ?: ($site['phone'] ?? '');
    $address = $site['address'] ?? '';
@endphp

@section('main')
    <h2 class="sr-only">{{ $page->title }}</h2>
    <div class="grid items-start gap-12 lg:grid-cols-2">
        <div class="text-ink">
            <h2 class="gst-h2 max-md:!text-[1.875rem] max-md:!leading-[1.3]">We’re Here to Help You Explore Switzerland</h2>
            <p class="mt-6 text-[1.125rem] leading-[1.5] text-ink-soft">Have questions about one of our Switzerland packages or need assistance with booking? Our travel specialists are here to support you every step of the way.</p>

            <h3 class="mt-10 text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] sm:text-[2.8125rem]">Get in Touch with Us</h3>
            @if($address)
                <p class="mt-4 font-display text-[1.25rem] font-semibold leading-[1.2] tracking-[.05em] text-brand-navy">Head Office</p>
                <p class="text-ink-soft">{!! nl2br(e(str_replace(', ', ",\n", $address))) !!}</p>
            @endif
            @if(!empty($site['email']))
                <p class="mt-5 font-display text-[1.25rem] font-semibold leading-[1.2] tracking-[.05em] text-brand-navy">Customer Support Email:</p>
                <a class="text-ink-soft underline underline-offset-2 hover:text-brand-red" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
            @endif
            @if($tel)
                <p class="mt-5 font-display text-[1.25rem] font-semibold leading-[1.2] tracking-[.05em] text-brand-navy">Phone:</p>
                <a class="text-ink-soft hover:text-brand-red" href="tel:{{ $tel }}">{{ $phoneShown }}</a>
            @endif

            <h3 class="mt-10 text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] sm:text-[2.8125rem]">Operating Hours:</h3>
            <dl class="mt-3 space-y-4">
                @foreach([['Monday — Friday:', '9:00 AM – 7:00 PM'], ['Saturday:', '10:00 AM – 4:00 PM'], ['Sunday:', 'Closed (Available via email)']] as [$d, $h])
                    <div><dt class="font-display text-[1.25rem] font-semibold leading-[1.2] tracking-[.05em] text-brand-navy">{{ $d }}</dt><dd class="text-ink-soft">{{ $h }}</dd></div>
                @endforeach
            </dl>

            @if(!empty($site['facebook_url']))
                <h3 class="mt-10 text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] sm:text-[2.8125rem]">Connect with Us</h3>
                <a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="mt-4 inline-grid size-11 place-items-center rounded-full bg-brand-navy text-white hover:bg-brand-red" aria-label="Facebook"><x-icon name="facebook" class="size-6"/></a>
            @endif
        </div>
        <div class="bg-brand-navy px-6 py-10 text-white max-lg:order-first sm:px-12 [&_.field-label]:text-white [&_label]:text-white [&_a]:text-brand-gold">
            <h2 class="text-center text-[1.5625rem] font-bold leading-[1.1] tracking-[1px] sm:text-[2.8125rem]">Send Us a Message</h2>
            <p class="mb-7 mt-2 text-center text-[1.125rem] leading-[1.5]">Fill out the quick form below and one of our Travel Experts will respond within 24 hours.</p>
            <x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit"/>
        </div>
    </div>
@endsection

{{-- As on the source's Contact page: "Embark on Your Next Adventure" between the page content and the reviews --}}
@section('after')
    @include('partials.gst.embark')
@endsection
