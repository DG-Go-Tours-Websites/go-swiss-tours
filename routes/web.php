<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/travel-styles', [\App\Http\Controllers\TravelStyleController::class, 'index'])->name('travel-styles.index');
Route::get('/travel-styles/{slug}', [\App\Http\Controllers\TravelStyleController::class, 'show'])->name('travel-styles.show');
Route::get('/tours/{slug}', [TourTypeController::class, 'show'])->name('tours.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/meet-our-team', [PageController::class, 'team'])->name('team');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/photo-credits', [PageController::class, 'credits'])->name('credits');

Route::get('/guides', [BlogController::class, 'index'])->name('blog.index');
Route::get('/guides/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Every enquiry form posts here.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thankYou'])->name('thank-you');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';

// goswisstours.com URLs -> the same content here (301), so copied links, bookmarks and old ads keep working
foreach (['about-us' => 'about', 'contact-us' => 'contact', 'frequently-asked-questions' => 'faqs', 'testimonial' => 'testimonials',
    'guest-reviews-ratings' => 'testimonials', 'travel-agents' => 'team', 'blogs' => 'blog.index'] as $from => $to) {
    Route::get("/$from", fn () => redirect()->route($to, status: 301));
}
foreach (App\Console\Commands\SourceImport::TOUR_LANDINGS as $from => $type) {
    Route::get("/$from", fn () => redirect()->route('tours.show', $type, 301));
}
// older addresses still linked from copied text
foreach (['scottish-selfdrive', 'self-drive', 'self-drive-old'] as $from) {
    Route::get("/$from", fn () => redirect()->route('tours.show', 'self-drive', 301));
}
Route::get('/meet-the-team', fn () => redirect()->route('team', status: 301));
Route::get('/package/{slug}', fn (string $slug) => redirect()->route('packages.show', $slug, 301))->where('slug', '[A-Za-z0-9-]+');
Route::get('/{y}/{m}/{d}/{slug}', fn ($y, $m, $d, string $slug) => redirect()->route('blog.show', $slug, 301))
    ->where(['y' => '\d{4}', 'm' => '\d{2}', 'd' => '\d{2}', 'slug' => '[A-Za-z0-9-]+']);

// Landing and content pages copied from goswisstours.com: /{slug} (pages.slug; Admin > Pages). Keep last.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9][a-z0-9-]*')->name('pages.show');

// Unknown URLs run through the web middleware (session, CSRF) so the custom 404 page can show the enquiry modal.
Route::fallback(fn () => abort(404));
