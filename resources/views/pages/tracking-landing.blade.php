@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Track Shipments')
@section('meta_description', $page['lead'] ?? 'Track '.Company::NAME.' shipments by AWB — live milestones, hub scans and digital POD.')
@section('meta_robots', 'noindex, follow')

@section('content')
<div x-data="trackingPage(@js($initialAwb ?? null))" x-init="boot()">

    <x-inner-hero
        :title="$page['title'] ?? 'Track Shipments'"
        :eyebrow="$page['eyebrow'] ?? 'Visibility'"
        :subtitle="$page['lead'] ?? ''"
        :image="$page['image'] ?? 'service-qss.png'"
    >
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold text-white/60">
            @foreach ([
                ['fa-bolt', 'Live control-tower scans'],
                ['fa-file-circle-check', 'Digital proof of delivery'],
                ['fa-lock', 'Secure lookup'],
            ] as [$icon, $label])
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid {{ $icon }} text-xpert-red"></i>{{ $label }}
                </span>
            @endforeach
        </div>
    </x-inner-hero>

    {{-- Search --}}
    <section id="track" class="scroll-mt-24 relative bg-xpert-slate/60 pb-14 pt-0 lg:pb-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="track-search reveal">
                <div class="track-search__glow" aria-hidden="true"></div>

                <div class="relative">
                    <p class="track-search__eyebrow">Track &amp; Trace</p>
                    <h2 class="track-search__title">Where is my shipment?</h2>
                    <p class="track-search__lead">
                        Enter the AWB number printed on your consignment note or booking confirmation.
                    </p>

                    <form @submit.prevent="track()" class="mt-6 space-y-3">
                        <div class="track-field">
                            <i class="fa-solid fa-barcode track-field__icon" aria-hidden="true"></i>
                            <input
                                type="text"
                                x-ref="awbInput"
                                x-model="awb"
                                inputmode="latin"
                                autocomplete="off"
                                spellcheck="false"
                                placeholder="e.g. 113439"
                                aria-label="AWB number"
                                class="track-field__input"
                                @keydown.enter.prevent="track()"
                            >
                            <button
                                type="button"
                                class="track-field__clear"
                                x-show="awb.length > 0"
                                x-cloak
                                @click="reset(); $refs.awbInput.focus()"
                                aria-label="Clear"
                            >
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                            <button type="submit" class="track-field__submit" :disabled="loading">
                                <i class="fa-solid" :class="loading ? 'fa-spinner fa-spin' : 'fa-magnifying-glass'"></i>
                                <span class="hidden sm:inline" x-text="loading ? 'Tracking…' : 'Track'"></span>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <button
                                type="button"
                                class="track-search__toggle"
                                @click="showRef = !showRef"
                                :aria-expanded="showRef.toString()"
                            >
                                <i class="fa-solid" :class="showRef ? 'fa-minus' : 'fa-plus'"></i>
                                Use a reference number instead
                            </button>
                            <p class="text-xs text-slate-500">
                                Need help?
                                <a href="{{ Company::phoneHref() }}" class="font-bold text-xpert-violet hover:text-xpert-red transition">{{ Company::PHONE }}</a>
                            </p>
                        </div>

                        <div x-show="showRef" x-cloak x-transition.opacity.duration.200ms>
                            <input
                                type="text"
                                x-model="ref"
                                maxlength="50"
                                placeholder="Reference number supplied at booking"
                                aria-label="Reference number"
                                class="track-field__ref"
                                @keydown.enter.prevent="track()"
                            >
                        </div>
                    </form>
                </div>
            </div>

            {{-- Loading skeleton --}}
            <div x-show="loading" x-cloak class="track-skeleton" aria-hidden="true">
                <div class="track-skeleton__bar" style="width: 45%"></div>
                <div class="track-skeleton__rail"></div>
                <div class="track-skeleton__grid">
                    <div class="track-skeleton__bar"></div>
                    <div class="track-skeleton__bar"></div>
                    <div class="track-skeleton__bar"></div>
                    <div class="track-skeleton__bar"></div>
                </div>
            </div>

            {{-- Error --}}
            <div x-show="error && !loading" x-cloak class="track-empty" x-transition.opacity>
                <span class="track-empty__icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                <p class="track-empty__title" x-text="errorTitle"></p>
                <p class="track-empty__body" x-text="error"></p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <button type="button" class="track-btn track-btn--ghost" @click="reset(); $refs.awbInput.focus()">
                        <i class="fa-solid fa-rotate-left"></i> Try another number
                    </button>
                    <a href="{{ route('contact') }}" class="track-btn track-btn--violet">
                        <i class="fa-solid fa-headset"></i> Contact support
                    </a>
                </div>
            </div>

            {{-- Result --}}
            <div x-show="result && !loading" x-cloak class="mt-8 space-y-6" x-transition.opacity.duration.300ms>

                {{-- Status header --}}
                <div class="track-card" :class="'is-' + (result?.status_tone || 'active')">
                    <div class="track-card__mesh" aria-hidden="true"></div>

                    <div class="relative flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="track-card__label">Airway bill</p>
                            <div class="mt-1 flex items-center gap-3">
                                <p class="track-card__awb" x-text="result?.awb"></p>
                                <button type="button" class="track-copy" @click="copyAwb()" :aria-label="copied ? 'Copied' : 'Copy AWB'">
                                    <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                                </button>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-white/50" x-show="result?.booking_date">
                                Booked on <span class="text-white/80" x-text="result?.booking_date"></span>
                            </p>
                        </div>

                        <div class="text-right">
                            <span class="track-pill" x-text="result?.status_label"></span>
                            <p class="mt-2 text-[11px] font-semibold text-white/45" x-show="result?.last_scan">
                                Last scan
                                <span class="text-white/75" x-text="result?.last_scan?.date_human + ' · ' + result?.last_scan?.time_human"></span>
                            </p>
                        </div>
                    </div>

                    {{-- Route --}}
                    <div class="relative mt-7 track-route">
                        <div class="track-route__end">
                            <span class="track-route__tag">From</span>
                            <p class="track-route__place" x-text="result?.origin || '—'"></p>
                        </div>
                        <div class="track-route__line" aria-hidden="true">
                            <span class="track-route__dash"></span>
                            <i class="fa-solid fa-plane track-route__vehicle"></i>
                        </div>
                        <div class="track-route__end track-route__end--to">
                            <span class="track-route__tag">To</span>
                            <p class="track-route__place" x-text="result?.destination || '—'"></p>
                        </div>
                    </div>
                </div>

                {{-- Exception banner --}}
                <div x-show="result?.is_exception" x-cloak class="track-alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        <p class="font-extrabold">This shipment needs attention</p>
                        <p class="mt-0.5 text-sm opacity-80">
                            Status reads <span class="font-bold" x-text="result?.status_label"></span>.
                            Our exception desk can investigate straight away.
                        </p>
                    </div>
                    <a href="{{ route('contact') }}" class="track-btn track-btn--white shrink-0">Escalate</a>
                </div>

                {{-- Milestones --}}
                <div class="track-panel" x-show="!result?.is_exception">
                    <p class="track-panel__title">Journey</p>
                    <div class="track-rail">
                        <template x-for="(milestone, idx) in milestones" :key="milestone.label">
                            <div class="track-rail__step" :class="railClass(idx)">
                                <div class="track-rail__connector" x-show="idx > 0" aria-hidden="true"></div>
                                <span class="track-rail__node">
                                    <i class="fa-solid" :class="milestone.icon"></i>
                                </span>
                                <p class="track-rail__label" x-text="milestone.label"></p>
                            </div>
                        </template>
                    </div>
                    <p class="track-rail__note" x-show="result?.is_delivered">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        Delivered
                        <template x-if="result?.received_by">
                            <span>· received by <span class="font-bold" x-text="result?.received_by"></span></span>
                        </template>
                        <template x-if="result?.received_on">
                            <span> on <span class="font-bold" x-text="result?.received_on"></span></span>
                        </template>
                    </p>
                </div>

                {{-- Shipment facts --}}
                <div class="track-panel">
                    <p class="track-panel__title">Shipment detail</p>
                    <div class="track-facts">
                        <template x-for="fact in facts" :key="fact.label">
                            <div class="track-fact">
                                <span class="track-fact__icon"><i class="fa-solid" :class="fact.icon"></i></span>
                                <div class="min-w-0">
                                    <p class="track-fact__label" x-text="fact.label"></p>
                                    <p class="track-fact__value" x-text="fact.value"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Scan history --}}
                <div class="track-panel" x-show="(result?.events || []).length">
                    <div class="flex items-center justify-between gap-3">
                        <p class="track-panel__title !mb-0">Scan history</p>
                        <span class="track-count" x-text="(result?.events || []).length + ' scans'"></span>
                    </div>

                    <ol class="track-scans">
                        <template x-for="(event, i) in visibleEvents" :key="i">
                            <li class="track-scan" :class="i === 0 ? 'is-latest' : ''">
                                <span class="track-scan__node">
                                    <i class="fa-solid" :class="event.icon"></i>
                                </span>
                                <div class="track-scan__body">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="track-scan__detail" x-text="event.detail"></p>
                                        <span class="track-scan__now" x-show="i === 0">Latest</span>
                                    </div>
                                    <p class="track-scan__meta">
                                        <template x-if="event.location">
                                            <span><i class="fa-solid fa-location-dot"></i> <span x-text="event.location"></span></span>
                                        </template>
                                        <template x-if="event.date_human">
                                            <span><i class="fa-regular fa-clock"></i> <span x-text="event.date_human + ', ' + event.time_human"></span></span>
                                        </template>
                                    </p>
                                    <p class="track-scan__remarks" x-show="event.remarks" x-text="event.remarks"></p>
                                </div>
                            </li>
                        </template>
                    </ol>

                    <button
                        type="button"
                        class="track-more"
                        x-show="(result?.events || []).length > eventLimit"
                        @click="expanded = !expanded"
                    >
                        <span x-text="expanded ? 'Show fewer scans' : 'Show all ' + (result?.events || []).length + ' scans'"></span>
                        <i class="fa-solid" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                </div>

                {{-- POD --}}
                <div class="track-pod" x-show="result?.has_pod && result?.pod_url" x-cloak>
                    <div class="track-pod__thumb">
                        <img :src="result?.pod_url" alt="Proof of delivery" loading="lazy">
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="track-pod__title"><i class="fa-solid fa-file-circle-check text-xpert-red"></i> Proof of delivery</p>
                        <p class="track-pod__body">
                            Signed POD is on file for this consignment — usable for plant GRN and finance reconciliation.
                        </p>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a :href="result?.pod_url" target="_blank" rel="noopener" class="track-btn track-btn--violet">
                                <i class="fa-solid fa-up-right-from-square"></i> View POD
                            </a>
                            <a :href="result?.pod_url" download class="track-btn track-btn--ghost">
                                <i class="fa-solid fa-file-arrow-down"></i> Download
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                    <button type="button" class="track-btn track-btn--ghost" @click="reset(); $refs.awbInput.focus()">
                        <i class="fa-solid fa-magnifying-glass"></i> Track another shipment
                    </button>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                        Report an issue <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            {{-- Idle helper --}}
            <div x-show="!result && !error && !loading" x-cloak class="track-hint">
                <div class="track-hint__row">
                    @foreach ([
                        ['fa-barcode', 'Find your AWB', 'Printed at the top of your consignment note or in the booking SMS.'],
                        ['fa-tower-broadcast', 'Live milestones', 'Every hub scan appears as ops updates the control tower.'],
                        ['fa-file-circle-check', 'Digital POD', 'Delivered shipments carry a downloadable signed POD.'],
                    ] as [$icon, $title, $body])
                        <article class="track-hint__card">
                            <span class="track-hint__icon"><i class="fa-solid {{ $icon }}"></i></span>
                            <h3 class="track-hint__title">{{ $title }}</h3>
                            <p class="track-hint__body">{{ $body }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>

@include('partials.page-cta', [
    'ctaTitle' => 'Can’t find your shipment?',
    'ctaBody' => 'Share the AWB with our desk and we will dig into the control tower for you.',
    'ctaHref' => route('contact'),
    'ctaLabel' => 'Contact support',
])
@endsection

@push('scripts')
<script>
function trackingPage(initialAwb) {
    return {
        awb: initialAwb || '',
        ref: '',
        showRef: false,
        loading: false,
        error: '',
        errorTitle: 'Shipment not found',
        result: null,
        copied: false,
        expanded: false,
        eventLimit: 6,

        milestones: [
            { label: 'Booked', icon: 'fa-box' },
            { label: 'Picked Up', icon: 'fa-truck-pickup' },
            { label: 'In Transit', icon: 'fa-route' },
            { label: 'Out for Delivery', icon: 'fa-truck-ramp-box' },
            { label: 'Delivered', icon: 'fa-circle-check' },
        ],

        boot() {
            const params = new URLSearchParams(window.location.search);
            const queryAwb = params.get('awb');
            const queryRef = params.get('ref');

            if (queryRef) {
                this.ref = queryRef;
                this.showRef = true;
            }
            if (queryAwb) {
                this.awb = queryAwb;
            }

            if (this.awb) {
                this.track();
            } else {
                this.$nextTick(() => this.$refs.awbInput?.focus());
            }
        },

        get visibleEvents() {
            const events = this.result?.events || [];
            return this.expanded ? events : events.slice(0, this.eventLimit);
        },

        get facts() {
            const r = this.result;
            if (!r) return [];

            return [
                { label: 'Consignor', value: r.consignor, icon: 'fa-building' },
                { label: 'Consignee', value: r.consignee, icon: 'fa-user-check' },
                { label: 'Delivery place', value: r.pin ? `${r.place || ''} — PIN ${r.pin}`.trim() : r.place, icon: 'fa-location-dot' },
                { label: 'Packages', value: r.packages, icon: 'fa-boxes-stacked' },
                { label: 'Package type', value: r.package_type, icon: 'fa-box-open' },
                { label: 'Service type', value: r.service_type, icon: 'fa-truck-fast' },
                { label: 'Invoice no.', value: r.invoice_no, icon: 'fa-file-invoice' },
                { label: 'Part no.', value: r.part_no, icon: 'fa-gears' },
                { label: 'Part quantity', value: r.part_quantity, icon: 'fa-layer-group' },
                { label: 'Reference no.', value: r.reference_no, icon: 'fa-hashtag' },
                { label: 'Expected delivery', value: r.expected_delivery, icon: 'fa-calendar-check' },
                { label: 'Received by', value: r.received_by, icon: 'fa-signature' },
            ].filter((fact) => fact.value !== null && fact.value !== undefined && String(fact.value).trim() !== '');
        },

        railClass(idx) {
            const step = this.result?.step ?? 0;
            if (step > idx + 1) return 'is-done';
            if (step === idx + 1) return 'is-current';
            return '';
        },

        reset() {
            this.awb = '';
            this.ref = '';
            this.result = null;
            this.error = '';
            this.expanded = false;
            history.replaceState(null, '', window.location.pathname + '#track');
        },

        async copyAwb() {
            try {
                await navigator.clipboard.writeText(this.result?.awb || '');
                this.copied = true;
                setTimeout(() => (this.copied = false), 1800);
            } catch (e) {
                /* clipboard unavailable — nothing to do */
            }
        },

        async track() {
            const value = (this.awb || '').trim().toUpperCase();

            if (value.length < 4) {
                this.result = null;
                this.errorTitle = 'Check the number';
                this.error = 'Enter a valid AWB number (at least 4 characters).';
                return;
            }

            this.awb = value;
            this.loading = true;
            this.error = '';
            this.result = null;
            this.expanded = false;

            const query = new URLSearchParams({ awb: value });
            if (this.ref.trim()) {
                query.set('ref', this.ref.trim());
            }

            try {
                const res = await fetch(@js(route('tracking.show')) + '?' + query.toString(), {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();

                if (!res.ok || !data.found) {
                    this.errorTitle = data.error ? 'Tracking unavailable' : 'Shipment not found';
                    this.error = data.message
                        || (data.errors && Object.values(data.errors).flat()[0])
                        || 'We could not find that shipment.';
                    return;
                }

                this.result = data;
                history.replaceState(null, '', '?' + query.toString() + '#track');
            } catch (e) {
                this.errorTitle = 'Tracking unavailable';
                this.error = 'We could not reach the tracking service. Please try again in a moment.';
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
@endpush
