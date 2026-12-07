{{-- Lower sections shared by the home page and the inner pages, as on goswisstours.com: reviews, travel made easy (payments),
     partners, our articles and the custom quote band. Optional: $testimonials, $posts, $reviewsLight (cream reviews band, as on package pages). --}}
@php
    $testimonials = $testimonials ?? \App\Models\Testimonial::forPage();
    $posts = $posts ?? \App\Models\Post::published()->take(3)->get();
    $reviewsLight = $reviewsLight ?? false;
@endphp
{{-- 10. REVIEWS --}}
@if($testimonials->isNotEmpty())
@php $reviewsPhoto = $reviewsLight ? null : \App\Models\Media::byStem('gst-reviews'); @endphp
{{-- Dark variant as on goswisstours.com: photo (gst-reviews) under a #253667 overlay at 63% --}}
<section class="{{ $reviewsLight ? 'bg-[#f8f7f0] text-ink' : 'relative isolate overflow-hidden bg-[#253667] text-white' }} py-14 lg:py-20" aria-labelledby="reviews-title">
    @if($reviewsPhoto)<x-picture :path="$reviewsPhoto->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    @unless($reviewsLight)<span class="absolute inset-0 -z-10 bg-[#253667]/[.63]" aria-hidden="true"></span>@endunless
    <div class="container-x">
        <div class="text-center">
            <p class="gst-eyebrow {{ $reviewsLight ? '' : 'on-dark' }}">Journey Highlights</p>
            <h2 id="reviews-title" class="gst-h2 mx-auto mt-4 max-w-3xl {{ $reviewsLight ? '' : '!text-white' }}">What Travelers Are Saying About Our Tours</h2>
        </div>
        <div data-carousel="md" data-carousel-light class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($testimonials->take(3) as $r)
                <figure class="flex w-[85%] shrink-0 snap-center flex-col justify-between bg-white p-5 text-ink shadow-sm md:w-auto">
                    <div><span class="text-[0.8rem] text-brand-gold" aria-label="5 stars">★★★★★</span>
                        @php $quote = trim($r->quote, '“”" '); @endphp
                        <x-review-text :text="$quote" bp="md" class="mt-3 text-[1rem] leading-[1.8] tracking-[.03em]"/></div>
                    <figcaption class="mt-5 flex items-center justify-between gap-3">
                        <span class="flex items-center gap-3">
                            @if($r->photo)<x-picture :path="$r->photo" alt="" sizes="3rem" class="size-10 rounded-full object-cover"/>@else<span class="grid size-10 place-items-center rounded-full bg-brand-sky text-sm font-bold text-brand-navy">{{ mb_substr($r->name, 0, 1) }}</span>@endif
                            <span class="text-[1rem] font-semibold tracking-[.03em]">{{ $r->name }}</span>
                        </span>
                        <span class="text-2xl font-bold text-[#4285f4]" aria-label="Google review">G</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 11. TRAVEL MADE EASY --}}
<section class="bg-white py-14 text-center lg:py-20" aria-labelledby="how-title">
    <div class="container-x">
        <p class="gst-eyebrow">Travel Made Easy</p>
        <h2 id="how-title" class="gst-h2 mx-auto mt-4 max-w-3xl">Stress-Free Payments with Our Simple Online Booking System</h2>
        <p class="mx-auto mt-5 max-w-2xl text-[1.125rem] leading-[1.8] text-ink-soft">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.</p>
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

{{-- 13. OUR ARTICLES --}}
@if($posts->isNotEmpty())
<section class="bg-white py-14 lg:py-20" aria-labelledby="articles-title">
    <div class="container-x">
        <h2 id="articles-title" class="gst-h2 text-center uppercase !leading-[1.2] [.gst-home_&]:normal-case [.gst-home_&]:!leading-[1.3]">Our Articles</h2>
        <div data-carousel="md" class="-mx-4 mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($posts->take(3) as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="block w-[85%] shrink-0 snap-center bg-[#f8f7f0]/65 shadow-md md:w-auto">
                    <span class="block aspect-[16/8] overflow-hidden bg-brand-sky-light">@if($post->image)<x-picture :path="$post->image" sizes="(min-width: 768px) 24rem, 85vw" class="h-full w-full object-cover"/>@endif</span>
                    <span class="block p-4">
                        <span class="flex items-center gap-3 text-[0.875rem]"><span>{{ $post->category ?: 'Travel Guide' }}</span><span class="text-brand-navy/40">|</span><span>{{ $post->published_at?->format('F j, Y') }}</span></span>
                        <span class="mt-3 block font-display text-[1.25rem] font-semibold leading-[1.3] tracking-[.03em] text-brand-navy">{{ $post->title }}</span>
                        <span class="mt-3 block h-px w-2/5 bg-brand-navy/60"></span>
                        <span class="mt-3 inline-flex items-center gap-1.5 text-[1rem] font-semibold uppercase leading-none tracking-[.08em] text-brand-red">Read More <x-icon name="arrow-right" class="size-3.5"/></span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- 14. CUSTOM QUOTE BAND --}}
<section class="bg-[#f8f7f0] py-12 text-center" aria-label="Request a quote">
    <div class="container-x">
        <p class="mx-auto max-w-3xl font-[family-name:var(--font-ui)] text-[1.2rem] leading-snug tracking-[.06em] text-[#3a3a3a] sm:text-[1.75rem]">Request your custom quote today and start planning your dream trip!</p>
        <button type="button" class="btn btn-primary mt-6" @click="$store.modal.show()">Request A Quote</button>
        @if(!empty($site['phone']))<p class="mt-4"><a href="tel:{{ preg_replace('/[^+\d]/', '', $site['phone']) }}" class="font-display text-[1.6rem] tracking-[.1em] text-brand-navy">{{ $site['phone_display'] ?: $site['phone'] }}</a></p>@endif
    </div>
</section>
