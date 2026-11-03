@php
    use App\Support\Company;

    $navAboutActive = request()->routeIs('about', 'about.*', 'coverage');
    $navServicesActive = request()->routeIs('services.*');
    $navBlogActive = request()->routeIs('blog', 'blog.*');
    $navContactActive = request()->routeIs('contact', 'contact.*', 'franchise', 'franchise.*', 'career', 'career.*', 'pickup', 'pickup.*', 'fleet.*');
    $navServiceSlug = request()->routeIs('services.show') ? (string) request()->route('slug') : null;
    $navMobileAcc = $navAboutActive ? 'about' : ($navServicesActive ? 'services' : ($navContactActive ? 'contact' : null));
@endphp
<div
    x-data="{ mobileOpen: false, openMenu: null, mobileAcc: @js($navMobileAcc) }"
    @keydown.escape.window="mobileOpen = false; openMenu = null"
>
<header
    class="sticky top-0 z-50 overflow-x-clip bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm"
>
    <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
        <div class="flex h-14 sm:h-[4.5rem] lg:h-20 items-center justify-between gap-2 sm:gap-3 lg:gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex min-w-0 max-w-[42%] items-center gap-2 sm:max-w-none sm:gap-3 shrink">
                <img
                    src="{{ asset('images/logo/xpert-logo.png') }}"
                    alt="Xpert Logistics"
                    class="h-8 w-auto max-w-full object-contain object-left sm:h-10 lg:h-14"
                >
            </a>

            {{-- Desktop nav — top-level only (mega panels unchanged) --}}
            <nav class="nav-main hidden xl:flex items-center" aria-label="Primary">
                {{-- About mega --}}
                <div class="relative" @mouseenter="openMenu = 'about'" @mouseleave="openMenu = null">
                    <button
                        type="button"
                        class="nav-main-link {{ $navAboutActive ? 'is-active' : '' }}"
                        :class="openMenu === 'about' && 'is-open'"
                        @if ($navAboutActive) aria-current="true" @endif
                    >
                        <span>About Us</span>
                        <svg class="nav-main-caret" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1.25 5 4.75 9 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div
                        x-show="openMenu === 'about'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute left-0 top-full pt-3 w-[34rem]"
                        style="display:none"
                    >
                        <div class="rounded-2xl bg-white shadow-2xl shadow-xpert-violet/15 ring-1 ring-slate-200 overflow-hidden">
                            <div class="grid grid-cols-5">
                                <div class="col-span-3 p-4 grid gap-1">
                                    @foreach ([
                                        ['about', 'fa-building', 'Company', 'Who we are & how we run with quality'],
                                        ['about.technology', 'fa-microchip', 'Technology', 'Control tower, TMS & live visibility'],
                                        ['about.management', 'fa-users', 'Our Management', 'Leadership driving multimodal excellence'],
                                        ['about.clientele', 'fa-handshake', 'Clientele', 'Partners across industry verticals'],
                                        ['coverage', 'fa-map-location-dot', 'Our Network', 'Jamshedpur HQ · pan-India hubs'],
                                    ] as [$route, $icon, $title, $desc])
                                        @php $isSubActive = request()->routeIs($route); @endphp
                                        <a
                                            href="{{ route($route) }}"
                                            class="nav-mega-link {{ $isSubActive ? 'is-active' : '' }}"
                                            @if ($isSubActive) aria-current="page" @endif
                                        >
                                            <span class="nav-mega-link__icon">
                                                <i class="fa-solid {{ $icon }}"></i>
                                            </span>
                                            <span class="min-w-0">
                                                <span class="nav-mega-link__title">{{ $title }}</span>
                                                <span class="nav-mega-link__desc">{{ $desc }}</span>
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                                <div class="col-span-2 relative bg-xpert-violet text-white p-5 flex flex-col justify-between overflow-hidden">
                                    <div class="absolute inset-0 opacity-40 hero-mesh" aria-hidden="true"></div>
                                    <div class="relative">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-xpert-red">Xpert</p>
                                        <p class="mt-2 text-lg font-extrabold leading-snug">We Run With Quality</p>
                                        <p class="mt-2 text-xs text-white/70 leading-relaxed">Multimodal freight from East India to national corridors.</p>
                                    </div>
                                    <a href="{{ route('about') }}" class="relative mt-6 inline-flex items-center gap-2 text-sm font-bold text-white hover:text-xpert-red transition">
                                        About the company <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Services mega --}}
                <div class="relative" @mouseenter="openMenu = 'services'" @mouseleave="openMenu = null">
                    <button
                        type="button"
                        class="nav-main-link {{ $navServicesActive ? 'is-active' : '' }}"
                        :class="openMenu === 'services' && 'is-open'"
                        @if ($navServicesActive) aria-current="true" @endif
                    >
                        <span>Logistics Services</span>
                        <svg class="nav-main-caret" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1.25 5 4.75 9 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div
                        x-show="openMenu === 'services'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-1/2 -translate-x-1/2 top-full pt-3 w-[min(56rem,calc(100vw-2rem))]"
                        style="display:none"
                    >
                        <div class="rounded-2xl bg-white shadow-2xl shadow-xpert-violet/20 ring-1 ring-slate-200 overflow-hidden">
                            {{-- Header --}}
                            <div class="relative px-5 py-4 border-b border-slate-100 overflow-hidden">
                                <div class="absolute inset-0 opacity-[0.07] hero-mesh" aria-hidden="true"></div>
                                <div class="relative flex flex-wrap items-end justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-xpert-red">Logistics Services</p>
                                        <h3 class="mt-1 text-lg font-extrabold text-xpert-ink tracking-tight">Multimodal products for every SLA</h3>
                                    </div>
                                    <a
                                        href="{{ route('services.index') }}"
                                        class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-bold transition ring-1 {{ request()->routeIs('services.index') ? 'bg-xpert-red text-white ring-xpert-red' : 'bg-xpert-slate text-xpert-violet ring-slate-200 hover:ring-xpert-red hover:text-xpert-red' }}"
                                        @if (request()->routeIs('services.index')) aria-current="page" @endif
                                    >
                                        View all services <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="grid lg:grid-cols-12">
                                {{-- Featured: QSS --}}
                                <a
                                    href="{{ route('services.show', 'express-cargo-qss') }}"
                                    class="lg:col-span-4 relative group min-h-[17rem] overflow-hidden bg-xpert-plum {{ $navServiceSlug === 'express-cargo-qss' ? 'ring-2 ring-inset ring-xpert-red' : '' }}"
                                    @if ($navServiceSlug === 'express-cargo-qss') aria-current="page" @endif
                                >
                                    <img
                                        src="{{ asset('images/graphics/service-qss.png') }}"
                                        alt=""
                                        class="absolute inset-0 h-full w-full object-cover opacity-55 group-hover:scale-105 transition duration-500"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-xpert-plum via-xpert-plum/75 to-xpert-plum/20"></div>
                                    <div class="relative h-full flex flex-col justify-end p-5 text-white">
                                        <span class="inline-flex w-fit items-center gap-1.5 rounded-md bg-xpert-red px-2 py-1 text-[10px] font-bold uppercase tracking-wider">
                                            <i class="fa-solid fa-bolt"></i> {{ $navServiceSlug === 'express-cargo-qss' ? 'Current page' : 'Featured' }}
                                        </span>
                                        <h4 class="mt-3 text-xl font-extrabold leading-tight">QSS — 6 Hrs Service</h4>
                                        <p class="mt-1.5 text-sm text-white/75 leading-snug">Quicker Smart Service — time-definite urgent deliveries with live monitoring.</p>
                                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-white group-hover:text-xpert-red transition">
                                            Explore QSS <i class="fa-solid fa-arrow-right text-xs"></i>
                                        </span>
                                    </div>
                                </a>

                                {{-- Service grid --}}
                                <div class="lg:col-span-8 p-3 sm:p-4">
                                    <div class="grid sm:grid-cols-2 gap-1.5">
                                        @foreach ([
                                            ['air-freight', 'fa-plane', 'service-air.png', 'Air Freight', 'Confirmed space · express & regular'],
                                            ['rail-freight', 'fa-train', 'service-rail.png', 'Rail Freight', 'VP / SLR · door & station options'],
                                            ['surface-freight', 'fa-truck', 'service-surface.png', 'Surface Freight', 'Express & Regular FTL / PTL'],
                                            ['warehousing', 'fa-warehouse', 'service-warehouse.png', 'Warehousing', 'FG · In-plant · VMI · fulfillment'],
                                            ['innovative-packaging', 'fa-box-open', 'service-warehouse-odc.png', 'Innovative Packaging', 'Rent · tailor-made · collapsible'],
                                            ['odc-cargo', 'fa-truck-ramp-box', 'service-odc.png', 'Over Dimensional Cargo', 'Project logistics · hydraulic axle'],
                                            ['international', 'fa-globe', 'service-international.png', 'International', 'Air & ocean · FCL / LCL'],
                                        ] as [$slug, $icon, $img, $title, $desc])
                                            @php $isSvcActive = $navServiceSlug === $slug; @endphp
                                            <a
                                                href="{{ route('services.show', $slug) }}"
                                                class="nav-service-link {{ $isSvcActive ? 'is-active' : '' }}"
                                                @if ($isSvcActive) aria-current="page" @endif
                                            >
                                                <span class="nav-service-link__media">
                                                    <img
                                                        src="{{ asset('images/graphics/'.$img) }}"
                                                        alt=""
                                                        class="h-full w-full object-cover transition duration-500"
                                                    >
                                                    <span class="nav-service-link__icon">
                                                        <i class="fa-solid {{ $icon }} text-white text-sm"></i>
                                                    </span>
                                                </span>
                                                <span class="min-w-0 flex flex-col justify-center py-0.5">
                                                    <span class="nav-service-link__title">{{ $title }}</span>
                                                    <span class="nav-service-link__desc">{{ $desc }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- Footer actions --}}
                            <div class="bg-xpert-slate/90 px-4 sm:px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200/80">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600">
                                    <span class="font-semibold text-xpert-violet">Quick tools</span>
                                    <a href="{{ route('pickup') }}" class="hover:text-xpert-red transition inline-flex items-center gap-1.5 {{ request()->routeIs('pickup') ? 'text-xpert-red font-bold' : '' }}">
                                        <i class="fa-solid fa-calendar-check text-xpert-red"></i> Schedule Pickup
                                    </a>
                                    <a href="{{ route('tracking.page') }}" class="hover:text-xpert-red transition inline-flex items-center gap-1.5 {{ request()->routeIs('tracking.*') ? 'text-xpert-red font-bold' : '' }}">
                                        <i class="fa-solid fa-magnifying-glass-location text-xpert-red"></i> Track Shipment
                                    </a>
                                </div>
                                <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 rounded-full bg-xpert-red px-4 py-2 text-xs font-bold text-white hover:bg-xpert-red-dark transition shadow-md shadow-xpert-red/25">
                                    <i class="fa-solid fa-file-invoice"></i> Get a Quote
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('blog') }}"
                    class="nav-main-link {{ $navBlogActive ? 'is-active' : '' }}"
                    @if ($navBlogActive) aria-current="page" @endif
                ><span>Blog</span></a>

                {{-- Contact mega --}}
                <div class="relative" @mouseenter="openMenu = 'contact'" @mouseleave="openMenu = null">
                    <button
                        type="button"
                        class="nav-main-link {{ $navContactActive ? 'is-active' : '' }}"
                        :class="openMenu === 'contact' && 'is-open'"
                        @if ($navContactActive) aria-current="true" @endif
                    >
                        <span>Contact Us</span>
                        <svg class="nav-main-caret" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1.25 5 4.75 9 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div
                        x-show="openMenu === 'contact'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute right-0 top-full pt-3 w-[22rem]"
                        style="display:none"
                    >
                        <div class="rounded-2xl bg-white shadow-2xl shadow-xpert-violet/15 ring-1 ring-slate-200 overflow-hidden">
                            <div class="p-3 grid gap-1">
                                @foreach ([
                                    ['contact', 'fa-envelope', 'Contact', 'HQ desk · bookings & support'],
                                    ['franchise', 'fa-handshake', 'Franchise with us', 'Grow the Xpert network in your city'],
                                    ['fleet.page', 'fa-truck', 'Join our fleet', 'Fleet owners, drivers & vendors'],
                                    ['career', 'fa-briefcase', 'Career', 'Join a quality-first logistics team'],
                                    ['pickup', 'fa-calendar-check', 'Schedule Pickup', 'Book a door pickup online'],
                                ] as [$route, $icon, $title, $desc])
                                    @php $isSubActive = request()->routeIs($route, str_replace('.page', '.*', $route)); @endphp
                                    <a
                                        href="{{ route($route) }}"
                                        class="nav-mega-link {{ $isSubActive ? 'is-active' : '' }}"
                                        @if ($isSubActive) aria-current="page" @endif
                                    >
                                        <span class="nav-mega-link__icon">
                                            <i class="fa-solid {{ $icon }}"></i>
                                        </span>
                                        <span>
                                            <span class="nav-mega-link__title">{{ $title }}</span>
                                            <span class="nav-mega-link__desc">{{ $desc }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="bg-xpert-violet px-4 py-3.5 text-white">
                                <a href="{{ Company::phoneHref() }}" class="flex items-center gap-2 text-sm font-bold hover:text-xpert-red transition">
                                    <i class="fa-solid fa-phone text-xpert-red"></i> {{ Company::PHONE }}
                                </a>
                                <a href="{{ Company::infoMailHref() }}" class="mt-1.5 flex items-center gap-2 text-xs text-white/75 hover:text-white transition">
                                    <i class="fa-solid fa-envelope text-xpert-red"></i> {{ Company::EMAIL_INFO }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            {{-- CTAs: Quote + Tracking --}}
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <a
                    href="{{ route('quote') }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-full bg-xpert-violet px-2.5 sm:px-5 py-2 sm:py-2.5 text-xs sm:text-sm font-bold text-white shadow-md shadow-xpert-violet/20 hover:bg-xpert-plum transition"
                    aria-label="Get a Quote"
                >
                    <i class="fa-solid fa-file-invoice text-[11px] sm:text-sm"></i>
                    <span class="sm:hidden">Quote</span>
                    <span class="hidden sm:inline">Get a Quote</span>
                </a>
                <a
                    href="{{ route('tracking.page') }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-full bg-xpert-red px-2.5 sm:px-5 py-2 sm:py-2.5 text-xs sm:text-sm font-bold text-white shadow-md shadow-xpert-red/20 hover:bg-xpert-red-dark transition"
                    aria-label="Tracking"
                >
                    <i class="fa-solid fa-magnifying-glass-location text-[11px] sm:text-sm"></i>
                    <span class="sm:hidden">Track</span>
                    <span class="hidden sm:inline">Tracking</span>
                </a>
                <button
                    type="button"
                    class="xl:hidden inline-flex h-9 w-9 sm:h-11 sm:w-11 items-center justify-center rounded-full bg-xpert-slate text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red transition"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle menu"
                >
                    <i class="fa-solid text-base sm:text-lg" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>
    </div>
</header>

    {{-- Full-screen mobile navigation --}}
    <template x-teleport="body">
        <div
            id="mobile-nav-drawer"
            class="xl:hidden"
            x-show="mobileOpen"
            x-cloak
            x-effect="document.documentElement.classList.toggle('nav-drawer-open', mobileOpen)"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <nav class="mobile-nav" aria-label="Mobile">
                <div class="mobile-nav__hero">
                    <div class="mobile-nav__hero-mesh" aria-hidden="true"></div>
                    <div class="mobile-nav__hero-bar">
                        <a href="{{ route('home') }}" class="mobile-nav__brand" @click="mobileOpen=false">
                            <img
                                src="{{ asset('images/logo/xpert-logo.png') }}"
                                alt="Xpert Logistics"
                                class="mobile-nav__logo"
                            >
                        </a>
                        <button
                            type="button"
                            class="mobile-nav__close"
                            @click="mobileOpen = false"
                            aria-label="Close menu"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="mobile-nav__intro">
                        <p class="mobile-nav__eyebrow">{{ Company::NAME }}</p>
                        <p class="mobile-nav__tagline">{{ Company::TAGLINE }}</p>
                    </div>
                </div>

                <div class="mobile-nav__body">
                    <div class="mobile-nav__group">
                        <button
                            type="button"
                            class="mobile-nav__item {{ $navAboutActive ? 'is-active' : '' }}"
                            :class="mobileAcc === 'about' && 'is-open'"
                            @click="mobileAcc = mobileAcc === 'about' ? null : 'about'"
                        >
                            <span class="mobile-nav__icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                            <span class="mobile-nav__label">
                                <span class="mobile-nav__title">About Us</span>
                                <span class="mobile-nav__hint">Company, leadership & network</span>
                            </span>
                            <i class="fa-solid fa-chevron-down mobile-nav__caret"></i>
                        </button>
                        <div class="mobile-nav__panel" x-show="mobileAcc === 'about'" x-cloak style="display:none">
                            @foreach ([
                                ['about', 'fa-landmark', 'Company'],
                                ['about.technology', 'fa-microchip', 'Technology'],
                                ['about.management', 'fa-users', 'Our Management'],
                                ['about.clientele', 'fa-handshake', 'Clientele'],
                                ['coverage', 'fa-map-location-dot', 'Our Network'],
                            ] as [$route, $icon, $label])
                                @php $isSubActive = request()->routeIs($route); @endphp
                                <a
                                    href="{{ route($route) }}"
                                    class="mobile-nav__link {{ $isSubActive ? 'is-active' : '' }}"
                                    @click="mobileOpen=false"
                                    @if ($isSubActive) aria-current="page" @endif
                                >
                                    <i class="fa-solid {{ $icon }}"></i>
                                    <span>{{ $label }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mobile-nav__group">
                        <button
                            type="button"
                            class="mobile-nav__item {{ $navServicesActive ? 'is-active' : '' }}"
                            :class="mobileAcc === 'services' && 'is-open'"
                            @click="mobileAcc = mobileAcc === 'services' ? null : 'services'"
                        >
                            <span class="mobile-nav__icon mobile-nav__icon--red" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></span>
                            <span class="mobile-nav__label">
                                <span class="mobile-nav__title">Logistics Services</span>
                                <span class="mobile-nav__hint">Air, rail, surface, warehouse & QSS</span>
                            </span>
                            <i class="fa-solid fa-chevron-down mobile-nav__caret"></i>
                        </button>
                        <div class="mobile-nav__panel" x-show="mobileAcc === 'services'" x-cloak style="display:none">
                            <a
                                href="{{ route('services.index') }}"
                                class="mobile-nav__link {{ request()->routeIs('services.index') ? 'is-active' : '' }}"
                                @click="mobileOpen=false"
                                @if (request()->routeIs('services.index')) aria-current="page" @endif
                            >
                                <i class="fa-solid fa-layer-group"></i>
                                <span>All services</span>
                            </a>
                            @foreach ([
                                ['air-freight', 'fa-plane', 'Air Freight'],
                                ['rail-freight', 'fa-train', 'Rail Freight'],
                                ['surface-freight', 'fa-road', 'Surface Freight'],
                                ['warehousing', 'fa-warehouse', 'Warehousing'],
                                ['innovative-packaging', 'fa-box-open', 'Innovative Packaging'],
                                ['odc-cargo', 'fa-truck-moving', 'ODC Cargo'],
                                ['international', 'fa-globe', 'International'],
                                ['express-cargo-qss', 'fa-bolt', 'QSS — 6 Hrs'],
                            ] as [$slug, $icon, $label])
                                @php $isSvcActive = $navServiceSlug === $slug; @endphp
                                <a
                                    href="{{ route('services.show', $slug) }}"
                                    class="mobile-nav__link {{ $isSvcActive ? 'is-active' : '' }}"
                                    @click="mobileOpen=false"
                                    @if ($isSvcActive) aria-current="page" @endif
                                >
                                    <i class="fa-solid {{ $icon }}"></i>
                                    <span>{{ $label }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a
                        href="{{ route('blog') }}"
                        class="mobile-nav__item mobile-nav__item--link {{ $navBlogActive ? 'is-active' : '' }}"
                        @click="mobileOpen=false"
                        @if ($navBlogActive) aria-current="page" @endif
                    >
                        <span class="mobile-nav__icon" aria-hidden="true"><i class="fa-solid fa-newspaper"></i></span>
                        <span class="mobile-nav__label">
                            <span class="mobile-nav__title">Blog</span>
                            <span class="mobile-nav__hint">Insights from the desk</span>
                        </span>
                        <i class="fa-solid fa-arrow-right mobile-nav__arrow"></i>
                    </a>

                    <div class="mobile-nav__group">
                        <button
                            type="button"
                            class="mobile-nav__item {{ $navContactActive ? 'is-active' : '' }}"
                            :class="mobileAcc === 'contact' && 'is-open'"
                            @click="mobileAcc = mobileAcc === 'contact' ? null : 'contact'"
                        >
                            <span class="mobile-nav__icon" aria-hidden="true"><i class="fa-solid fa-headset"></i></span>
                            <span class="mobile-nav__label">
                                <span class="mobile-nav__title">Contact Us</span>
                                <span class="mobile-nav__hint">Desk, franchise & careers</span>
                            </span>
                            <i class="fa-solid fa-chevron-down mobile-nav__caret"></i>
                        </button>
                        <div class="mobile-nav__panel" x-show="mobileAcc === 'contact'" x-cloak style="display:none">
                            @foreach ([
                                ['contact', 'fa-envelope', 'Contact'],
                                ['franchise', 'fa-store', 'Franchise with us'],
                                ['fleet.page', 'fa-truck', 'Join our fleet'],
                                ['career', 'fa-briefcase', 'Career'],
                                ['pickup', 'fa-calendar-check', 'Schedule Pickup'],
                            ] as [$route, $icon, $label])
                                @php $isSubActive = request()->routeIs($route, str_replace('.page', '.*', $route)); @endphp
                                <a
                                    href="{{ route($route) }}"
                                    class="mobile-nav__link {{ $isSubActive ? 'is-active' : '' }}"
                                    @click="mobileOpen=false"
                                    @if ($isSubActive) aria-current="page" @endif
                                >
                                    <i class="fa-solid {{ $icon }}"></i>
                                    <span>{{ $label }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ Company::phoneHref() }}" class="mobile-nav__phone">
                        <span class="mobile-nav__phone-icon"><i class="fa-solid fa-phone"></i></span>
                        <span>
                            <span class="mobile-nav__phone-label">Call the desk</span>
                            <span class="mobile-nav__phone-num">{{ Company::PHONE }}</span>
                        </span>
                    </a>
                </div>

                <div class="mobile-nav__footer">
                    <a href="{{ route('quote') }}" class="mobile-nav__cta mobile-nav__cta--violet" @click="mobileOpen=false">
                        <i class="fa-solid fa-file-invoice"></i>
                        Get a Quote
                    </a>
                    <a href="{{ route('tracking.page') }}" class="mobile-nav__cta mobile-nav__cta--red" @click="mobileOpen=false">
                        <i class="fa-solid fa-magnifying-glass-location"></i>
                        Track Shipment
                    </a>
                </div>
            </nav>
        </div>
    </template>
</div>
