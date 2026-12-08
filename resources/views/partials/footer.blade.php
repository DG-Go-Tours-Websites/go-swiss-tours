{{-- Footer copied from goswisstours.com: white, centred logo, three columns (Call Now / Email / Address, Quick Links, Pages),
     then a dark bar with the copyright and red social buttons. Text sizes as on the source: headings Gilda 22px bold,
     links and details Lato 18px (#011a1d), copyright Gilda 18px light. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png'));
@endphp
<footer class="site-footer bg-white text-brand-navy {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x py-12 sm:py-16">
        <div class="text-center"><a href="{{ route('home') }}"><img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="mx-auto h-14 w-auto sm:h-16" loading="lazy"></a></div>
        <div class="mx-auto mt-10 grid max-w-5xl gap-8 sm:grid-cols-3 sm:gap-10">
            <ul class="space-y-5">
                @if($tel)
                    <li class="flex gap-3"><x-icon name="phone" class="mt-1 size-5 shrink-0 text-brand-navy/60"/>
                        <span><span class="block font-display text-[1.375rem] font-bold capitalize leading-[1.5] tracking-[.06em] text-ink">Call Now</span><a class="mt-1 inline-block text-[1.125rem] font-medium leading-[1.2] tracking-[1px] text-[#011a1d] hover:text-brand-red" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></span></li>
                @endif
                @if(!empty($site['email']))
                    <li class="flex gap-3"><x-icon name="mail" class="mt-1 size-5 shrink-0 text-brand-navy/60"/>
                        <span><span class="block font-display text-[1.375rem] font-bold capitalize leading-[1.5] tracking-[.06em] text-ink">Email</span><a class="mt-1 inline-block text-[1.125rem] font-medium leading-[1.2] tracking-[1px] text-[#011a1d] hover:text-brand-red" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></span></li>
                @endif
                @if(!empty($site['address']))
                    <li class="flex gap-3"><x-icon name="pin" class="mt-1 size-5 shrink-0 text-brand-navy/60"/>
                        <span><span class="block font-display text-[1.375rem] font-bold capitalize leading-[1.5] tracking-[.06em] text-ink">Address</span><span class="mt-1 block text-[1.125rem] font-medium leading-[1.2] tracking-[1px] text-[#011a1d] sm:max-w-[16rem]">{{ $site['address'] }}</span></span></li>
                @endif
            </ul>
            <nav aria-label="Quick links">
                <p class="font-display text-[1.375rem] font-bold capitalize leading-[1.5] tracking-[.06em] text-ink">Quick Links</p>
                <ul class="mt-4 space-y-3 text-[1.125rem] font-medium leading-[1.2] tracking-[.12em] text-[#011a1d]">
                    @foreach(['self-drive', 'coach-tours', 'chauffeur-driven', 'rail-tours'] as $slug)
                        @if($t = \App\Models\TourType::active()->where('slug', $slug)->first(['name', 'slug']))
                            <li><a class="hover:text-brand-red" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                        @endif
                    @endforeach
                    <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </nav>
            <nav aria-label="Pages">
                <p class="font-display text-[1.375rem] font-bold capitalize leading-[1.5] tracking-[.06em] text-ink">Pages</p>
                <ul class="mt-4 space-y-3 text-[1.125rem] font-medium leading-[1.2] tracking-[.12em] text-[#011a1d]">
                    <li><a class="hover:text-brand-red" href="{{ route('about') }}">About Us</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('terms') }}">Terms and Conditions</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('faqs') }}">FAQS</a></li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="bg-brand-navy text-white">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-4 text-center sm:justify-between sm:text-left">
            <p class="font-display text-[1.125rem] font-light leading-[1.2] tracking-[.06em]">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            <ul class="flex gap-2">
                @if(!empty($site['facebook_url']))<li><a class="grid size-9 place-items-center bg-brand-red hover:bg-brand-red-dark" href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><x-icon name="facebook" class="size-5"/></a></li>@endif
                @if(!empty($site['email']))<li><a class="grid size-9 place-items-center bg-brand-red hover:bg-brand-red-dark" href="mailto:{{ $site['email'] }}" aria-label="Email us"><x-icon name="mail" class="size-5"/></a></li>@endif
                @if($tel)<li><a class="grid size-9 place-items-center bg-brand-red hover:bg-brand-red-dark" href="tel:{{ $tel }}" aria-label="Call us"><x-icon name="phone" class="size-5"/></a></li>@endif
            </ul>
        </div>
    </div>
</footer>
