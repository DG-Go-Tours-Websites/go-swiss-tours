@php
    // Header copied from goswisstours.com (2026-11-30): transparent top bar (email, phone, "Get $1,000 off", Start Your Adventure)
    // + logo and menu (Home, Self Drive, Chauffeur Driven, Coach Tours, About) with pale-blue mega menus of photo cards.
    $m = fn (string $stem) => \App\Models\Media::byStem($stem)?->path;
    $menus = [
        'self' => ['Self Drive', route('tours.show', 'self-drive'), [
            ['Scotland Tours', route('tours.show', 'self-drive'), 'gst-mega-scotland', 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
            ['England Tours', url('/england'), 'gst-mega-england', 'Discover England’s timeless charm with curated tours through historic cities, royal landmarks, and picturesque countryside — crafted for comfort, culture, and unforgettable experiences.'],
            ['Wales Tours', url('/wales'), 'gst-mega-wales', 'Explore Wales with immersive tours through its rugged coastlines, ancient castles, and charming villages — blending breathtaking scenery with rich Celtic heritage.'],
        ]],
        'chauffeur' => ['Chauffeur Driven', route('tours.show', 'chauffeur-driven'), [
            ['Scotland Tours', route('tours.show', 'chauffeur-driven'), 'gst-mega-ch-scotland', 'Experience the best of Scotland with expertly curated tours showcasing its castles, lochs, Highlands, and vibrant cities — all designed for effortless, memorable travel.'],
            ['England Tours', url('/england-chauffeur-driven'), 'gst-mega-ch-england', 'Discover England’s timeless charm with curated tours through historic cities, royal landmarks, and picturesque countryside — crafted for comfort, culture, and unforgettable experiences.'],
            ['Wales Tours', url('/wales-chauffeur-driven'), 'gst-mega-ch-wales', 'Explore Wales with immersive tours through its rugged coastlines, ancient castles, and charming villages — blending breathtaking scenery with rich Celtic heritage.'],
            ['Private Escorted Tours', url('/private-escorted'), 'gst-mega-terms', 'Travel with your own private guide and driver, with every day planned around your group.'],
        ]],
        'coach' => ['Coach Tours', route('tours.show', 'coach-tours'), [
            ['Scotland and Ireland Tours', url('/scotland-and-ireland-tours'), 'gst-mega-edinburgh', 'Combine the highlights of Scotland and Ireland on one guided coach journey.'],
            ['Scotland Tours', url('/scotland-coach-tours'), 'gst-mega-inveraray', 'Coach tours in Scotland: guided small-group journeys through the Highlands, islands and cities.'],
        ]],
        'about' => ['About', route('about'), [
            ['About Us', route('about'), 'gst-mega-edinburgh', 'Welcome to GoScottishTours, your gateway to exploring Scotland’s majestic landscapes and rich heritage.'],
            ['Meet The Team', route('team'), 'gst-mega-team', 'Meet the Scottish travel experts who’ll plan your trip.'],
            ['Testimonial', route('testimonials'), 'gst-mega-testimonial', 'Hear from travellers who’ve experienced the magic of our tours and discovered why exploring with us is the journey of a lifetime.'],
            ['Terms and Conditions', route('terms'), 'gst-mega-terms', 'Read our Terms and Conditions to understand the guidelines, policies, and important information for booking and travelling with us.'],
        ]],
    ];
    // Coach Tours menu: link list beside the cards, as on goswisstours.com (labels as written there; slug => label).
    $coachBox = ['Explore More of Scotland with Our Exclusive Tours!', [
        'the-emerald-highland-experience' => 'The Emerald & Highland Experience',
        'signature-scotland-at-leisure-self-drive' => 'Signature Scotland at Leisure (14 Days)',
        'chauffeured-charm-oxford-cotswolds-and-bath' => 'Chauffeured Charm: Oxford, Cotswolds and Bath',
        'wonders-of-wales-a-chauffeured-journey' => 'Wonders of Wales: A Chauffeured Journey',
        'legends-of-scotland-ireland' => 'Legends of Scotland & Ireland Package',
        'scottish-dreamscape' => 'Scottish Dreamscape Package',
    ]];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // Phones/tablets: the header is always dark (see-through over a dark hero, navy after scrolling or on light pages), so the white logo
    // (Saltire shield kept, wordmark white). An uploaded logo (Site settings) is shown as uploaded.
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/site/logo-white.png').'?v='.@filemtime(public_path('images/site/logo-white.png'));
    $logoDesktop = $logo ? null : asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png')); // desktop keeps the original colours
    $solid = \Illuminate\Support\Facades\View::hasSection('solid_header');
    $email = $site['email'] ?? '';
    $phone = $site['phone'] ?? '';
    $phoneDisplay = $site['phone_display'] ?: $phone;
@endphp
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $solid ? 'true' : 'false' }},
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if(! $solid) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="scrolled || mobile ? 'bg-brand-navy-dark/95 backdrop-blur shadow-lg' : 'bg-transparent'">
    {{-- Top bar --}}
    <div class="hidden border-b border-white/15 text-[0.78rem] text-white lg:block" x-show="!scrolled" x-transition.opacity>
        <div class="container-x grid grid-cols-3 items-center py-2">
            <div class="flex items-center gap-5">
                @if($email)<a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 hover:text-brand-gold"><x-icon name="mail" class="size-4"/>{{ $email }}</a>@endif
                @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="inline-flex items-center gap-2 border-l border-white/30 pl-5 hover:text-brand-gold"><x-icon name="phone" class="size-4"/>{{ $phoneDisplay }} USA/Canada</a>@endif
            </div>
            <div class="text-center">
                <button type="button" class="inline-flex items-center gap-2 border-b border-white/70 pb-0.5 font-extrabold uppercase tracking-wide hover:text-brand-gold"
                        data-title="Get $1,000 off your Scotland trip" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">
                    <x-icon name="sparkle" class="size-4"/> Get $1,000 Off
                </button>
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-white btn-sm" @click="$store.modal.show()">Start Your Adventure</button>
            </div>
        </div>
    </div>

    {{-- Logo + menu --}}
    <div class="container-x flex items-center justify-between gap-4 text-white transition-[padding] duration-300" :class="scrolled || mobile ? 'py-2.5' : 'py-4'">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['brand_name'] }}">
            <picture>@if($logoDesktop)<source media="(min-width: 1024px)" srcset="{{ $logoDesktop }}">@endif<img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="260" height="68" class="h-11 w-auto lg:h-12"></picture>
        </a>

        <nav class="hidden lg:flex items-center gap-1 whitespace-nowrap text-[0.9rem] xl:text-[1.02rem]" aria-label="Main">
            <a href="{{ route('home') }}" class="px-2 py-2 hover:text-brand-gold xl:px-4" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($menus as $key => [$label, $href, $cards])
                <div @mouseenter="hover('{{ $key }}')" @mouseleave="menu === '{{ $key }}' && (menu = null)">
                    <span class="inline-flex items-center" :class="menu === '{{ $key }}' && 'text-brand-gold'">
                        <a href="{{ $href }}" class="py-2 pl-2 pr-1 hover:text-brand-gold xl:pl-4">{{ $label }}</a>
                        <button type="button" class="py-2 pr-2 xl:pr-4" :aria-expanded="menu === '{{ $key }}'" aria-controls="mega-{{ $key }}" aria-label="Show the {{ $label }} menu"
                                @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'">
                            <span class="inline-flex transition" :class="menu === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                    </span>
                    <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms
                         class="absolute inset-x-0 top-full whitespace-normal before:absolute before:inset-x-0 before:-top-4 before:h-4">
                        <div class="container-x">
                            <div class="grid gap-6 bg-[#d3e6f4] p-6 text-brand-navy shadow-2xl" style="grid-template-columns: repeat({{ count($cards) === 2 ? 3 : count($cards) }}, minmax(0, 1fr))">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="group block min-w-0" @click="menu = null">
                                        <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">
                                            @if($p = $m($stem))<x-picture :path="$p" sizes="24rem" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                                        </span>
                                        <span class="mt-3 block text-lg font-semibold text-brand-blue group-hover:text-brand-red">{{ $title }}</span>
                                        <span class="mt-1 block text-[0.8rem] leading-snug text-ink-soft">{{ $text }}</span>
                                    </a>
                                @endforeach
                                @if($key === 'coach')
                                    <div class="-my-6 -mr-6 min-w-0 bg-brand-sky p-6">
                                        <p class="text-2xl font-bold leading-tight text-brand-blue">{{ $coachBox[0] }}</p>
                                        <ul class="mt-4 space-y-3 text-[0.95rem]">
                                            @foreach($coachBox[1] as $slug => $t)
                                                <li><a href="{{ route('packages.show', $slug) }}" class="flex items-start gap-2.5 text-ink hover:text-brand-red" @click="menu = null"><x-icon name="castle" class="mt-0.5 size-4 shrink-0 text-brand-red"/>{{ $t }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <a href="{{ route('contact') }}" class="px-2 py-2 hover:text-brand-gold xl:px-4" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>

        <button type="button" class="lg:hidden flex shrink-0 items-center gap-2 rounded-full border-2 border-white py-1.5 pl-4 pr-3 text-xs font-extrabold uppercase tracking-[0.14em]" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile mega menu (below lg): fills the screen under the bar and locks the page scroll. Quick actions on top,
         then one accordion per menu with "View all" + a grid of photo tiles (the same $menus cards as desktop),
         simple links, and contact details at the bottom. --}}
    <nav id="mobile-menu" class="lg:hidden bg-white text-brand-navy" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: 'self' }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobile)"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex h-[calc(100svh-4rem)] flex-col overflow-y-auto overscroll-contain">
            <div class="container-x grid grid-cols-2 gap-2 border-b border-brand-sky py-3">
                <button type="button" class="btn btn-primary btn-sm" @click="mobile = false; $store.modal.show()">Free Quote</button>
                @if($phone)
                    <a class="btn btn-outline-blue btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-3.5"/> Call Us</a>
                @else
                    <a class="btn btn-outline-blue btn-sm" href="{{ route('contact') }}">Contact Us</a>
                @endif
            </div>

            <div class="container-x py-1">
                <a class="flex items-center justify-between border-b border-brand-sky py-3.5 text-[0.95rem] font-bold" href="{{ route('home') }}">Home</a>
                @foreach($menus as $key => [$label, $href, $cards])
                    <div class="border-b border-brand-sky">
                        <button type="button" class="flex w-full items-center justify-between py-3.5 text-[0.95rem] font-bold" :class="sec === '{{ $key }}' && 'text-brand-blue'"
                                :aria-expanded="sec === '{{ $key }}'" aria-controls="m-{{ $key }}" @click="sec = sec === '{{ $key }}' ? null : '{{ $key }}'">
                            {{ $label }}
                            <span class="grid size-7 place-items-center rounded-full bg-brand-sky-light transition" :class="sec === '{{ $key }}' && 'rotate-180 bg-brand-sky'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                        <div id="m-{{ $key }}" x-show="sec === '{{ $key }}'" x-cloak class="pb-4">
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($cards as [$title, $url, $stem, $text])
                                    <a href="{{ $url }}" class="group relative block h-28 overflow-hidden rounded-lg bg-brand-sky {{ $loop->last && $loop->count % 2 ? 'col-span-2' : '' }}" @click="mobile = false">
                                        @if($p = $m($stem))<x-picture :path="$p" alt="" sizes="(min-width: 640px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                                        <span class="absolute inset-0 bg-gradient-to-t from-[#021a29]/85 via-[#021a29]/25 to-transparent"></span>
                                        <span class="absolute inset-x-3 bottom-2.5 text-[0.85rem] font-bold leading-tight text-white">{{ $title }}</span>
                                    </a>
                                @endforeach
                            </div>
                            @if($key === 'coach')
                                <div class="mt-3 rounded-lg bg-brand-sky-light p-4">
                                    <p class="text-[0.95rem] font-bold leading-snug text-brand-blue">{{ $coachBox[0] }}</p>
                                    <ul class="mt-2 text-[0.9rem]">
                                        @foreach($coachBox[1] as $slug => $t)
                                            <li><a href="{{ route('packages.show', $slug) }}" class="flex items-start gap-2.5 py-1.5" @click="mobile = false"><x-icon name="castle" class="mt-0.5 size-4 shrink-0 text-brand-red"/>{{ $t }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <a href="{{ $href }}" class="mt-3 inline-flex items-center gap-1.5 text-[0.8rem] font-bold uppercase tracking-wider text-brand-blue" @click="mobile = false">View all {{ $label }} <x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                @endforeach
                <a class="flex items-center justify-between border-b border-brand-sky py-3.5 text-[0.95rem] font-bold" href="{{ route('contact') }}" @click="mobile = false">Contact Us</a>
                <div class="grid grid-cols-2 gap-x-4 py-2 text-[0.9rem] font-semibold">
                    @foreach([['Destinations', route('destinations.index')], ['All Packages', route('packages.index')], ['Travel Blog', route('blog.index')], ['FAQs', route('faqs')], ['Testimonials', route('testimonials')]] as [$t, $u])
                        <a class="flex items-center justify-between border-b border-brand-sky py-3" href="{{ $u }}" @click="mobile = false">{{ $t }} <x-icon name="arrow-right" class="size-3.5 text-brand-blue"/></a>
                    @endforeach
                </div>
            </div>

            <div class="mt-auto bg-brand-sky-light">
                <div class="container-x space-y-2 py-4 text-sm">
                    <button type="button" class="flex w-full items-center gap-3 rounded-lg bg-brand-navy px-4 py-3 text-left text-white"
                            data-title="Get $1,000 off your Scotland trip" @click="mobile = false; $store.modal.show({form:'header_modal', ...$el.dataset})">
                        <x-icon name="sparkle" class="size-5 shrink-0 text-brand-gold"/>
                        <span><span class="block font-bold">Get $1,000 Off</span><span class="block text-[0.75rem] text-white/75">Ask us how to save on your Scotland trip</span></span>
                    </button>
                    @if($phone)<a class="flex items-center gap-3 py-1 font-semibold" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-4 text-brand-blue"/>{{ $phoneDisplay }} <span class="text-ink-soft font-normal">USA/Canada</span></a>@endif
                    @if($email)<a class="flex items-center gap-3 py-1 font-semibold" href="mailto:{{ $email }}"><x-icon name="mail" class="size-4 text-brand-blue"/>{{ $email }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
