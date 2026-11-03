@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Get a Quote')
@section('meta_description', $page['lead'] ?? 'Request a logistics quote from '.Company::NAME.' — share pickup & delivery pincodes, weight and preferred service.')

@section('content')
<x-inner-hero
    :title="$page['title'] ?? 'Get a Quote'"
    :eyebrow="$page['eyebrow'] ?? 'Sales desk'"
    :subtitle="$page['lead'] ?? ''"
    :image="$page['image'] ?? 'service-surface.png'"
/>

<section class="py-14 lg:py-16 bg-white" x-data="quoteForm()">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-8 rounded-2xl bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200 flex items-start gap-3">
                <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-8 rounded-2xl bg-red-50 px-5 py-4 text-sm text-red-800 ring-1 ring-red-200">
                <p class="font-bold">Please fix the following:</p>
                <ul class="mt-2 list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            {{-- Side --}}
            <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
                <div class="rounded-2xl overflow-hidden ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/10">
                    <div class="relative h-40">
                        <img src="{{ asset('images/graphics/service-multimodal.png') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-xpert-plum via-xpert-plum/55 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-xpert-red">Quick smart quote</p>
                            <p class="mt-1 text-lg font-extrabold">2 steps · done</p>
                        </div>
                    </div>
                    <div class="p-5 bg-white space-y-4 text-sm text-slate-600 leading-relaxed">
                        <p>Enter pickup & delivery pincodes — city and state fill in automatically. Add weight and notes if you have them.</p>
                        @include('partials.desk-sla', ['deskVariant' => 'banner'])
                        <div class="flex gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-xpert-slate px-3 py-1.5 text-xs font-bold text-xpert-violet ring-1 ring-slate-200"
                                  :class="step === 1 && 'bg-xpert-red text-white ring-xpert-red'">1 · Form</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-xpert-slate px-3 py-1.5 text-xs font-bold text-xpert-violet ring-1 ring-slate-200"
                                  :class="step === 2 && 'bg-xpert-red text-white ring-xpert-red'">2 · Review</span>
                        </div>
                        <div class="pt-2 border-t border-slate-100">
                            <a href="{{ Company::phoneHref() }}" class="flex items-center gap-2 font-bold text-xpert-ink hover:text-xpert-red transition">
                                <i class="fa-solid fa-phone text-xpert-red"></i> {{ Company::PHONE }}
                            </a>
                            <a href="{{ Company::infoMailHref() }}" class="mt-2 flex items-center gap-2 hover:text-xpert-red transition">
                                <i class="fa-solid fa-envelope text-xpert-red"></i> {{ Company::EMAIL_INFO }}
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Form card --}}
            <div class="lg:col-span-8">
                <form method="POST" action="{{ route('contact.store') }}" class="rounded-2xl bg-white ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/5 overflow-hidden">
                    @csrf
                    <x-form-spam-fields />
                    <input type="hidden" name="type" value="quote">
                    <input type="hidden" name="origin_city" :value="origin_city">
                    <input type="hidden" name="destination_city" :value="destination_city">
                    <input type="hidden" name="origin_state" :value="origin_state">
                    <input type="hidden" name="destination_state" :value="destination_state">

                    <div class="bg-xpert-slate/70 px-5 sm:px-8 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-xpert-red" x-text="step === 1 ? 'Step 1 of 2' : 'Step 2 of 2'"></p>
                            <p class="font-extrabold text-xpert-ink" x-text="step === 1 ? 'Quote details' : 'Review & submit'"></p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="h-2 w-8 rounded-full transition" :class="step >= 1 ? 'bg-xpert-red' : 'bg-slate-200'"></span>
                            <span class="h-2 w-8 rounded-full transition" :class="step >= 2 ? 'bg-xpert-red' : 'bg-slate-200'"></span>
                        </div>
                    </div>

                    {{-- STEP 1: Form --}}
                    <div class="p-5 sm:p-8 space-y-6" x-show="step === 1" x-cloak>
                        <div>
                            <h3 class="text-sm font-extrabold text-xpert-ink">Contact</h3>
                            <div class="mt-3 grid sm:grid-cols-2 gap-4">
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Full name *</span>
                                    <input name="contact_name" value="{{ old('contact_name') }}" required x-model="contact_name"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition"
                                           placeholder="Your name">
                                </label>
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Company</span>
                                    <input name="company_name" value="{{ old('company_name') }}" x-model="company_name"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition"
                                           placeholder="Company name">
                                </label>
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Email *</span>
                                    <input type="email" name="email" value="{{ old('email') }}" required x-model="email"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition"
                                           placeholder="you@company.com">
                                </label>
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Phone *</span>
                                    <input name="phone" value="{{ old('phone') }}" required x-model="phone"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition"
                                           placeholder="+91 …">
                                </label>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-extrabold text-xpert-ink">Pickup & delivery</h3>
                            <p class="mt-1 text-xs text-slate-500">Type a 6-digit pincode — city & state appear below.</p>
                            <div class="mt-3 grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block">
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Pickup pincode *</span>
                                        <input name="origin_pincode" value="{{ old('origin_pincode') }}" required
                                               x-model="origin_pincode" maxlength="6" inputmode="numeric" autocomplete="postal-code"
                                               @input="onPinInput('origin')"
                                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm font-semibold tracking-wider focus:border-xpert-red focus:bg-white outline-none transition"
                                               placeholder="e.g. 831001">
                                    </label>
                                    <p class="mt-1.5 min-h-[1.25rem] text-xs leading-snug" aria-live="polite">
                                        <span x-show="origin_loading" class="text-slate-400 italic">Looking up…</span>
                                        <span x-show="!origin_loading && origin_city" class="font-semibold text-xpert-violet">
                                            <i class="fa-solid fa-location-dot text-xpert-red mr-1"></i>
                                            <span x-text="originLabel()"></span>
                                        </span>
                                        <span x-show="!origin_loading && origin_error" class="text-red-600" x-text="origin_error"></span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block">
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Delivery pincode *</span>
                                        <input name="destination_pincode" value="{{ old('destination_pincode') }}" required
                                               x-model="destination_pincode" maxlength="6" inputmode="numeric" autocomplete="postal-code"
                                               @input="onPinInput('destination')"
                                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm font-semibold tracking-wider focus:border-xpert-red focus:bg-white outline-none transition"
                                               placeholder="e.g. 400001">
                                    </label>
                                    <p class="mt-1.5 min-h-[1.25rem] text-xs leading-snug" aria-live="polite">
                                        <span x-show="destination_loading" class="text-slate-400 italic">Looking up…</span>
                                        <span x-show="!destination_loading && destination_city" class="font-semibold text-xpert-violet">
                                            <i class="fa-solid fa-location-dot text-xpert-red mr-1"></i>
                                            <span x-text="destinationLabel()"></span>
                                        </span>
                                        <span x-show="!destination_loading && destination_error" class="text-red-600" x-text="destination_error"></span>
                                    </p>
                                </div>
                                <div class="sm:col-span-2 relative" @keydown.escape.window="serviceOpen = false">
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">Preferred service *</p>
                                    <input type="hidden" name="service_interest" :value="service_interest">

                                    {{-- Select trigger --}}
                                    <button type="button"
                                            @click="serviceOpen = !serviceOpen"
                                            :aria-expanded="serviceOpen.toString()"
                                            aria-haspopup="listbox"
                                            class="mt-1.5 flex w-full items-center gap-3 rounded-xl border bg-xpert-slate/30 px-4 py-3.5 text-left text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-xpert-red/40"
                                            :class="serviceOpen || service_interest ? 'border-xpert-red bg-white' : (serviceError ? 'border-red-400' : 'border-slate-200')">
                                        <template x-if="selectedService()">
                                            <span class="flex min-w-0 flex-1 items-center gap-3">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-xpert-red text-white">
                                                    <i class="fa-solid text-xs" :class="selectedService().icon"></i>
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block font-bold text-xpert-ink truncate" x-text="selectedService().label"></span>
                                                    <span class="block text-[11px] text-slate-500 truncate" x-text="selectedService().hint"></span>
                                                </span>
                                            </span>
                                        </template>
                                        <template x-if="!selectedService()">
                                            <span class="flex-1 text-slate-400">Select a service</span>
                                        </template>
                                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition"
                                           :class="serviceOpen && 'rotate-180 text-xpert-red'"></i>
                                    </button>

                                    {{-- Dropdown panel with cards --}}
                                    <div x-show="serviceOpen"
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0"
                                         @click.outside="serviceOpen = false"
                                         class="absolute left-0 right-0 z-30 mt-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl shadow-xpert-violet/10"
                                         role="listbox"
                                         aria-label="Preferred service">
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-72 overflow-y-auto pr-0.5">
                                            <template x-for="svc in services" :key="svc.value">
                                                <button type="button"
                                                        role="option"
                                                        :aria-selected="(service_interest === svc.value).toString()"
                                                        @click="pickService(svc.value)"
                                                        class="group relative text-left rounded-xl border px-3 py-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-xpert-red/40"
                                                        :class="service_interest === svc.value
                                                            ? 'border-xpert-red bg-xpert-red/5'
                                                            : 'border-slate-200 bg-xpert-slate/15 hover:border-xpert-red/40 hover:bg-white'">
                                                    <span class="flex items-start gap-2.5">
                                                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition"
                                                              :class="service_interest === svc.value ? 'bg-xpert-red text-white' : 'bg-white text-xpert-violet ring-1 ring-slate-200 group-hover:text-xpert-red'">
                                                            <i class="fa-solid text-xs" :class="svc.icon"></i>
                                                        </span>
                                                        <span class="min-w-0 pr-3">
                                                            <span class="block text-xs font-bold text-xpert-ink leading-snug" x-text="svc.label"></span>
                                                            <span class="mt-0.5 block text-[10px] leading-snug text-slate-500" x-text="svc.hint"></span>
                                                        </span>
                                                    </span>
                                                    <span class="absolute top-2 right-2 h-3.5 w-3.5 rounded-full border flex items-center justify-center"
                                                          :class="service_interest === svc.value ? 'border-xpert-red bg-xpert-red text-white' : 'border-slate-300 bg-white'">
                                                        <i class="fa-solid fa-check text-[7px]" x-show="service_interest === svc.value"></i>
                                                    </span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <p class="mt-2 text-xs text-red-600" x-show="serviceError" x-cloak>Please select a preferred service.</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-extrabold text-xpert-ink">Cargo</h3>
                            <div class="mt-3 grid sm:grid-cols-2 gap-4">
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Approx. weight (kg)</span>
                                    <input type="number" step="0.01" min="0" name="approx_weight_kg" value="{{ old('approx_weight_kg') }}" x-model="approx_weight_kg"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition"
                                           placeholder="e.g. 250">
                                </label>
                                <label class="block">
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Preferred pickup date</span>
                                    <input type="date" name="pickup_date" value="{{ old('pickup_date') }}" x-model="pickup_date"
                                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition">
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block">
                                <span class="text-sm font-extrabold text-xpert-ink">Anything else we should know?</span>
                                <p class="mt-1 text-xs text-slate-500">Commodity, packages, dimensions, dock constraints — type freely.</p>
                                <textarea name="message" rows="5" x-model="notes"
                                          class="mt-3 w-full rounded-xl border border-slate-200 bg-xpert-slate/30 px-4 py-3.5 text-sm focus:border-xpert-red focus:bg-white outline-none transition resize-y min-h-[8rem]"
                                          placeholder="Type anything here…">{{ old('message') }}</textarea>
                            </label>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="button" @click="goReview()"
                                    class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-6 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                                Review quote <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    {{-- STEP 2: Review --}}
                    <div class="p-5 sm:p-8 space-y-6" x-show="step === 2" x-cloak>
                        <div class="rounded-2xl bg-xpert-slate/50 ring-1 ring-slate-200 overflow-hidden divide-y divide-slate-200">
                            <div class="p-5 grid sm:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Contact</p>
                                    <p class="mt-1.5 font-bold text-xpert-ink" x-text="contact_name || '—'"></p>
                                    <p class="text-slate-600" x-text="email || '—'"></p>
                                    <p class="text-slate-600" x-text="phone || '—'"></p>
                                    <p class="text-slate-500" x-show="company_name" x-text="company_name"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Lane</p>
                                    <p class="mt-1.5 font-bold text-xpert-ink">
                                        <span x-text="originLabel() || origin_pincode || '—'"></span>
                                        <i class="fa-solid fa-arrow-right mx-1.5 text-xpert-red text-[10px]"></i>
                                        <span x-text="destinationLabel() || destination_pincode || '—'"></span>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        PIN <span x-text="origin_pincode"></span>
                                        →
                                        PIN <span x-text="destination_pincode"></span>
                                    </p>
                                    <p class="mt-2 text-slate-600 font-semibold" x-text="service_interest || '—'"></p>
                                </div>
                            </div>
                            <div class="p-5 grid sm:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Weight</p>
                                    <p class="mt-1 font-semibold text-xpert-ink" x-text="approx_weight_kg ? approx_weight_kg + ' kg' : '—'"></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pickup</p>
                                    <p class="mt-1 font-semibold text-xpert-ink" x-text="pickup_date || '—'"></p>
                                </div>
                            </div>
                            <div class="p-5 text-sm">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Notes</p>
                                <p class="mt-2 text-slate-700 whitespace-pre-wrap leading-relaxed" x-text="notes || '—'"></p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-math-captcha />
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 mt-6">
                            <button type="button" @click="step = 1"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-xpert-slate px-5 py-3 text-sm font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">
                                <i class="fa-solid fa-arrow-left text-xs"></i> Edit form
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-xpert-red px-6 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
                                <i class="fa-solid fa-paper-plane"></i> Submit quote request
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'Prefer to talk it through?',
    'ctaBody' => 'Call our sales desk anytime.',
    'ctaHref' => route('contact'),
    'ctaLabel' => 'Contact sales',
])
@endsection

@push('scripts')
<script>
function quoteForm() {
    const resolveUrl = @js(route('tools.pincode.resolve'));
    const timers = { origin: null, destination: null };

    return {
        step: 1,
        contact_name: @js(old('contact_name', '')),
        company_name: @js(old('company_name', '')),
        email: @js(old('email', '')),
        phone: @js(old('phone', '')),
        origin_pincode: @js(old('origin_pincode', '')),
        destination_pincode: @js(old('destination_pincode', '')),
        origin_city: @js(old('origin_city', '')),
        destination_city: @js(old('destination_city', '')),
        origin_state: @js(old('origin_state', '')),
        destination_state: @js(old('destination_state', '')),
        origin_loading: false,
        destination_loading: false,
        origin_error: '',
        destination_error: '',
        service_interest: @js(old('service_interest', '')),
        serviceError: false,
        serviceOpen: false,
        approx_weight_kg: @js(old('approx_weight_kg', '')),
        pickup_date: @js(old('pickup_date', '')),
        notes: @js(old('message', '')),
        services: [
            { value: 'Surface FTL', label: 'Surface FTL', hint: 'Full truck load', icon: 'fa-truck' },
            { value: 'Surface PTL / LTL', label: 'Surface PTL / LTL', hint: 'Part / less than truck', icon: 'fa-boxes-stacked' },
            { value: 'QSS — 6 Hrs', label: 'QSS — 6 Hrs', hint: 'Same-day express', icon: 'fa-bolt' },
            { value: 'Air Freight', label: 'Air Freight', hint: 'Priority air cargo', icon: 'fa-plane' },
            { value: 'Rail Freight', label: 'Rail Freight', hint: 'Wagon & rail lanes', icon: 'fa-train' },
            { value: 'Warehousing', label: 'Warehousing', hint: 'Store & distribute', icon: 'fa-warehouse' },
            { value: 'ODC / Project Cargo', label: 'ODC / Project', hint: 'Over-dimensional', icon: 'fa-industry' },
            { value: 'International', label: 'International', hint: 'Cross-border moves', icon: 'fa-globe' },
            { value: 'Multimodal / Hybrid', label: 'Multimodal', hint: 'Mixed mode lanes', icon: 'fa-diagram-project' },
        ],

        init() {
            if (this.origin_pincode && this.origin_pincode.length === 6 && !this.origin_city) {
                this.lookupPin('origin');
            }
            if (this.destination_pincode && this.destination_pincode.length === 6 && !this.destination_city) {
                this.lookupPin('destination');
            }
        },

        selectedService() {
            return this.services.find(s => s.value === this.service_interest) || null;
        },

        pickService(value) {
            this.service_interest = value;
            this.serviceError = false;
            this.serviceOpen = false;
        },

        originLabel() {
            if (!this.origin_city) return '';
            return this.origin_state ? `${this.origin_city}, ${this.origin_state}` : this.origin_city;
        },

        destinationLabel() {
            if (!this.destination_city) return '';
            return this.destination_state ? `${this.destination_city}, ${this.destination_state}` : this.destination_city;
        },

        onPinInput(side) {
            const key = side === 'origin' ? 'origin_pincode' : 'destination_pincode';
            this[key] = String(this[key] || '').replace(/\D/g, '').slice(0, 6);

            this[side + '_city'] = '';
            this[side + '_state'] = '';
            this[side + '_error'] = '';

            clearTimeout(timers[side]);
            if (this[key].length === 6) {
                timers[side] = setTimeout(() => this.lookupPin(side), 280);
            }
        },

        async lookupPin(side) {
            const pin = side === 'origin' ? this.origin_pincode : this.destination_pincode;
            if (!/^[1-9][0-9]{5}$/.test(pin)) {
                this[side + '_error'] = 'Enter a valid 6-digit pincode.';
                return;
            }

            this[side + '_loading'] = true;
            this[side + '_error'] = '';

            try {
                const res = await fetch(`${resolveUrl}?pin=${encodeURIComponent(pin)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const data = await res.json();

                if (!res.ok || !data.found) {
                    this[side + '_city'] = '';
                    this[side + '_state'] = '';
                    this[side + '_error'] = data.message || 'Pincode not found.';
                    return;
                }

                this[side + '_city'] = data.city || '';
                this[side + '_state'] = data.state || '';
            } catch (e) {
                this[side + '_error'] = 'Could not look up pincode. Try again.';
            } finally {
                this[side + '_loading'] = false;
            }
        },

        goReview() {
            this.serviceError = !this.service_interest;
            if (!this.contact_name || !this.email || !this.phone) {
                alert('Please fill name, email and phone.');
                return;
            }
            if (!this.origin_pincode || !this.destination_pincode) {
                alert('Please fill pickup and delivery pincodes.');
                return;
            }
            if (!this.service_interest) {
                return;
            }
            if (!this.origin_city || !this.destination_city) {
                alert('Wait for city/state to load from pincode, or check the pin.');
                return;
            }
            if (this.origin_pincode === this.destination_pincode) {
                alert('Pickup and delivery pincodes must be different.');
                return;
            }
            this.step = 2;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
    };
}
</script>
@endpush
