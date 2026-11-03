@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Franchise with us')
@section('meta_description', $page['lead'] ?? 'Partner with Xpert Logistics — franchise and associate opportunities across India.')

@section('content')
<x-inner-hero
    :title="$page['title'] ?? 'Franchise with us'"
    :eyebrow="$page['eyebrow'] ?? 'Partner'"
    :subtitle="$page['lead'] ?? ''"
    :image="$page['image'] ?? 'service-warehouse.png'"
>
    <div class="flex flex-wrap gap-3">
        <a href="#apply"
           class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
            Apply to partner
        </a>
        <a href="{{ route('portal.franchise') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
            Franchise portal
        </a>
    </div>
</x-inner-hero>

{{-- Overview --}}
<section class="relative overflow-hidden bg-white py-14 lg:py-20">
    <div class="pointer-events-none absolute -left-24 top-20 h-72 w-72 rounded-full bg-xpert-red/5 blur-3xl" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-6 reveal">
                <p class="section-label mb-3">{{ $page['intro_label'] ?? 'Partnership' }}</p>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.1rem] font-extrabold text-xpert-ink leading-tight tracking-tight">
                    {{ $page['intro_title'] ?? 'Extend the Xpert network in your market' }}
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-6 text-slate-600 leading-relaxed text-base sm:text-lg">
                    {{ $page['intro_p1'] ?? '' }}
                </p>
                <p class="mt-4 text-slate-600 leading-relaxed">
                    {{ $page['intro_p2'] ?? '' }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#apply" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                        Start application <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="{{ route('coverage') }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                        See our network
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 reveal" style="--d: 120ms">
                <div class="relative">
                    <div class="absolute -inset-3 rounded-[1.75rem] bg-gradient-to-br from-xpert-violet/10 via-transparent to-xpert-red/10" aria-hidden="true"></div>
                    <div class="relative overflow-hidden rounded-2xl aspect-[16/11] bg-xpert-muted ring-1 ring-slate-200/80 shadow-[0_24px_60px_-28px_rgba(58,16,59,0.45)]">
                        <img
                            src="{{ asset('images/graphics/service-surface.png') }}"
                            alt="Xpert logistics network operations"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-xpert-plum/90 via-xpert-plum/40 to-transparent px-5 py-5">
                            <div class="flex items-center gap-3 text-white">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white shadow-lg shadow-xpert-red/30">
                                    <i class="fa-solid fa-handshake text-sm"></i>
                                </span>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/70">Partner model</p>
                                    <p class="text-sm font-bold">Franchise · Associate · City desk</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- What you get --}}
<section class="py-14 lg:py-16 bg-xpert-slate/70 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-xpert-violet/20 to-transparent" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl reveal">
            <x-section-heading
                :eyebrow="$page['benefits_label'] ?? 'What partners get'"
                :title="$page['benefits_title'] ?? 'Tools and lanes — not just a logo on the door'"
                :lead="$page['benefits_lead'] ?? ''"
            />
        </div>

        <div class="mt-10 franchise-benefits">
            @foreach ($page['benefits'] ?? [] as $i => $benefit)
                <article class="franchise-benefit reveal" style="--d: {{ $i * 70 }}ms">
                    <span class="franchise-benefit__icon" aria-hidden="true">
                        <i class="fa-solid {{ $benefit['icon'] }}"></i>
                    </span>
                    <div>
                        <h3 class="text-lg font-extrabold text-xpert-ink">{{ $benefit['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $benefit['copy'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Path --}}
<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14">
            <div class="lg:col-span-4 reveal">
                <x-section-heading
                    :eyebrow="$page['steps_label'] ?? 'How it works'"
                    :title="$page['steps_title'] ?? 'From interest to live desk'"
                    :lead="$page['steps_lead'] ?? ''"
                />
            </div>
            <ol class="lg:col-span-8 franchise-path reveal" style="--d: 100ms">
                @foreach ($page['steps'] ?? [] as $i => $step)
                    <li class="franchise-path__step">
                        <span class="franchise-path__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-xpert-ink">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $step['copy'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- Apply --}}
<section id="apply" class="scroll-mt-28 py-14 lg:py-16 bg-xpert-slate/60 relative">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-xpert-red/25 to-transparent" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-8 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-5 reveal">
                <p class="section-label mb-3">{{ $page['apply_label'] ?? 'Apply' }}</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                    {{ $page['apply_title'] ?? 'Tell us where you want to grow' }}
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-5 text-slate-600 leading-relaxed">
                    Send a short note on your city, team and logistics background.
                    The partnership desk will follow up from Jamshedpur.
                </p>

                <div class="mt-8 space-y-4 text-sm">
                    <a href="{{ Company::phoneHref() }}" class="flex items-center gap-3 font-bold text-xpert-ink hover:text-xpert-red transition">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-xpert-violet text-white">
                            <i class="fa-solid fa-phone text-xs"></i>
                        </span>
                        {{ Company::PHONE }}
                    </a>
                    <a href="{{ Company::infoMailHref() }}" class="flex items-center gap-3 text-slate-700 hover:text-xpert-red transition">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-xpert-violet text-white">
                            <i class="fa-solid fa-envelope text-xs"></i>
                        </span>
                        {{ Company::EMAIL_INFO }}
                    </a>
                    <p class="flex items-start gap-3 text-slate-600 leading-relaxed">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-xpert-violet text-white">
                            <i class="fa-solid fa-location-dot text-xs"></i>
                        </span>
                        <span>{{ Company::HQ_ADDRESS }}</span>
                    </p>
                </div>

                <a href="{{ route('portal.franchise') }}"
                   class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                    Already a partner? Open franchise portal
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="lg:col-span-7 reveal" style="--d: 100ms">
                <form method="POST" action="{{ route('franchise.apply') }}" class="franchise-form space-y-4">
                    @csrf
                    <x-form-spam-fields />
                    <div class="flex items-end justify-between gap-4 mb-2">
                        <h3 class="text-lg font-extrabold text-xpert-ink">Franchise application</h3>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Required *</span>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="grid sm:grid-cols-2 gap-4">
                        <input name="contact_name" value="{{ old('contact_name') }}" required placeholder="Contact name *"
                               class="franchise-form__input">
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email *"
                               class="franchise-form__input">
                        <input name="phone" value="{{ old('phone') }}" placeholder="Phone"
                               class="franchise-form__input">
                        <input name="company_name" value="{{ old('company_name') }}" placeholder="Company / City"
                               class="franchise-form__input">
                    </div>
                    <textarea name="message" rows="5" required placeholder="City, experience and why you want to partner *"
                              class="franchise-form__input">{{ old('message') }}</textarea>
                    <x-math-captcha />
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-xpert-red px-8 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                        Submit application
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'Ready to put Xpert on your city map?',
    'ctaBody' => 'Apply above — or call the Jamshedpur desk to talk territory fit before you formalise.',
    'ctaHref' => '#apply',
    'ctaLabel' => 'Apply to partner',
])
@endsection
