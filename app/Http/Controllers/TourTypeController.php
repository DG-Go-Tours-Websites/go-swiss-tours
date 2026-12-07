<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;

class TourTypeController extends Controller
{
    public function show(string $slug)
    {
        $type = TourType::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Tour type pages copied from goswisstours.com (/selfdrive, /chauffeur-driven, /coach-tours): Admin > Pages "tour-{slug}"
        if ($landing = Page::where('key', "tour-{$type->slug}")->where('template', 'landing')->first()) {
            return PageController::landing($landing, [['name' => 'Home', 'url' => url('/')], ['name' => $type->name, 'url' => route('tours.show', $type->slug)]]);
        }
        $packages = $type->packages()->published()->with(['tourType', 'destination', 'images'])->get();

        [$faqs, $ownFaqs] = Faq::forPage('tour_type_id', $type->id);

        return view('tours.show', [
            'page' => Page::byKey('home'), 'testimonials' => Testimonial::forPage('tour_type_id', $type->id), 'faqs' => $faqs, 'ownFaqs' => $ownFaqs,
            'type' => $type, 'packages' => $packages, 'others' => TourType::active()->where('id', '!=', $type->id)->get(),
            'seo' => Seo::make($type->seo_title ?: "{$type->name} Tours", $type->meta_description ?: $type->summary, [
                'image' => $type->image, 'schema' => $ownFaqs ? [Seo::faqSchema($faqs)] : [],
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Tours', 'url' => route('packages.index')], ['name' => $type->name, 'url' => route('tours.show', $type->slug)]],
            ]),
        ]);
    }
}
