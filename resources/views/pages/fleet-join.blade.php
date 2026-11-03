@php use App\Support\Company; use App\Models\FleetApplication; @endphp
@extends('layouts.app')

@section('title', 'Join our fleet network')
@section('meta_description', 'Fleet owners, drivers and vendors — request to join the '.Company::NAME.' network. Share your city, vehicles and routes.')

@section('content')
<x-inner-hero
    title="Join our fleet network"
    eyebrow="Vendors · Drivers · Fleet owners"
    subtitle="Attach your trucks, tippers or drivers to Xpert lanes — steady work with clear owners and dock-honest expectations."
    image="service-surface.png"
>
    <div class="flex flex-wrap gap-3">
        <a href="#apply"
           class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
            Request to join
        </a>
        <a href="{{ Company::phoneHref() }}"
           class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
            <i class="fa-solid fa-phone text-xs"></i>
            Call fleet desk
        </a>
    </div>
</x-inner-hero>

{{-- Overview --}}
<section class="relative overflow-hidden bg-white py-14 lg:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6">
                <p class="section-label mb-3">Fleet partners</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight tracking-tight">
                    Grow with a desk that still answers after shift change
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-5 text-slate-600 leading-relaxed">
                    Whether you run a small owned fleet, drive long-haul yourself, or supply vehicles as a vendor —
                    Xpert needs reliable capacity on surface, ODC and plant lanes across India.
                </p>
                <p class="mt-3 text-slate-600 leading-relaxed">
                    Tell us your city, vehicle types and strength. Our fleet desk reviews fit and follows up —
                    usually within 15–30 minutes on working hours.
                </p>
            </div>
            <div class="lg:col-span-6">
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach ([
                        ['fa-truck', 'Owned fleet', 'FTL / PTL capacity with clear vehicle papers and POD discipline.'],
                        ['fa-id-card', 'Drivers', 'Experienced drivers ready for plant windows and long corridors.'],
                        ['fa-warehouse', 'Vendors', 'Tippers, containers, trailers and specialised equipment on call.'],
                        ['fa-route', 'Steady lanes', 'Repeat industrial routes — not one-off chaos without owners.'],
                    ] as [$icon, $title, $copy])
                        <article class="rounded-2xl bg-xpert-slate/70 p-5 ring-1 ring-slate-200">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-violet text-white">
                                <i class="fa-solid {{ $icon }} text-sm"></i>
                            </span>
                            <h3 class="mt-3 text-base font-extrabold text-xpert-ink">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $copy }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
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
            <div class="lg:col-span-5">
                <p class="section-label mb-3">Apply</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                    Request to join the network
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-5 text-slate-600 leading-relaxed">
                    Share your base city, fleet size and the lanes you cover.
                    The fleet desk will call you back from Jamshedpur.
                </p>

                @include('partials.desk-sla', ['deskVariant' => 'banner'])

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
                </div>
            </div>

            <div class="lg:col-span-7">
                <form method="POST" action="{{ route('fleet.apply') }}" class="franchise-form space-y-4">
                    @csrf
                    <x-form-spam-fields />
                    <div class="flex items-end justify-between gap-4 mb-2">
                        <h3 class="text-lg font-extrabold text-xpert-ink">Fleet join request</h3>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Required *</span>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="grid sm:grid-cols-2 gap-4">
                        <input name="contact_name" value="{{ old('contact_name') }}" required placeholder="Full name *"
                               class="franchise-form__input">
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email *"
                               class="franchise-form__input">
                        <input name="phone" value="{{ old('phone') }}" required placeholder="Phone *"
                               class="franchise-form__input">
                        <input name="company_name" value="{{ old('company_name') }}" placeholder="Firm / fleet name"
                               class="franchise-form__input">
                        <input name="city" value="{{ old('city') }}" required placeholder="Operating city / base *"
                               class="franchise-form__input">
                        <select name="applicant_type" required class="franchise-form__input">
                            <option value="" disabled @selected(old('applicant_type') === null)>Joining as *</option>
                            @foreach (FleetApplication::applicantTypes() as $value => $label)
                                <option value="{{ $value }}" @selected(old('applicant_type', 'fleet_owner') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="vehicle_count" value="{{ old('vehicle_count') }}" min="1" max="9999" placeholder="No. of vehicles"
                               class="franchise-form__input">
                        <input name="vehicle_types" value="{{ old('vehicle_types') }}" placeholder="Vehicle types (e.g. 32 ft, tipper, trailer)"
                               class="franchise-form__input">
                    </div>
                    <textarea name="message" rows="5" required
                              placeholder="Routes you cover, experience and how you want to work with Xpert *"
                              class="franchise-form__input">{{ old('message') }}</textarea>
                    <x-math-captcha />
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-xpert-red px-8 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                        Submit join request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'Prefer to talk first?',
    'ctaBody' => 'Call the Jamshedpur fleet desk — share your city and vehicle mix and we will take it from there.',
    'ctaHref' => Company::phoneHref(),
    'ctaLabel' => 'Call fleet desk',
])
@endsection
