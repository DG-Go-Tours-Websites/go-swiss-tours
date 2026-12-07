{{-- Contact Us, laid out like goswisstours.com/contact-us: survey hero, contact information boxes left, the enquiry form
     in an orange frame right, Google Maps link, testimonials. Contact details: Admin > Site settings. --}}
@extends('layouts.inner', ['sidebar' => false, 'contactToday' => false])

@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $phoneShown = $site['phone_display'] ?: ($site['phone'] ?? '');
    $address = $site['address'] ?? '';
    $boxes = array_filter([
        ($site['email'] ?? '') ? ['mail', 'Email:', $site['email'], 'mailto:'.$site['email']] : null,
        $tel ? ['phone', 'Telephone:', $phoneShown.' USA/Canada', 'tel:'.$tel] : null,
        $address ? ['pin', 'Location:', $address, 'https://www.google.com/maps/search/?api=1&query='.urlencode($address)] : null,
    ]);
@endphp

@section('main')
    <h1 class="sr-only">{{ $page->title }}</h1>
    <div class="grid items-start gap-12 lg:grid-cols-2">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-brand-blue">Contact Information</h2>
            @if(trim(strip_tags($content)) !== '' && ! str_contains($content, 'Sometimes it'))<div class="gst-prose mt-4">{!! $content !!}</div>@endif
            <ul class="mt-6 space-y-4">
                @foreach($boxes as [$ic, $label, $value, $href])
                    <li>
                        <a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="flex items-center gap-5 rounded-lg border border-brand-red/20 bg-white px-6 py-4 shadow-[0_2px_10px_rgb(178 86 64/0.25)] hover:border-brand-red/50">
                            <x-icon :name="$ic" class="size-6 shrink-0 text-brand-red"/>
                            <span><span class="block font-semibold text-ink">{{ $label }}</span><span class="block text-[1.05rem] font-semibold text-ink-soft">{{ $value }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="border-[6px] border-brand-orange bg-white p-5 sm:p-7">
            <h2 class="text-center text-xl font-bold">Send us a message</h2>
            <p class="mb-5 mt-1 text-center text-sm text-ink-soft">A Switzerland travel specialist will reply within 24 hours.</p>
            <x-enquiry-form form-id="contact" form-name="contact" :extras="true" submit-label="Submit"/>
        </div>
    </div>
    @if($address)
        <div class="mt-16 text-center">
            <h2 class="text-2xl font-extrabold">Find Us on Google Maps</h2>
            <a class="btn btn-outline-blue mt-4" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}"><x-icon name="pin" class="size-4"/> Open our office in Google Maps</a>
        </div>
    @endif
@endsection
