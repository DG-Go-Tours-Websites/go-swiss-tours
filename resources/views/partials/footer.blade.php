{{-- Footer copied from goswisstours.com: white, centred logo, three columns (Call Now / Email / Address, Quick Links, Pages),
     then a dark bar with the copyright and red social buttons. Text sizes as on the source: headings Gilda 22px bold,
     links and details Lato 18px (#011a1d), copyright Gilda 18px light. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.webp').'?v='.@filemtime(public_path('images/site/logo.webp'));
@endphp
<footer class="site-footer bg-white text-brand-navy {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x py-12 sm:py-16 lg:py-[90px]">
        <div class="mx-auto max-w-[1290px]">
        <div class="sm:text-center"><a href="{{ route('home') }}" class="inline-block"><img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="262" height="100" class="h-16 w-auto sm:mx-auto sm:h-20 lg:h-32" loading="lazy"></a></div>
        <div class="mt-[45px] grid gap-6 px-1 sm:mt-10 sm:grid-cols-3 sm:gap-8 sm:px-0 sm:gap-5 lg:mt-[65px] lg:grid-cols-[39%_28%_20%] lg:[&>*]:p-2.5">
            <ul class="space-y-4 sm:space-y-5">
                @if($tel)
                    <li class="flex gap-3 max-sm:hidden lg:gap-[15px]"><x-icon name="phone" class="mt-1.5 size-5 shrink-0 text-brand-navy/60 max-sm:hidden"/>
                        <span><span class="block font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink sm:text-[1.375rem] sm:tracking-[.06em]">Call Now</span><a class="mt-1 inline-block text-[1rem] font-medium leading-[1.3] tracking-[1px] text-[#011a1d] sm:text-[1.125rem] sm:leading-[1.2] hover:text-brand-red" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></span></li>
                @endif
                @if(!empty($site['email']))
                    <li class="flex gap-3 lg:gap-[15px]"><x-icon name="mail" class="mt-1.5 size-5 shrink-0 text-brand-navy/60 max-sm:hidden"/>
                        <span><span class="block font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink sm:text-[1.375rem] sm:tracking-[.06em]">Email</span><a class="mt-1 inline-block text-[1rem] font-medium leading-[1.3] tracking-[1px] text-[#011a1d] sm:text-[1.125rem] sm:leading-[1.2] hover:text-brand-red" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></span></li>
                @endif
                @if(!empty($site['address']))
                    <li class="flex gap-3 lg:gap-[15px]"><x-icon name="pin" class="mt-1.5 size-5 shrink-0 text-brand-navy/60 max-sm:hidden"/>
                        <span><span class="block font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink sm:text-[1.375rem] sm:tracking-[.06em]">Address</span><span class="mt-1 block text-[1rem] font-medium leading-[1.3] tracking-[1px] text-[#011a1d] sm:text-[1.125rem] sm:leading-[1.2] sm:max-w-[16rem]">{{ $site['address'] }}</span></span></li>
                @endif
            </ul>
            <nav aria-label="Quick links">
                <p class="font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink sm:text-[1.375rem] sm:tracking-[.06em]">Quick Links</p>
                <ul class="mt-2 space-y-2.5 text-[1rem] font-medium leading-[1.2] tracking-[.08em] text-[#011a1d] sm:mt-4 sm:space-y-3 sm:text-[1.125rem] sm:tracking-[.12em]">
                    @foreach(['self-drive', 'coach-tours', 'chauffeur-driven', 'rail-tours'] as $slug)
                        @if($t = \App\Models\TourType::active()->where('slug', $slug)->first(['name', 'slug']))
                            <li><a class="hover:text-brand-red" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                        @endif
                    @endforeach
                    <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </nav>
            <nav aria-label="Pages">
                <p class="font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink sm:text-[1.375rem] sm:tracking-[.06em]">Pages</p>
                <ul class="mt-2 space-y-2.5 text-[1rem] font-medium leading-[1.2] tracking-[.08em] text-[#011a1d] sm:mt-4 sm:space-y-3 sm:text-[1.125rem] sm:tracking-[.12em]">
                    <li><a class="hover:text-brand-red" href="{{ route('about') }}">About Us</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('terms') }}">Terms and Conditions</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a class="hover:text-brand-red" href="{{ route('faqs') }}">FAQS</a></li>
                </ul>
            </nav>
            {{-- phones only, as on the source's mobile footer --}}
            <div class="sm:hidden">
                <p class="font-display text-[1.25rem] font-bold capitalize leading-[1.5] tracking-[.03em] text-ink">Travel Butler</p>
                <p class="mt-2 text-[1rem] leading-[1.3] tracking-[.03em] text-[#011a1d]">Our deep local expertise in Switzerland allows you to discover its hidden gems and iconic landscapes with ease. The Travel Butler service is thoughtfully customized to match every traveler’s preferences and travel style.</p>
            </div>
        </div>
        </div>
    </div>
    <div class="bg-brand-navy text-white">
        <div class="container-x"><div class="mx-auto flex max-w-[1290px] flex-wrap items-center justify-center gap-3 py-2.5 text-center sm:justify-between sm:px-2.5 sm:text-left">
            <p class="font-display text-[1.125rem] font-light leading-[1.2] tracking-[.06em]">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            <ul class="flex gap-2">
                @if(!empty($site['facebook_url']))<li><a class="grid size-9 place-items-center lg:size-[43px] bg-brand-red hover:bg-brand-red-dark" href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><x-icon name="facebook" class="size-5"/></a></li>@endif
                @if(!empty($site['email']))<li><a class="grid size-9 place-items-center lg:size-[43px] bg-brand-red hover:bg-brand-red-dark" href="mailto:{{ $site['email'] }}" aria-label="Email us"><x-icon name="mail" class="size-5"/></a></li>@endif
                @if($tel)<li><a class="grid size-9 place-items-center lg:size-[43px] bg-brand-red hover:bg-brand-red-dark" href="tel:{{ $tel }}" aria-label="Call us"><x-icon name="phone" class="size-5"/></a></li>@endif
            </ul>
        </div></div>
    </div>
</footer>
