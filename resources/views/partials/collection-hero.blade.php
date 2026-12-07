{{-- Destination and travel-style pages use the same hero as the landing pages (centred headline + red-framed survey).
     Params: $heroImage (media path or null), $eyebrow, $title and $accent (together the page h1), $lead. --}}
@include('partials.gst.survey-hero', [
    'image' => $heroImage, 'eyebrow' => $eyebrow, 'title' => $title, 'accent' => $accent, 'titleAfter' => null,
    'text' => e((string) $lead), 'trust' => null, 'h1' => true,
])
