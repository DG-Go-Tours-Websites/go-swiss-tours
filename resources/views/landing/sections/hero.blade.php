@include('partials.gst.survey-hero', [
    'image' => $s['image'] ?? null, 'eyebrow' => $s['eyebrow'] ?? null, 'title' => $s['title'] ?? '', 'accent' => $s['accent'] ?? null,
    'titleAfter' => $s['title_after'] ?? null, 'text' => e($s['text'] ?? ''), 'trust' => $s['trust'] ?? null, 'h1' => true, 'large' => ! empty($tour), 'quiz' => ($tour ?? null) === 'rail-tours' ? 'rail' : 'main',
])
