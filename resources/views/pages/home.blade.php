@extends('layouts.app')

@section('title', 'Xpert Logistics')
@section('document_title', 'Xpert Logistics — We Run With Quality')
@section('meta_description', 'Xpert Logistics — Jamshedpur-based multimodal B2B freight. Surface, air, rail, warehousing, ODC & QSS across India. We Run With Quality.')

@push('head')
<link rel="preload" as="image" href="{{ asset('images/logo/xpert-logo.png') }}">
@endpush

@section('content')
    {{-- HERO --}}
    <section class="hero-graphic relative bg-white">
        <div class="pointer-events-none absolute inset-y-0 right-0 hidden md:block w-[54%] lg:w-[52%] hero-wedge" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12 lg:pt-14 pb-8 md:pb-10">
            <div class="grid md:grid-cols-2 gap-8 lg:gap-10 items-center">
                <div class="relative z-10 max-w-xl">
                    <p class="section-label mb-4 hero-enter-label">{{ $home['hero']['eyebrow'] }}</p>
                    <h1 class="text-3xl sm:text-4xl lg:text-[2.85rem] xl:text-[3.15rem] font-extrabold text-xpert-ink leading-[1.12] hero-enter-title">
                        {{ $home['hero']['title'] }}
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-md hero-enter-copy">
                        {{ $home['hero']['subtitle'] }}
                    </p>
                </div>

                <div class="relative z-10 freight-stage flex items-center justify-center md:justify-end min-h-[280px] hero-enter-visual">
                    <x-hero.freight-loader />
                </div>
            </div>
        </div>

        <div class="relative z-30 mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 -mb-8 md:-mb-10 hero-enter-bar">
            <div class="hero-action-bar grid grid-cols-1 sm:grid-cols-3 rounded-2xl bg-white ring-1 ring-slate-200 overflow-hidden">
                <a href="{{ route('coverage') }}" class="cta-chip group flex items-center justify-between gap-3 px-5 sm:px-6 py-4 sm:py-5 hover:bg-xpert-muted border-b sm:border-b-0 sm:border-r border-slate-100">
                    <span class="flex items-center gap-3 font-bold text-xpert-violet text-sm sm:text-base">
                        <span class="cta-chip__icon flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-red/10 text-xpert-red group-hover:bg-xpert-red group-hover:text-white">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </span>
                        {{ $home['hero']['cta_locate'] }}
                    </span>
                    <i class="cta-chip__arrow fa-solid fa-chevron-right text-xpert-red text-xs"></i>
                </a>
                <a href="{{ route('pickup') }}" class="cta-chip group flex items-center justify-between gap-3 px-5 sm:px-6 py-4 sm:py-5 hover:bg-xpert-muted border-b sm:border-b-0 sm:border-r border-slate-100">
                    <span class="flex items-center gap-3 font-bold text-xpert-violet text-sm sm:text-base">
                        <span class="cta-chip__icon flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-red/10 text-xpert-red group-hover:bg-xpert-red group-hover:text-white">
                            <i class="fa-solid fa-calendar-check"></i>
                        </span>
                        {{ $home['hero']['cta_pickup'] }}
                    </span>
                    <i class="cta-chip__arrow fa-solid fa-chevron-right text-xpert-red text-xs"></i>
                </a>
                <a href="{{ route('quote') }}" class="cta-chip group flex items-center justify-between gap-3 px-5 sm:px-6 py-4 sm:py-5 hover:bg-xpert-muted">
                    <span class="flex items-center gap-3 font-bold text-xpert-violet text-sm sm:text-base">
                        <span class="cta-chip__icon flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-red/10 text-xpert-red group-hover:bg-xpert-red group-hover:text-white">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        {{ $home['hero']['cta_quote'] }}
                    </span>
                    <i class="cta-chip__arrow fa-solid fa-chevron-right text-xpert-red text-xs"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="tools" class="relative pt-16 md:pt-20 pb-8 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 reveal">
            <x-hero.toolbox
                :title="$heroTitle"
                :subtitle="$heroSubtitle"
                compact
            />
        </div>
    </section>

    {{-- ASSOCIATE PARTNERS — same calm pace as multimodal scroll --}}
    <section
        class="py-12 bg-white border-y border-slate-100 overflow-hidden"
        x-data="{
            scroller: null,
            row: null,
            raf: null,
            paused: false,
            looping: false,
            init() {
                this.scroller = this.$refs.partners;
                this.row = this.$refs.partnersRow;
                if (!this.scroller) return;
                this.scroller.addEventListener('scroll', () => this.normalize(), { passive: true });
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.play();
            },
            play() {
                this.stop();
                const tick = () => {
                    if (!this.paused && this.scroller) {
                        this.scroller.scrollLeft += 0.65;
                        this.normalize();
                    }
                    this.raf = requestAnimationFrame(tick);
                };
                this.raf = requestAnimationFrame(tick);
            },
            stop() {
                if (this.raf) cancelAnimationFrame(this.raf);
                this.raf = null;
            },
            loopWidth() {
                if (!this.row) return 0;
                return Math.floor(this.row.scrollWidth / 2);
            },
            normalize() {
                const el = this.scroller;
                if (!el || this.looping) return;
                const half = this.loopWidth();
                if (half < 1) return;
                if (el.scrollLeft >= half) {
                    this.looping = true;
                    el.scrollLeft -= half;
                    this.looping = false;
                }
            }
        }"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        x-init="init()"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-6 text-center reveal">
            <h2 class="text-2xl font-extrabold text-xpert-violet">{{ $home['partners']['heading'] }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $home['partners']['subheading'] }}</p>
        </div>
        <div class="relative reveal" style="--d: 120ms">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-white to-transparent z-10"></div>
            <div
                x-ref="partners"
                class="partners-scroll flex gap-8 overflow-x-auto px-4 scrollbar-none"
                style="scrollbar-width: none; -ms-overflow-style: none;"
            >
                <div x-ref="partnersRow" class="flex w-max gap-8">
                    @php
                        $logos = $clientLogos->values()->all();
                        if ($logos === []) {
                            $logos = [
                                (object) ['name' => 'Tata Motors', 'logo_path' => null],
                                (object) ['name' => 'Bajaj Auto', 'logo_path' => null],
                                (object) ['name' => 'Bosch', 'logo_path' => null],
                                (object) ['name' => 'TAFE', 'logo_path' => null],
                            ];
                        }
                        $loopLogos = array_merge($logos, $logos);
                    @endphp
                    @foreach ($loopLogos as $logo)
                        <div class="partner-chip flex h-16 w-48 shrink-0 items-center gap-3 rounded-xl bg-xpert-muted/80 px-3 ring-1 ring-slate-200/80">
                            @if (! empty($logo->logo_path))
                                <img src="{{ asset($logo->logo_path) }}" alt="{{ $logo->name }}" class="h-10 w-10 object-contain" loading="lazy">
                            @endif
                            <span class="truncate text-sm font-bold text-xpert-violet/80">{{ $logo->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ABOUT — cinematic unique band with mode backgrounds + map trail --}}
    <section
        class="about-cinematic relative isolate overflow-hidden"
        x-data="{
            mode: 0,
            timer: null,
            modes: @js($home['about']['modes']),
            start() {
                this.stop();
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.timer = setInterval(() => { this.mode = (this.mode + 1) % this.modes.length }, 4200);
            },
            stop() { clearInterval(this.timer); this.timer = null; },
            select(i) { this.mode = i; this.start(); },
            init() { this.start(); }
        }"
        @mouseenter="stop()"
        @mouseleave="start()"
    >
        <div class="about-cinematic__media" aria-hidden="true">
            <template x-for="(m, i) in modes" :key="m.key">
                <img
                    :src="m.bg"
                    alt=""
                    class="about-cinematic__bg"
                    :class="{ 'is-active': mode === i }"
                    width="1376"
                    height="768"
                    decoding="async"
                >
            </template>
            <div class="about-cinematic__wash"></div>
            <div class="about-cinematic__grain"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <div class="lg:col-span-6 xl:col-span-5 reveal reveal-left">
                    <div class="about-cinematic__panel">
                        <p class="section-label mb-3">{{ $home['about']['label'] }}</p>
                        <h2 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-xpert-ink leading-[1.15]">
                            {{ $home['about']['title'] }}
                        </h2>
                        <span class="about-cinematic__rule" aria-hidden="true"></span>
                        <h3 class="mt-4 text-xl sm:text-2xl font-bold text-xpert-violet">{{ $home['about']['subtitle'] }}</h3>
                        <p class="mt-4 text-slate-600 leading-relaxed max-w-md">
                            {{ $home['about']['lead'] }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <template x-for="(m, idx) in modes" :key="m.key">
                                <button
                                    type="button"
                                    class="about-mode"
                                    :class="{ 'is-on': mode === idx }"
                                    @click="select(idx)"
                                >
                                    <i class="fa-solid" :class="m.icon"></i>
                                    <span x-text="m.key"></span>
                                </button>
                            </template>
                        </div>

                        <p class="mt-4 min-h-[3rem] text-sm text-slate-600 leading-relaxed" x-text="modes[mode].line"></p>

                        <a href="{{ route('about') }}" class="about-cinematic__cta mt-6 inline-flex items-center gap-2">
                            {{ $home['about']['cta'] }}
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 xl:col-span-7 relative reveal reveal-right" style="--d: 120ms">
                    {{-- Map-style tracking trail (changes with tab) --}}
                    <div class="about-map hidden sm:block">
                        <div class="about-map__grid" aria-hidden="true"></div>
                        <svg class="about-map__svg" viewBox="0 0 520 220" fill="none" aria-hidden="true">
                            <path class="about-map__soft" :d="modes[mode].path"></path>
                            <path class="about-map__path" :d="modes[mode].path" :key="'p'+mode"></path>
                            <template x-for="(hub, h) in modes[mode].hubs" :key="modes[mode].key + '-' + hub.label">
                                <g>
                                    <circle class="about-map__hub" :cx="hub.x" :cy="hub.y" r="8"></circle>
                                    <circle class="about-map__hub-core" :cx="hub.x" :cy="hub.y" r="3.4"></circle>
                                    <rect
                                        class="about-map__pill"
                                        :x="hub.x - 34"
                                        :y="hub.y - 34"
                                        width="68"
                                        height="18"
                                        rx="9"
                                    ></rect>
                                    <text class="about-map__label" :x="hub.x" :y="hub.y - 21" text-anchor="middle" x-text="hub.label"></text>
                                </g>
                            </template>
                        </svg>
                        <div class="about-map__legend">
                            <span class="about-map__legend-dot"></span>
                            <span x-text="modes[mode].key + ' tracking trail'"></span>
                        </div>
                    </div>

                    <div class="about-float-grid">
                        <div class="about-float about-float--a float-y">
                            <p class="text-2xl font-extrabold text-xpert-red" x-text="modes[mode].chipA.value">&lt;50</p>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/75" x-text="modes[mode].chipA.label">SFPM Quality</p>
                        </div>
                        <div class="about-float about-float--b" style="animation-delay: -1.4s">
                            <p class="text-xs font-bold uppercase tracking-wide text-xpert-red" x-text="modes[mode].chipB.title">Network</p>
                            <p class="mt-1 text-lg font-extrabold text-white" x-text="modes[mode].chipB.value">Pan-India Hubs</p>
                        </div>
                        <div class="about-float about-float--c" style="animation-delay: -2.2s">
                            <div class="flex items-center gap-2">
                                <span class="about-live-dot"></span>
                                <p class="text-sm font-bold text-white">Live multimodal desk</p>
                            </div>
                            <p class="mt-1 text-xs text-white/70" x-text="modes[mode].chipC">Air · Rail · Surface · Warehouse</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MULTIMODAL SERVICES — infinite loop card scroll --}}
    <section
        class="py-16 lg:py-20 bg-xpert-slate overflow-hidden"
        x-data="{
            scroller: null,
            row: null,
            raf: null,
            paused: false,
            looping: false,
            init() {
                this.scroller = this.$refs.track;
                this.row = this.$refs.row;
                if (!this.scroller) return;
                this.scroller.addEventListener('scroll', () => this.normalize(), { passive: true });
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.play();
            },
            play() {
                this.stop();
                const tick = () => {
                    if (!this.paused && this.scroller) {
                        this.scroller.scrollLeft += 0.65;
                        this.normalize();
                    }
                    this.raf = requestAnimationFrame(tick);
                };
                this.raf = requestAnimationFrame(tick);
            },
            stop() {
                if (this.raf) cancelAnimationFrame(this.raf);
                this.raf = null;
            },
            loopWidth() {
                if (!this.row) return 0;
                return Math.floor(this.row.scrollWidth / 2);
            },
            normalize() {
                const el = this.scroller;
                if (!el || this.looping) return;
                const half = this.loopWidth();
                if (half < 1) return;
                if (el.scrollLeft >= half) {
                    this.looping = true;
                    el.scrollLeft -= half;
                    this.looping = false;
                }
            },
            step() {
                const card = this.row?.querySelector('.service-scroll__card');
                return card ? card.offsetWidth + 16 : 292;
            },
            next() {
                if (!this.scroller) return;
                this.scroller.scrollBy({ left: this.step(), behavior: 'smooth' });
                setTimeout(() => this.normalize(), 450);
            },
            prev() {
                if (!this.scroller) return;
                const half = this.loopWidth();
                if (this.scroller.scrollLeft <= 4 && half > 0) {
                    this.looping = true;
                    this.scroller.scrollLeft = half - this.step();
                    this.looping = false;
                }
                this.scroller.scrollBy({ left: -this.step(), behavior: 'smooth' });
                setTimeout(() => this.normalize(), 450);
            }
        }"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @focusin="paused = true"
        @focusout="paused = false"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10 reveal">
                <div class="max-w-3xl">
                    <p class="section-label mb-2">{{ $home['multimodal']['label'] }}</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-xpert-violet">{{ $home['multimodal']['title'] }}</h2>
                    <p class="mt-4 text-slate-600">
                        {{ $home['multimodal']['lead'] }}
                    </p>
                    <a href="{{ route('services.index') }}" class="mt-4 inline-flex text-sm font-bold text-xpert-red hover:underline">{{ $home['multimodal']['link'] }}</a>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" class="service-scroll-btn" @click="prev()" aria-label="Previous services">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="service-scroll-btn" @click="next()" aria-label="Next services">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-16 bg-gradient-to-r from-xpert-slate to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-16 bg-gradient-to-l from-xpert-slate to-transparent z-10"></div>

            <div
                x-ref="track"
                class="service-scroll overflow-x-auto pb-2 px-4 sm:px-6 lg:px-8 xl:px-[max(2rem,calc((100vw-80rem)/2+2rem))]"
            >
                <div x-ref="row" class="flex w-max gap-4">
                @php
                    $multi = $home['multimodal']['cards'];
                    $loopCards = array_merge($multi, $multi);
                @endphp
                @foreach ($loopCards as $i => $card)
                    <a
                        href="{{ route('services.show', $card['slug']) }}"
                        class="service-scroll__card group relative block shrink-0 overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 shadow-lg hover-lift hover-glow"
                        tabindex="{{ $i < count($multi) ? '0' : '-1' }}"
                        aria-hidden="{{ $i < count($multi) ? 'false' : 'true' }}"
                    >
                        <div class="aspect-square overflow-hidden bg-xpert-muted">
                            <img
                                src="{{ \App\Support\MediaUrl::url($card['img'] ?? null) }}"
                                alt="{{ $i < count($multi) ? $card['title'] : '' }}"
                                class="h-full w-full object-cover img-zoom"
                                loading="lazy"
                            >
                        </div>
                        <div class="p-4 flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-red text-white transition group-hover:scale-110">
                                <i class="fa-solid {{ $card['icon'] }}"></i>
                            </span>
                            <span class="min-w-0">
                                <h3 class="text-sm font-bold text-xpert-violet leading-snug group-hover:text-xpert-red transition">{{ $card['title'] }}</h3>
                                <p class="mt-0.5 text-xs text-slate-500 truncate">{{ $card['sub'] }}</p>
                            </span>
                        </div>
                    </a>
                @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CHALLENGE → SOLUTION (CSS infinite marquee) --}}
    <section class="challenge-solve py-16 lg:py-20 bg-white overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-10 text-center reveal">
            <p class="section-label mb-2">{{ $home['challenge']['label'] }}</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-xpert-violet">{{ $home['challenge']['title'] }}</h2>
            <p class="mt-3 text-slate-600 max-w-2xl mx-auto">
                {{ $home['challenge']['lead'] }}
            </p>
        </div>

        <div class="mb-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-3">
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-xpert-red">{{ $home['challenge']['pain_label'] }}</p>
            </div>
            <div class="challenge-marquee" aria-label="Logistics challenges">
                <div class="challenge-marquee__track">
                    @php
                        $pains = $home['challenge']['pains'];
                        $painLoop = array_merge($pains, $pains);
                    @endphp
                    @foreach ($painLoop as $pain)
                        <article class="challenge-card challenge-card--pain shrink-0">
                            <span class="challenge-card__icon challenge-card__icon--pain">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                            <p class="challenge-card__text">{{ $pain }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-center my-6 reveal">
            <span class="inline-flex items-center gap-2 rounded-full bg-xpert-violet px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-lg">
                <i class="fa-solid fa-arrow-down text-xpert-red"></i>
                {{ $home['challenge']['bridge'] }}
                <i class="fa-solid fa-arrow-down text-xpert-red"></i>
            </span>
        </div>

        <div>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-3">
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-xpert-violet">{{ $home['challenge']['solution_label'] }}</p>
            </div>
            <div class="challenge-marquee challenge-marquee--reverse" aria-label="Xpert solutions">
                <div class="challenge-marquee__track">
                    @php
                        $sols = $home['challenge']['solutions'];
                        $solLoop = array_merge($sols, $sols);
                    @endphp
                    @foreach ($solLoop as $sol)
                        <article class="challenge-card challenge-card--solve shrink-0">
                            <span class="challenge-card__icon challenge-card__icon--solve">
                                <i class="fa-solid fa-check"></i>
                            </span>
                            <p class="challenge-card__text">{{ $sol }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- WHY CHOOSE US — unique Xpert live SVG icons --}}
    <section class="why-sfpm py-16 lg:py-20 bg-xpert-slate/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <div class="lg:col-span-5 reveal reveal-left">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-xpert-violet">{{ $home['why']['title'] }}</h2>
                    <p class="mt-3 text-sm sm:text-base font-extrabold uppercase tracking-[0.14em] text-xpert-red">
                        {{ $home['why']['subtitle'] }}
                    </p>
                    @php $whyPoints = $home['why']['points'] ?? []; @endphp
                    @if (count($whyPoints) > 0)
                        <ul class="why-sfpm__points mt-6 max-w-md">
                            @foreach ($whyPoints as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="lg:col-span-7">
                    <div class="why-sfpm__grid">
                        @foreach ($home['why']['cards'] as $i => $card)
                            <article class="why-sfpm__card hover-lift reveal" style="--d: {{ $i * 100 }}ms">
                                <div class="why-sfpm__icon">
                                    <lord-icon
                                        src="{{ $card['icon'] }}"
                                        trigger="loop"
                                        colors="primary:#e52e3d,secondary:#3a103b"
                                        style="width:64px;height:64px"
                                        loading="lazy"
                                    ></lord-icon>
                                </div>
                                <h3 class="mt-3 text-lg font-bold text-xpert-violet">{{ $card['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $card['copy'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS --}}
    <section
        class="bg-xpert-violet py-14"
        data-counter-section
        x-data="metricsCounter()"
        @xpert:count="start()"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center text-white">
                <div class="stat-pop reveal" style="--d: 0ms">
                    <p class="text-3xl sm:text-4xl font-extrabold text-xpert-red"><span x-text="format(shipments)">0</span>+</p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-wide text-white/70">{{ $home['stats']['shipments_label'] }}</p>
                </div>
                <div class="stat-pop reveal" style="--d: 80ms">
                    <p class="text-3xl sm:text-4xl font-extrabold text-xpert-red"><span x-text="format(clients)">0</span>+</p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-wide text-white/70">{{ $home['stats']['clients_label'] }}</p>
                </div>
                <div class="stat-pop reveal" style="--d: 160ms">
                    <p class="text-3xl sm:text-4xl font-extrabold text-xpert-red"><span x-text="years">0</span>+</p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-wide text-white/70">{{ $home['stats']['years_label'] }}</p>
                </div>
                <div class="stat-pop reveal" style="--d: 240ms">
                    <p class="text-3xl sm:text-4xl font-extrabold text-xpert-red"><span x-text="awards">0</span>+</p>
                    <p class="mt-1 text-sm font-semibold uppercase tracking-wide text-white/70">{{ $home['stats']['awards_label'] }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
function metricsCounter() {
    const targets = @js($home['stats']);
    return {
        shipments: 0, clients: 0, years: 0, awards: 0, started: false,
        format(n) { return Math.floor(n).toLocaleString('en-IN'); },
        start() {
            if (this.started) return;
            this.started = true;
            this.animate('shipments', targets.shipments, 1800);
            this.animate('clients', targets.clients, 1600);
            this.animate('years', targets.years, 1200);
            this.animate('awards', targets.awards, 1200);
        },
        animate(key, target, duration) {
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 3);
                this[key] = Math.floor(target * eased);
                if (p < 1) requestAnimationFrame(tick);
                else this[key] = target;
            };
            requestAnimationFrame(tick);
        },
    };
}
</script>
@endpush
