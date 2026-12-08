{{-- Testimonials, laid out like goswisstours.com/testimonials (2026-12-08): survey hero (large card), then the cream
     "What Travelers Are Saying About Our Tours" band as a looping carousel of six reviews (three cards visible, autoplay),
     the Embark band, payments, partners and the quote band (no Our Articles, as on the source). All of it comes from
     partials/gst/site-bottom (reviewsSlider, afterReviews, noArticles). Reviews: Admin > Testimonials. --}}
@extends('layouts.inner', ['sidebar' => false, 'reviewsSlider' => true, 'afterReviews' => 'partials.gst.embark', 'noArticles' => true])

@section('after')
@endsection
