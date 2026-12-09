@php
    // Header copied from goswisstours.com: logo and menu (Home, Self Drive, Chauffeur Driven, Coach Tours, Rail Tours, FAQS,
    // About Us). Each tour type and About Us has a full-width cream mega menu laid out like the source (see the panels below).
    $m = fn (?string $stem) => $stem && str_starts_with($stem, 'media/') ? $stem : ($stem ? \App\Models\Media::byStem($stem)?->path : null);
    $menus = \Illuminate\Support\Facades\Cache::remember('header.menus.v1', 300, function () {
        $menus = [];
        foreach (['self-drive' => 'self', 'chauffeur-driven' => 'chauffeur', 'coach-tours' => 'coach', 'rail-tours' => 'rail'] as $slug => $key) {
            $type = \App\Models\TourType::where('slug', $slug)->first();
            if (! $type) {
                continue;
            }
            $cards = $type->packages()->published()->with('images')->orderBy('sort')->take(8)->get()
                ->map(fn ($p) => [$p->title, route('packages.show', $p->slug), $p->coverPath(), \Illuminate\Support\Str::limit(trim(strip_tags((string) $p->summary)), 110)])->all();
            $menus[$key] = [$type->name, route('tours.show', $slug), $cards];
        }

        return $menus;
    }) + [];
    $menus['about'] = ['About Us', route('about'), [
        ['Why Us', url('/why-us'), 'gst-mega-whyus', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.'],
        ['Meet Our Team', route('team'), 'gst-mega-team', 'Behind every unforgettable journey is a passionate team. Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.'],
        ['Testimonials', route('testimonials'), 'gst-mega-testimonial', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.'],
        ['Blogs', route('blog.index'), 'gst-mega-blog', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel. Discover how the right planning makes all the difference.'],
    ]];
    // Mega menu panels copied from goswisstours.com: left photo card (title, text) and the heading over the package list.
    $panels = [
        'self' => ['gst-mega-self', 'Discover Switzerland Your Way', 'Explore alpine roads, scenic passes, and lakeside towns with expertly planned self-drive itineraries — freedom without the planning stress.', 'Discover Even More of Switzerland on Our Self-Drive Tours'],
        'chauffeur' => ['gst-mega-chauffeur', 'Travel Switzerland in Comfort', 'Explore alpine landscapes, elegant cities, and lakeside towns with a professional private driver — seamless travel without the stress.', 'Discover Even More of Switzerland on Our Private Chauffeur Tours'],
        'coach' => ['gst-mega-coach', 'Explore Switzerland with Ease', 'Experience alpine scenery, lakeside towns, and historic cities aboard comfortable, modern coaches — seamless travel without the logistics.', 'Discover Even More of Switzerland on Our Coach Tours'],
        'rail' => ['gst-mega-rail', 'Journey Through Switzerland by Rail', 'See breathtaking Alps, charming villages, and iconic routes aboard Switzerland’s legendary trains, with every journey thoughtfully planned.', 'Experience Switzerland’s Most Scenic Rail Routes'],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    // White wordmark for the transparent header over the home hero (an uploaded logo, Site settings, is shown as uploaded).
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/site/logo-white.png').'?v='.@filemtime(public_path('images/site/logo-white.png'));
    // Coloured logo: the sticky (scrolled) header and light pages, as on goswisstours.com. An uploaded logo is used in both states.
    $logoColour = $logo ? $logoSrc : asset('images/site/logo.webp').'?v='.@filemtime(public_path('images/site/logo.webp'));
    $light = \Illuminate\Support\Facades\View::hasSection('light_header'); // inner pages: light grey bar, navy text, coloured logo (as on goswisstours.com)
    $solid = $light || \Illuminate\Support\Facades\View::hasSection('solid_header');
    if ($light) { $logoSrc = $logoColour; }
    $email = $site['email'] ?? '';
    $phone = $site['phone'] ?? '';
    $phoneDisplay = $site['phone_display'] ?: $phone;
@endphp
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $solid ? 'true' : 'false' }}, get bar() { return this.scrolled || this.mobile || this.menu !== null },
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if(! $solid) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="{{ $light ? "'bg-[#f7f8fa]'" : "bar ? 'bg-[#fdfaf5] shadow-[1px_2px_5px_rgb(0_0_0/.15)]' : 'bg-transparent'" }}">
    {{-- Home (transparent over the hero): white logo and menu at the top; after scrolling the bar turns cream (#fdfaf5, the source's
         sticky header) with the coloured logo and navy menu. Light pages: always #f7f8fa, coloured logo, navy menu. --}}
    <div class="container-x flex items-center justify-between gap-4 xl:px-[45px] {{ $light ? 'text-brand-navy' : 'text-white' }} transition-[padding,color] duration-300"
         :class="[bar ? 'py-2 lg:py-3' : 'py-3'{{ $light ? '' : ", bar ? '!text-brand-navy' : ''" }}]">
        <a href="{{ route('home') }}" class="shrink-0{{ $light ? ' max-lg:py-0.5' : '' }}" aria-label="{{ $site['brand_name'] }}">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="189" height="72" class="{{ $light ? 'h-[4.5rem]' : 'h-11 lg:h-[4.5rem]' }} w-auto" @unless($light) :class="(bar) && 'hidden'" @endunless>
            @unless($light)<img src="{{ $logoColour }}" alt="{{ $site['brand_name'] }}" width="189" height="72" class="hidden h-11 w-auto lg:h-[4.5rem]" :class="(bar) && '!block'">@endunless
        </a>

        <nav class="hidden lg:flex items-center whitespace-nowrap font-[family-name:var(--font-nav)] text-[0.75rem] font-medium uppercase xl:text-[0.9375rem]" aria-label="Main">
            <a href="{{ route('home') }}" class="px-2 py-2 hover:text-brand-red aria-[current=page]:text-brand-red xl:px-[15px]" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($menus as $key => [$label, $href, $cards])
                @if($key === 'about')<a href="{{ route('faqs') }}" class="px-2 py-2 hover:text-brand-red aria-[current=page]:text-brand-red xl:px-[15px]" @if(request()->routeIs('faqs')) aria-current="page" @endif>FAQS</a>@endif
                <div @mouseenter="hover('{{ $key }}')" @mouseleave="menu === '{{ $key }}' && (menu = null)">
                    <span class="inline-flex items-center">
                        <a href="{{ $href }}" class="py-2 pl-2 pr-1 hover:text-brand-red xl:pl-[15px]">{{ $label }}</a>
                        <button type="button" class="py-2 pr-2 xl:pr-[15px]" :aria-expanded="menu === '{{ $key }}'" aria-controls="mega-{{ $key }}" aria-label="Show the {{ $label }} menu"
                                @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'">
                            <span class="inline-flex transition-colors" :class="menu === '{{ $key }}' && 'text-brand-red'"><svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3 7h18l-9 11Z"/></svg></span>
                        </button>
                    </span>
                    <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms
                         class="absolute inset-x-0 top-full whitespace-normal before:absolute before:inset-x-0 before:-top-4 before:h-4">
                        {{-- Full-width cream panel as on goswisstours.com. Tour types: photo card left, heading + two columns of
                             packages (red diamond bullets) + "View More Packages" right. About Us: four photo cards. --}}
                        <div class="bg-[#f7f2eb] font-sans normal-case shadow-[0_8px_16px_rgb(0_0_0/.08)]">
                            <div class="container-x xl:px-[45px]">
                                @if($key === 'about')
                                    <div class="grid grid-cols-4">
                                        @foreach($cards as [$title, $url, $stem, $text])
                                            <a href="{{ $url }}" class="group block p-5" @click="menu = null">
                                                <span class="block aspect-[283/150] overflow-hidden bg-brand-sky">
                                                    @if($p = $m($stem))<x-picture :path="$p" sizes="18rem" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                                                </span>
                                                <span class="mt-5 block font-display text-[18px] font-semibold uppercase leading-6 tracking-[1px] text-brand-navy group-hover:text-brand-red">{{ $title }}</span>
                                                <span class="mt-5 block text-[16px] font-light leading-[1.3] tracking-normal text-[#363636]">{{ $text }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    @php [$pStem, $pTitle, $pText, $pHeading] = $panels[$key]; @endphp
                                    <div class="grid grid-cols-[minmax(0,381px)_minmax(0,1fr)] gap-10">
                                        <a href="{{ $href }}" class="group block p-5" @click="menu = null">
                                            <span class="block aspect-[341/200] overflow-hidden bg-brand-sky">
                                                @if($p = $m($pStem))<x-picture :path="$p" sizes="22rem" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif
                                            </span>
                                            <span class="mt-5 block font-display text-[18px] font-semibold uppercase leading-6 tracking-[1px] text-brand-navy group-hover:text-brand-red">{{ $pTitle }}</span>
                                            <span class="mt-5 block text-[16px] leading-[1.3] tracking-normal text-[#363636]">{{ $pText }}</span>
                                        </a>
                                        <div class="py-5">
                                            <p class="font-display text-[26px] font-semibold leading-[26px] tracking-[1px] text-brand-navy">{{ $pHeading }}</p>
                                            <ul class="mt-6 grid grid-cols-2 gap-x-8 gap-y-[23px]">
                                                @foreach($cards as [$title, $url])
                                                    <li><a href="{{ $url }}" class="group/pkg block text-[15px] leading-[18px] tracking-[1px] text-[#363636] hover:text-brand-red" @click="menu = null">
                                                        <svg class="mr-2 inline-block size-[14px] -translate-y-px text-brand-red" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true" focusable="false"><path d="M8 1.5 14.5 8 8 14.5 1.5 8Z"/><path d="M8 5 11 8 8 11 5 8Z" fill="currentColor" stroke="none"/></svg>{{ $title }}
                                                    </a></li>
                                                @endforeach
                                            </ul>
                                            <p class="mt-6 text-right"><a href="{{ $href }}" class="inline-flex items-center gap-1.5 font-[family-name:var(--font-nav)] text-[15px] font-medium text-[#363636] hover:text-brand-red" @click="menu = null">View More Packages <span aria-hidden="true">⟶</span></a></p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <a href="{{ route('contact') }}" class="px-2 py-2 hover:text-brand-red aria-[current=page]:text-brand-red xl:px-[15px]" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>

        {{-- Phones/tablets: a 32px outlined menu icon, as on the source --}}
        <button type="button" class="relative grid size-8 shrink-0 place-items-center rounded-[3px] border-2 border-current lg:hidden" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span class="sr-only" x-text="mobile ? 'Close menu' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-5" x-show="!mobile"/>
            <x-icon name="x" class="size-5" x-show="mobile" x-cloak/>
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
                            data-title="Get $1,000 off your Switzerland trip" @click="mobile = false; $store.modal.show({form:'header_modal', ...$el.dataset})">
                        <x-icon name="sparkle" class="size-5 shrink-0 text-brand-gold"/>
                        <span><span class="block font-bold">Get $1,000 Off</span><span class="block text-[0.75rem] text-white/75">Ask us how to save on your Switzerland trip</span></span>
                    </button>
                    @if($phone)<a class="flex items-center gap-3 py-1 font-semibold" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-4 text-brand-blue"/>{{ $phoneDisplay }}</a>@endif
                    @if($email)<a class="flex items-center gap-3 py-1 font-semibold" href="mailto:{{ $email }}"><x-icon name="mail" class="size-4 text-brand-blue"/>{{ $email }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
