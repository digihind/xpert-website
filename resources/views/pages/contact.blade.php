@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Contact Us')
@section('meta_description', 'Contact '.Company::NAME.' — '.($page['phone'] ?? Company::PHONE).' · '.($page['email'] ?? Company::EMAIL_INFO).'. Quotes, pickups, claims and partnership from Jamshedpur.')

@section('content')
@php
    $phone = $page['phone'] ?? Company::PHONE;
    $email = $page['email'] ?? Company::EMAIL_INFO;
    $address = $page['address'] ?? Company::HQ_ADDRESS;
    $phoneTel = preg_replace('/\D+/', '', $phone) ?: Company::PHONE_TEL;
@endphp

<div x-data="{ topic: '{{ old('type', 'general') }}' }">

    <x-inner-hero
        :title="$page['title'] ?? 'Contact Xpert Logistics'"
        :eyebrow="$page['eyebrow'] ?? 'Get in touch'"
        :subtitle="$page['lead'] ?? 'Talk to our Jamshedpur desk or regional teams for quotes, pickups and enterprise lane design.'"
        :image="$page['image'] ?? 'about-operations.png'"
        :priority="true"
    >
        <div class="flex flex-wrap gap-3">
            <a href="#message"
               class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
                Send a message
            </a>
            <a href="tel:{{ $phoneTel }}"
               class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
                <i class="fa-solid fa-phone text-xs"></i>
                Call desk
            </a>
        </div>
    </x-inner-hero>

    {{-- Channels --}}
    <section class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
            <div class="contact-channels reveal">
                <a href="tel:{{ $phoneTel }}" class="contact-channel group">
                    <span class="contact-channel__icon"><i class="fa-solid fa-phone"></i></span>
                    <span>
                        <span class="contact-channel__label">Phone</span>
                        <span class="contact-channel__value">{{ $phone }}</span>
                    </span>
                </a>
                <a href="mailto:{{ $email }}" class="contact-channel group">
                    <span class="contact-channel__icon"><i class="fa-solid fa-envelope"></i></span>
                    <span>
                        <span class="contact-channel__label">Email</span>
                        <span class="contact-channel__value">{{ $email }}</span>
                    </span>
                </a>
                <div class="contact-channel contact-channel--static">
                    <span class="contact-channel__icon"><i class="fa-solid fa-location-dot"></i></span>
                    <span>
                        <span class="contact-channel__label">{{ Company::HQ_LABEL }}</span>
                        <span class="contact-channel__value contact-channel__value--wrap">{{ $address }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Message + HQ --}}
    <section id="message" class="scroll-mt-28 py-14 lg:py-16 bg-xpert-slate/50 relative overflow-hidden">
        <div class="pointer-events-none absolute -left-20 top-10 h-64 w-64 rounded-full bg-xpert-red/5 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-8 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-7 reveal">
                    <p class="section-label mb-3">Message</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                        Send us your enquiry
                    </h2>
                    <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-4 text-slate-600 leading-relaxed max-w-xl">
                        Bookings, claims, franchise or careers — pick a topic so the right desk can respond.
                    </p>
                    @include('partials.desk-sla', ['deskVariant' => 'banner'])

                    <form method="POST" action="{{ route('contact.store') }}" class="franchise-form mt-8 space-y-5">
                        @csrf
                        <x-form-spam-fields />
                        <input type="hidden" name="type" :value="topic">

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2.5">Topic</p>
                            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Enquiry topic">
                                @foreach ([
                                    ['general', 'General'],
                                    ['quote', 'Quote'],
                                    ['franchise', 'Franchise'],
                                    ['support', 'Support'],
                                ] as [$val, $label])
                                    <button
                                        type="button"
                                        @click="topic = '{{ $val }}'"
                                        class="rounded-lg px-3.5 py-2 text-xs font-bold transition"
                                        :class="topic === '{{ $val }}'
                                            ? 'bg-xpert-violet text-white'
                                            : 'bg-xpert-slate text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red'"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="grid sm:grid-cols-2 gap-4">
                            <input name="contact_name" value="{{ old('contact_name') }}" required placeholder="Name *"
                                   class="franchise-form__input">
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email *"
                                   class="franchise-form__input">
                            <input name="phone" value="{{ old('phone') }}" placeholder="Phone"
                                   class="franchise-form__input">
                            <input name="company_name" value="{{ old('company_name') }}" placeholder="Company"
                                   class="franchise-form__input">
                        </div>
                        <textarea name="message" rows="5" required placeholder="How can we help? *"
                                  class="franchise-form__input">{{ old('message') }}</textarea>
                        <x-math-captcha />
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-xpert-red px-8 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                            Send message
                        </button>
                    </form>
                </div>

                <aside class="lg:col-span-5 space-y-6 reveal" style="--d: 100ms">
                    <div class="contact-hq overflow-hidden rounded-2xl ring-1 ring-slate-200 bg-white shadow-[0_20px_50px_-32px_rgba(58,16,59,0.35)]">
                        <div class="relative h-44 bg-xpert-plum">
                            <img
                                src="{{ asset('images/graphics/about-operations.png') }}"
                                alt=""
                                class="absolute inset-0 h-full w-full object-cover opacity-80"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-xpert-plum via-xpert-plum/40 to-transparent"></div>
                            <div class="absolute bottom-4 left-5 right-5 text-white">
                                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-xpert-red">{{ Company::HQ_LABEL }}</p>
                                <p class="mt-1 text-sm font-bold">{{ Company::HQ_CITY }}</p>
                            </div>
                        </div>
                        <div class="p-5 sm:p-6 space-y-4 text-sm text-slate-700">
                            <p class="leading-relaxed">{{ $address }}</p>
                            <div class="pt-3 border-t border-slate-100 space-y-3">
                                <a href="tel:{{ $phoneTel }}" class="flex items-center gap-2.5 font-bold text-xpert-ink hover:text-xpert-red transition">
                                    <i class="fa-solid fa-phone text-xpert-red text-xs w-4 text-center"></i>
                                    {{ $phone }}
                                </a>
                                <a href="mailto:{{ $email }}" class="flex items-center gap-2.5 hover:text-xpert-red transition">
                                    <i class="fa-solid fa-envelope text-xpert-red text-xs w-4 text-center"></i>
                                    {{ $email }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="section-label mb-3">Quick links</p>
                        <ul class="contact-links">
                            @foreach ([
                                ['quote', 'Get a quote', 'Lane rates for your next move'],
                                ['pickup', 'Schedule pickup', 'Book surface or express collection'],
                                ['coverage', 'Our network', 'HQ and regional offices'],
                                ['franchise', 'Franchise with us', 'Grow Xpert in your city'],
                                ['career', 'Careers', 'Ops, sales, warehouse & QSS'],
                                ['tracking.page', 'Track shipment', 'AWB live status'],
                            ] as [$route, $label, $hint])
                                <li>
                                    <a href="{{ route($route) }}" class="contact-link group">
                                        <span>
                                            <span class="contact-link__title">{{ $label }}</span>
                                            <span class="contact-link__hint">{{ $hint }}</span>
                                        </span>
                                        <i class="fa-solid fa-arrow-right text-xs text-xpert-red transition group-hover:translate-x-1"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Desk promise --}}
    <section class="py-12 lg:py-14 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-3 gap-6 lg:gap-8">
                @foreach ([
                    ['fa-bolt', '15–30 min reply', Company::DESK_RESPONSE],
                    ['fa-comments', 'Clear owners', 'Quotes, claims and franchise each route to a named desk — not a shared inbox black hole.'],
                    ['fa-map', 'Pan-India reach', 'Regional offices back first-mile and last-mile when your cargo leaves East India.'],
                ] as $i => [$icon, $title, $copy])
                    <article class="reveal" style="--d: {{ $i * 70 }}ms">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-violet text-white">
                            <i class="fa-solid {{ $icon }} text-sm"></i>
                        </span>
                        <h3 class="mt-4 text-base font-extrabold text-xpert-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $copy }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>

@include('partials.page-cta', [
    'ctaTitle' => 'Need a rate before you write a long email?',
    'ctaBody' => 'Use Get a Quote with origin, destination and TAT — sales will map the right multimodal option.',
    'ctaHref' => route('quote'),
    'ctaLabel' => 'Get a quote',
])
@endsection
