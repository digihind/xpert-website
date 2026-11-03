@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Schedule Pickup')
@section('meta_description', $page['lead'] ?? 'Schedule a freight pickup with '.Company::NAME.' — surface, express, air and ODC.')

@section('content')
<div x-data="pickupPage()">

    <x-inner-hero
        :title="$page['title'] ?? 'Schedule Pickup'"
        :eyebrow="$page['eyebrow'] ?? 'Operations'"
        :subtitle="$page['lead'] ?? ''"
        :image="$page['image'] ?? 'service-surface.png'"
    >
        <div class="flex flex-wrap gap-3">
            <a href="#book"
               class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
                Book pickup
            </a>
            <a href="{{ Company::phoneHref() }}"
               class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
                <i class="fa-solid fa-phone text-xs"></i>
                Call ops
            </a>
        </div>
    </x-inner-hero>

    {{-- Overview --}}
    <section class="relative overflow-hidden bg-white py-14 lg:py-20">
        <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full bg-xpert-red/5 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                <div class="lg:col-span-6 reveal">
                    <p class="section-label mb-3">Door pickup</p>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.1rem] font-extrabold text-xpert-ink leading-tight tracking-tight">
                        {{ $page['intro_title'] ?? 'Ready when your dock is ready' }}
                    </h2>
                    <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-6 text-slate-600 leading-relaxed text-base sm:text-lg">
                        {{ $page['intro_lead'] ?? 'Share origin pincode, address, preferred date and cargo profile. Ops confirms the window — for ODC or project cargo, call before you book.' }}
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#book" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                            Start booking <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="{{ route('banned-items') }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                            Banned goods list
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 reveal" style="--d: 120ms">
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-[1.75rem] bg-gradient-to-br from-xpert-violet/10 via-transparent to-xpert-red/10" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-2xl aspect-[16/11] bg-xpert-muted ring-1 ring-slate-200/80 shadow-[0_24px_60px_-28px_rgba(58,16,59,0.45)]">
                            <img
                                src="{{ asset('images/graphics/service-surface.png') }}"
                                alt="Surface freight pickup"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-xpert-plum/90 via-xpert-plum/40 to-transparent px-5 py-5">
                                <div class="flex items-center gap-3 text-white">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white shadow-lg shadow-xpert-red/30">
                                        <i class="fa-solid fa-truck text-sm"></i>
                                    </span>
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/70">Modes</p>
                                        <p class="text-sm font-bold">LTL · FTL · Express · Air · ODC</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Checklist --}}
    <section class="py-12 lg:py-14 bg-xpert-slate/70 border-y border-slate-200/80">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-8 reveal">
                <div>
                    <p class="section-label mb-2">Before you book</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-xpert-ink">Have these ready</h2>
                </div>
            </div>
            <div class="pickup-tips">
                @foreach ([
                    ['fa-hashtag', 'Reference', 'AWB / booking number if already created'],
                    ['fa-weight-hanging', 'Cargo profile', 'Approx weight, pieces and access constraints'],
                    ['fa-clock', 'Dock window', 'Preferred date and time for dock readiness'],
                    ['fa-ban', 'Restrictions', 'Banned / DG cargo needs prior clearance'],
                ] as $i => [$icon, $title, $copy])
                    <article class="pickup-tip reveal" style="--d: {{ $i * 60 }}ms">
                        <span class="pickup-tip__icon" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
                        <div>
                            <h3 class="text-sm font-extrabold text-xpert-ink">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $copy }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Book form --}}
    <section id="book" class="scroll-mt-28 py-14 lg:py-16 bg-white relative">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28 reveal">
                    <div>
                        <p class="section-label mb-3">Book online</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                            Request a pickup slot
                        </h2>
                        <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                        <p class="mt-4 text-slate-600 leading-relaxed text-sm">
                            Submit the form — you’ll get a reference number. Ops will call to confirm timing and vehicle.
                        </p>
                    </div>

                    <ol class="pickup-steps">
                        @foreach ([
                            'Submit pickup details',
                            'Ops confirms slot & vehicle',
                            'Driver arrives · AWB moves',
                        ] as $i => $step)
                            <li class="pickup-steps__item">
                                <span class="pickup-steps__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pickup-steps__text">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>

                    <div class="rounded-xl bg-xpert-slate/80 p-5 ring-1 ring-slate-200 space-y-3 text-sm">
                        <a href="{{ Company::phoneHref() }}" class="flex items-center gap-2.5 font-bold text-xpert-ink hover:text-xpert-red transition">
                            <i class="fa-solid fa-phone text-xpert-red text-xs w-4 text-center"></i>
                            {{ Company::PHONE }}
                        </a>
                        <a href="{{ Company::infoMailHref() }}" class="flex items-center gap-2.5 text-slate-700 hover:text-xpert-red transition">
                            <i class="fa-solid fa-envelope text-xpert-red text-xs w-4 text-center"></i>
                            {{ Company::EMAIL_INFO }}
                        </a>
                        <a href="{{ route('quote') }}" class="flex items-center gap-2.5 text-slate-700 hover:text-xpert-red transition">
                            <i class="fa-solid fa-file-invoice text-xpert-red text-xs w-4 text-center"></i>
                            Need a rate first? Get a quote
                        </a>
                    </div>
                </aside>

                <div class="lg:col-span-8 reveal" style="--d: 100ms">
                    <form @submit.prevent="submit" class="franchise-form space-y-5">
                        <x-form-spam-fields />
                        <div class="flex flex-wrap items-end justify-between gap-3 mb-1">
                            <h3 class="text-lg font-extrabold text-xpert-ink">Pickup details</h3>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Required *</span>
                        </div>

                        <div x-show="message" x-cloak
                             class="rounded-lg px-4 py-3 text-sm font-semibold ring-1"
                             :class="success
                                ? 'bg-emerald-50 text-emerald-800 ring-emerald-200'
                                : 'bg-red-50 text-red-700 ring-red-200'"
                             x-text="message"></div>

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2.5">Contact</p>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <input type="text" x-model="form.contact_name" required placeholder="Contact name *"
                                       class="franchise-form__input">
                                <input type="text" x-model="form.company_name" placeholder="Company"
                                       class="franchise-form__input">
                                <input type="email" x-model="form.email" required placeholder="Email *"
                                       class="franchise-form__input">
                                <input type="tel" x-model="form.phone" required pattern="[6-9][0-9]{9}" maxlength="10"
                                       placeholder="Mobile (10 digit) *" class="franchise-form__input">
                            </div>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2.5">Location</p>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <input type="text" x-model="form.origin_pincode" required maxlength="6" pattern="[1-9][0-9]{5}"
                                       placeholder="Pickup pincode *" class="franchise-form__input">
                                <input type="text" x-model="form.destination_pincode" maxlength="6" pattern="[1-9][0-9]{5}"
                                       placeholder="Destination pincode" class="franchise-form__input">
                            </div>
                            <textarea x-model="form.pickup_address" rows="3" required placeholder="Pickup address *"
                                      class="franchise-form__input mt-4"></textarea>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2.5">Shipment</p>
                            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                <select x-model="form.service_type" required class="franchise-form__input">
                                    <option value="ltl">LTL / PTL</option>
                                    <option value="ftl">FTL</option>
                                    <option value="express">Express</option>
                                    <option value="air">Air</option>
                                    <option value="odc">ODC</option>
                                    <option value="warehousing">Warehousing</option>
                                </select>
                                <input type="date" x-model="form.preferred_date" :min="minDate"
                                       class="franchise-form__input">
                                <select x-model="form.preferred_time_slot" class="franchise-form__input">
                                    <option value="">Time window</option>
                                    <option value="morning">Morning (9–12)</option>
                                    <option value="afternoon">Afternoon (12–4)</option>
                                    <option value="evening">Evening (4–7)</option>
                                </select>
                                <input type="number" step="0.1" min="0.1" x-model="form.approx_weight_kg"
                                       placeholder="Approx kg" class="franchise-form__input">
                            </div>
                            <div class="grid sm:grid-cols-2 gap-4 mt-4">
                                <input type="number" min="1" x-model="form.pieces" placeholder="No. of pieces"
                                       class="franchise-form__input">
                                <input type="text" x-model="form.cargo_description" placeholder="Cargo description"
                                       class="franchise-form__input">
                            </div>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 mb-2.5">Security check</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <p class="math-captcha__question shrink-0">
                                    What is <strong x-text="captcha.question"></strong>?
                                </p>
                                <input type="number" inputmode="numeric" x-model="captcha.answer" required
                                       placeholder="Answer *" autocomplete="off"
                                       class="franchise-form__input sm:max-w-[10rem]">
                            </div>
                            <p class="mt-2 text-[11px] text-slate-400">Helps us block automated spam.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-xpert-red px-8 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20 disabled:opacity-60"
                                    :disabled="loading">
                                <i class="fa-solid" :class="loading ? 'fa-spinner fa-spin' : 'fa-calendar-check'"></i>
                                <span x-text="loading ? 'Submitting…' : 'Schedule pickup'"></span>
                            </button>
                            <p class="text-xs text-slate-500">By submitting, you agree we may call to confirm the slot.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@include('partials.page-cta', [
    'ctaTitle' => 'Need tracking after pickup?',
    'ctaBody' => 'Once your AWB is live, use Track & Trace for milestones and digital POD.',
    'ctaHref' => route('tracking.page'),
    'ctaLabel' => 'Track shipment',
])
@endsection

@push('scripts')
<script>
function pickupPage() {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const today = new Date().toISOString().slice(0, 10);
    const initialCaptcha = @js(\App\Support\MathCaptcha::challenge());

    return {
        loading: false,
        message: '',
        success: false,
        minDate: today,
        captcha: { question: initialCaptcha.question, answer: '', token: initialCaptcha.token },
        form: {
            contact_name: '',
            company_name: '',
            email: '',
            phone: '',
            origin_pincode: '',
            destination_pincode: '',
            pickup_address: '',
            service_type: 'ltl',
            preferred_date: '',
            preferred_time_slot: '',
            approx_weight_kg: '',
            pieces: '',
            cargo_description: '',
        },

        applyCaptcha(data) {
            if (data?.captcha?.question) {
                this.captcha.question = data.captcha.question;
                this.captcha.token = data.captcha.token || '';
                this.captcha.answer = '';
            }
        },

        async submit() {
            this.loading = true;
            this.message = '';
            try {
                const payload = {
                    ...this.form,
                    captcha_answer: this.captcha.answer,
                    captcha_token: this.captcha.token,
                    website: '',
                    form_started: document.querySelector('input[name="form_started"]')?.value || '',
                };
                if (!payload.destination_pincode) delete payload.destination_pincode;
                if (!payload.preferred_date) delete payload.preferred_date;
                if (!payload.preferred_time_slot) delete payload.preferred_time_slot;
                if (!payload.approx_weight_kg) delete payload.approx_weight_kg;
                if (!payload.pieces) delete payload.pieces;
                if (!payload.cargo_description) delete payload.cargo_description;
                if (!payload.company_name) delete payload.company_name;

                const res = await fetch(@js(route('pickup.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                this.applyCaptcha(data);
                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Submission failed.');
                    this.success = false;
                    this.message = firstError;
                    return;
                }
                this.success = true;
                this.message = data.message + (data.reference_no ? ' Ref: ' + data.reference_no : '');
                this.form.pickup_address = '';
                this.form.approx_weight_kg = '';
                this.form.pieces = '';
                this.form.cargo_description = '';
                this.captcha.answer = '';
            } catch (e) {
                this.success = false;
                this.message = 'Unable to submit pickup request. Please try again.';
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
@endpush
