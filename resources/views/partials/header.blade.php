@php
    // Header copied from goswisstours.com: logo and menu (Home, Self Drive, Chauffeur Driven, Coach Tours, Rail Tours, FAQS,
    // About Us, Contact Us). Each tour type has a pale-blue mega menu of its packages (photo cards, as on the source).
    $m = fn (?string $stem) => $stem && str_starts_with($stem, 'media/') ? $stem : ($stem ? AppModelsMedia::byStem($stem)?->path : null);
    $menus = IlluminateSupportFacadesCache::remember('header.menus.v1', 300, function () {
        $menus = [];
        foreach (['self-drive' => 'self', 'chauffeur-driven' => 'chauffeur', 'coach-tours' => 'coach', 'rail-tours' => 'rail'] as $slug => $key) {
            $type = AppModelsTourType::where('slug', $slug)->first();
            if (! $type) {
                continue;
            }
            $cards = $type->packages()->published()->with('images')->orderBy('sort')->take(8)->get()
                ->map(fn ($p) => [$p->title, route('packages.show', $p->slug), $p->coverPath(), IlluminateSupportStr::limit(trim(strip_tags((string) $p->summary)), 110)])->all();
            $menus[$key] = [$type->name, route('tours.show', $slug), $cards];
        }

        return $menus;
    }) + [];
    $menus['about'] = ['About Us', route('about'), [
        ['Why Us', url('/why-us'), 'gst-mega-whyus', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.'],
        ['Meet Our Team', route('team'), 'gst-mega-team', 'Behind every unforgettable journey is a passionate team. Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.'],
        ['Testimonials', route('testimonials'), 'gst-mega-testimonial', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.'],
        ['Blog', route('blog.index'), 'gst-mega-blog', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel. Discover how the right planning makes all the difference.'],
    ]];

