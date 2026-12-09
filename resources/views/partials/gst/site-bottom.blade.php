{{-- Lower sections shared by the home page and the inner pages, as on goswisstours.com: reviews, travel made easy (payments),
     partners, our articles and the custom quote band. Optional: $testimonials, $posts, $reviewsLight (cream reviews band, as on package pages),
     $quoteOnly (only the custom quote band, as on the source's Meet Our Team page), $reviewsSlider (the reviews as a looping carousel,
     three 413px cards with 15px gaps and a soft shadow, as on the source's Testimonials page), $afterReviews (a view included right
     after the reviews, e.g. partials.gst.embark), $noArticles (no Our Articles section), $reviewsBoxed (as on the source's Rail Tours page:
     45px heading with 1px tracking and 1.1 line height, cards in a 1250px row keeping their own height). --}}
@php
    $testimonials = $testimonials ?? \App\Models\Testimonial::forPage();
    $posts = $posts ?? \App\Models\Post::featuredArticles();
    $reviewsLight = $reviewsLight ?? false;
    $reviewsSlider = $reviewsSlider ?? false;
    $reviewsBoxed = $reviewsBoxed ?? false;
    // Inner pages on phones (as the source's mobile inner pages): reviews and articles titles 25px, payments title 30px
    $innerMobile = ! request()->routeIs('home');
@endphp
@unless($quoteOnly ?? false)
{{-- 10. REVIEWS --}}
@if($testimonials->isNotEmpty())
@php $reviewsPhoto = $reviewsLight ? null : \App\Models\Media::byStem('gst-reviews'); @endphp
{{-- Dark variant as on goswisstours.com: photo (gst-reviews) under a #253667 overlay at 63% --}}
<section class="{{ $reviewsLight ? 'bg-[#f8f7f0] text-ink '.($reviewsSlider ? 'lg:pb-[100px] lg:pt-[90px]' : 'lg:py-20') : 'relative isolate overflow-hidden bg-[#253667] text-white lg:pb-[126px] lg:pt-[100px]' }} py-14" aria-labelledby="reviews-title">
    @if($reviewsPhoto)<x-picture :path="$reviewsPhoto->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    @unless($reviewsLight)<span class="absolute inset-0 -z-10 bg-[#253667]/[.63]" aria-hidden="true"></span>@endunless
    <div class="container-x">
        <div class="text-center">
            <p class="gst-eyebrow {{ $reviewsLight ? '' : 'on-dark' }}">Journey Highlights</p>
            <h2 id="reviews-title" class="gst-h2 mx-auto mt-4 max-w-3xl {{ $innerMobile ? 'max-md:!text-[1.5625rem] max-md:!leading-[1.3]' : '' }} {{ $reviewsLight ? '' : '!text-white' }} {{ $reviewsSlider || $reviewsBoxed ? 'max-w-[44rem] lg:!leading-[1.1] lg:!tracking-[1px]' : '' }} {{ $reviewsBoxed ? 'lg:!max-w-[42rem] lg:![text-wrap:wrap]' : '' }}">What Travelers Are Saying About Our Tours</h2>
        </div>
        @if($reviewsSlider)<div data-gst-slider class="relative mx-auto mt-10 max-w-[1269px] lg:mt-[30px]"><div data-track class="flex snap-x snap-mandatory items-start gap-[15px] overflow-x-auto py-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @else
        <div data-carousel="md" data-carousel-light class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:gap-[30px] md:overflow-visible md:px-0 {{ $reviewsBoxed ? 'md:items-start lg:mx-auto lg:mt-[44px] lg:max-w-[1250px]' : 'lg:mt-[50px]' }}">
            {{-- review card as on goswisstours.com: white, 30px padding, five #fec42d stars, Lato 16px text, then round photo,
                 Gilda name + small source line (the source's fixed "3 days ago" is not copied) and the colour Google "G" --}}
        @endif
            @foreach($testimonials->take($reviewsSlider ? 6 : 3) as $r)
                <figure @class(['flex shrink-0 flex-col justify-between bg-white p-[30px] text-ink', 'w-[85%] snap-center md:w-auto' => ! $reviewsSlider, 'w-[85%] snap-start shadow-[0_4px_14px_rgb(0_0_0/.1)] lg:p-[45px] sm:w-[calc((100%-15px)/2)] lg:w-[calc((100%-30px)/3)]' => $reviewsSlider])>
                    <div>
                        <span class="flex gap-[5px] text-[#fec42d]" role="img" aria-label="5 out of 5 stars">
                            @for($s = 0; $s < 5; $s++)<svg viewBox="0 0 576 512" class="h-[21px] w-[18px]" fill="currentColor" aria-hidden="true"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>@endfor
                        </span>
                        @php $quote = trim($r->quote, '“”" '); @endphp
                        <x-review-text :text="$quote" bp="md" class="mt-5 text-[1rem] {{ $reviewsSlider ? 'leading-[1.5]' : 'leading-[1.8] tracking-[.03em]' }} text-ink"/>
                    </div>
                    <figcaption class="mt-[34px] flex items-center justify-between gap-4">
                        <span class="flex items-center gap-5">
                            @if($r->photo)<x-picture :path="$r->photo" alt="" sizes="58px" class="h-14 w-[58px] shrink-0 rounded-full object-cover"/>@else<span class="grid h-14 w-[58px] shrink-0 place-items-center rounded-full bg-brand-sky text-lg font-bold text-brand-navy">{{ mb_substr($r->name, 0, 1) }}</span>@endif
                            <span>
                                <span class="block font-display text-[1.125rem] font-bold leading-[1.2] tracking-[1px] text-brand-navy">{{ $r->name }}</span>
                                @if($r->source || $r->location)<span class="block text-[0.75rem] leading-[1.5] text-brand-navy">{{ $r->source ?: $r->location }}</span>@endif
                            </span>
                        </span>
                        <svg viewBox="0 0 512 512" class="size-[41px] shrink-0" role="img" aria-label="Google review"><path fill="#167ee6" d="m492.668 211.489-208.84-.01c-9.222 0-16.697 7.474-16.697 16.696v66.715c0 9.22 7.475 16.696 16.696 16.696h117.606c-12.878 33.421-36.914 61.41-67.58 79.194L384 477.589c80.442-46.523 128-128.152 128-219.53 0-13.011-.959-22.312-2.877-32.785-1.458-7.957-8.366-13.785-16.455-13.785z"/><path fill="#12b347" d="M256 411.826c-57.554 0-107.798-31.446-134.783-77.979l-86.806 50.034C78.586 460.443 161.34 512 256 512c46.437 0 90.254-12.503 128-34.292v-.119l-50.147-86.81c-22.938 13.304-49.482 21.047-77.853 21.047z"/><path fill="#0f993e" d="M384 477.708v-.119l-50.147-86.81c-22.938 13.303-49.48 21.047-77.853 21.047V512c46.437 0 90.256-12.503 128-34.292z"/><path fill="#ffd500" d="M100.174 256c0-28.369 7.742-54.91 21.043-77.847l-86.806-50.034C12.502 165.746 0 209.444 0 256s12.502 90.254 34.411 127.881l86.806-50.034c-13.301-22.937-21.043-49.478-21.043-77.847z"/><path fill="#ff4b26" d="M256 100.174c37.531 0 72.005 13.336 98.932 35.519 6.643 5.472 16.298 5.077 22.383-1.008l47.27-47.27c6.904-6.904 6.412-18.205-.963-24.603C378.507 23.673 319.807 0 256 0 161.34 0 78.586 51.557 34.411 128.119l86.806 50.034c26.985-46.533 77.229-77.979 134.783-77.979z"/><path fill="#d93f21" d="M354.932 135.693c6.643 5.472 16.299 5.077 22.383-1.008l47.27-47.27c6.903-6.904 6.411-18.205-.963-24.603C378.507 23.672 319.807 0 256 0v100.174c37.53 0 72.005 13.336 98.932 35.519z"/></svg>
                    </figcaption>
                </figure>
            @endforeach
        </div>
        @if($reviewsSlider)
            <button type="button" data-prev aria-label="Previous review" class="absolute top-1/2 hidden size-10 -translate-y-1/2 place-items-center rounded-full bg-white text-brand-navy shadow-[0_2px_8px_rgb(0_0_0/.15)] transition hover:bg-brand-navy hover:text-white md:grid" style="left:-8px"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
            <button type="button" data-next aria-label="Next review" class="absolute top-1/2 hidden size-10 -translate-y-1/2 place-items-center rounded-full bg-white text-brand-navy shadow-[0_2px_8px_rgb(0_0_0/.15)] transition hover:bg-brand-navy hover:text-white md:grid" style="right:-8px"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
        </div>
        @endif
    </div>
</section>
@endif
@if(! empty($afterReviews))@include($afterReviews)@endif

{{-- 11. TRAVEL MADE EASY --}}
<section class="bg-white py-14 text-center lg:py-20" aria-labelledby="how-title">
    <div class="container-x">
        <p class="gst-eyebrow">Travel Made Easy</p>
        <h2 id="how-title" class="gst-h2 mx-auto mt-4 max-w-3xl {{ $innerMobile ? 'max-md:!text-[1.875rem] max-md:!leading-[1.3]' : '' }}">Stress-Free Payments with Our Simple Online Booking System</h2>
        <p class="mx-auto mt-5 max-w-2xl text-[1rem] leading-[1.3] tracking-[.03em] text-ink-soft md:text-[1.125rem] md:leading-[1.8] md:tracking-normal">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
        <ol data-carousel="md" class="-mx-4 mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2 text-left [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-4 md:overflow-visible md:px-0">
            @foreach([['wallet', 'No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.'],
                      ['shield', 'Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.'],
                      ['check', 'Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.'],
                      ['dollar', 'Flexible Payment Confirmation', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.']] as $n => [$ic, $t, $s])
                {{-- As on goswisstours.com: the first card navy (#253667) with a cream icon box, the others white with a navy border and navy icon box --}}
                <li @class(['w-[85%] shrink-0 snap-center border px-[30px] py-[30px] md:w-auto', 'border-[#253667] bg-[#253667] text-white' => $n === 0, 'border-[#253667] bg-white text-brand-navy' => $n > 0])>
                    <span @class(['grid size-[71px] place-items-center', 'bg-[#f7f2e6] text-brand-navy' => $n === 0, 'bg-[#253667] text-white' => $n > 0])><x-icon :name="$ic" class="size-9" style="stroke-width:1.4"/></span>
                    <h3 class="mt-4 text-[1.375rem] font-medium leading-[1.2] tracking-[.06em]">{{ $t }}</h3>
                    <p class="mt-2 text-[1.0625rem] leading-[1.6] tracking-[.03em] [.gst-home_&]:text-[1rem] [.gst-home_&]:leading-[1.5] [.gst-home_&]:tracking-normal">{{ $s }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 12. PARTNERS --}}
@include('partials.sections.partners')

{{-- 13. OUR ARTICLES, as on goswisstours.com: three cards (newest Travel Guide posts, Post::featuredArticles()), 30px gaps,
     soft shadow, 240px photo, cream body (30px padding): tag icon + category and calendar icon + date (Inter 14px navy),
     Gilda 20px semibold title, 245px navy rule, red READ MORE with a thin arrow. 90px above and below, 50px under the title. --}}
@if($posts->isNotEmpty() && ! ($noArticles ?? false))
<section class="bg-white py-14 lg:py-[90px]" aria-labelledby="articles-title">
    <div class="container-x">
        <h2 id="articles-title" class="gst-h2 text-center uppercase !leading-[1.2] {{ $innerMobile ? 'max-md:!text-[1.5625rem]' : '' }} [.gst-home_&]:normal-case [.gst-home_&]:!leading-[1.3]">Our Articles</h2>
        <div data-carousel="md" class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:gap-[30px] md:overflow-visible md:px-0 {{ $reviewsBoxed ? 'md:items-start lg:mx-auto lg:mt-[44px] lg:max-w-[1250px]' : 'lg:mt-[50px]' }}">
            @foreach($posts->take(3) as $post)
                @include('partials.gst.article-card', ['post' => $post, 'class' => 'w-[85%] shrink-0 snap-center md:w-auto'])
            @endforeach
        </div>
    </div>
</section>
@endif
@endunless
{{-- 14. CUSTOM QUOTE BAND --}}
<section class="bg-[#f8f7f0] py-12 text-center" aria-label="Request a quote">
    <div class="container-x">
        <p class="mx-auto max-w-3xl font-[family-name:var(--font-ui)] text-[1.0625rem] leading-[1.5] tracking-[.06em] text-[#3a3a3a] sm:text-[1.75rem] sm:leading-snug">Request your custom quote today and start planning your dream trip!</p>
        <button type="button" class="btn btn-primary btn-lg mt-6 max-md:min-w-[275px] max-md:!px-[15px]" @click="$store.modal.show()">Request A Quote</button>
        @if(!empty($site['phone']))<p class="mt-4"><a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}" class="font-display text-[1.75rem] font-medium leading-[1.2] tracking-[1px] text-brand-navy sm:text-[2.5rem]">{{ $site['phone_display'] ?: $site['phone'] }}</a></p>@endif
    </div>
</section>
