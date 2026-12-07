{{-- Footer copied from goswisstours.com (2026-11-30): white with pale saltire shapes (dark navy via .is-dark when the section above it is light, initFooterTone in app.js); Call Now / Email / Address, Quick Links, Pages,
     logo + blurb; dark bottom bar with red social buttons. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png'));
    $logoWhite = asset('images/site/logo-white.png').'?v='.@filemtime(public_path('images/site/logo-white.png'));
@endphp
<footer data-site-footer class="site-footer saltire bg-white text-brand-navy {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid grid-cols-2 gap-x-6 gap-y-8 py-10 sm:gap-10 sm:py-16 lg:grid-cols-[1.2fr_0.9fr_0.9fr_1.4fr] lg:py-20">
        <ul class="col-span-2 grid gap-4 sm:col-span-1 sm:block sm:space-y-6">
            @if($tel)
                <li class="flex gap-3"><x-icon name="phone" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block font-bold sm:text-lg">Call Now</span><a class="text-sm hover:text-brand-red" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></span></li>
            @endif
            @if(!empty($site['email']))
                <li class="flex gap-3"><x-icon name="mail" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block font-bold sm:text-lg">Email</span><a class="text-sm hover:text-brand-red" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></span></li>
            @endif
            @if(!empty($site['address']))
                <li class="flex gap-3"><x-icon name="mail" class="mt-1 size-5 shrink-0 text-brand-blue footer-icon"/>
                    <span><span class="block font-bold sm:text-lg">Address</span><span class="block text-sm sm:max-w-[15rem]">{{ $site['address'] }}</span></span></li>
            @endif
        </ul>
        <nav aria-label="Quick links">
            <p class="font-bold sm:text-lg">Quick Links</p>
            <ul class="mt-3 space-y-2 text-sm sm:mt-4 sm:space-y-2.5">
                @foreach(\App\Models\TourType::active()->get(['name', 'slug']) as $t)
                    <li><a class="hover:text-brand-red" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                @endforeach
                <li><a class="hover:text-brand-red" href="{{ route('blog.index') }}">Blog</a></li>
            </ul>
        </nav>
        <nav aria-label="Pages">
            <p class="font-bold sm:text-lg">Pages</p>
            <ul class="mt-3 space-y-2 text-sm sm:mt-4 sm:space-y-2.5">
                <li><a class="hover:text-brand-red" href="{{ route('about') }}">About Us</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('terms') }}">Terms and Conditions</a></li>
                <li><a class="hover:text-brand-red" href="{{ route('team') }}">Travel Agents</a></li>
            </ul>
        </nav>
        <div class="col-span-2 border-t border-current/10 pt-6 text-center sm:col-span-1 sm:border-0 sm:pt-0 sm:text-left">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="footer-logo mx-auto h-12 w-auto sm:mx-0 sm:h-14" loading="lazy">
            <img src="{{ $logoWhite }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="footer-logo-white mx-auto hidden h-12 w-auto sm:mx-0 sm:h-14" loading="lazy">
            <p class="mx-auto mt-3 max-w-sm text-sm sm:mx-0 sm:mt-4">Enjoy personalized support from Switzerland travel experts who help you plan a seamless, unforgettable journey tailored to your interests.</p>
        </div>
    </div>
    <div class="bg-[#1e2231] text-white">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-4 text-center sm:justify-between sm:text-left">
            <p class="text-sm font-semibold">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            <ul class="flex gap-2">
                @if(!empty($site['facebook_url']))<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><x-icon name="facebook" class="size-5"/></a></li>@endif
                @if(!empty($site['email']))<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="mailto:{{ $site['email'] }}" aria-label="Email us"><x-icon name="mail" class="size-5"/></a></li>@endif
                @if($tel)<li><a class="grid size-9 place-items-center rounded bg-brand-red hover:bg-brand-red-dark" href="tel:{{ $tel }}" aria-label="Call us"><x-icon name="phone" class="size-5"/></a></li>@endif
            </ul>
        </div>
    </div>
</footer>
