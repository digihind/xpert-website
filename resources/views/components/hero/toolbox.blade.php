@props([
    'title' => 'We Run With Quality Across India',
    'subtitle' => 'Enterprise surface, air, rail, warehousing and QSS — planned from Jamshedpur for OEM and industrial docks across India.',
    'compact' => false,
])

@if ($compact)
<div id="hero-tools" class="relative">
    <div id="hero-widget" class="glass-panel rounded-2xl p-4 sm:p-6 ring-1 ring-slate-200/60">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <p class="section-label">Quick Tools</p>
                <h2 class="text-xl font-extrabold text-xpert-violet">Track · Schedule Pickup</h2>
            </div>
        </div>
        <div x-data="heroTools()" x-cloak>
@else
<section id="hero-tools" class="hero-mesh relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" aria-hidden="true"
         style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-5 text-white">
                <p class="text-xpert-red font-bold tracking-[0.2em] uppercase text-xs mb-4">Xpert Logistics</p>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight italic">
                    {{ $title }}
                </h1>
                <p class="mt-4 text-base sm:text-lg text-white/75 leading-relaxed max-w-md">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="lg:col-span-7" id="hero-widget">
                <div class="glass-panel rounded-2xl p-4 sm:p-6" x-data="heroTools()" x-cloak>
@endif
                    {{-- Tabs --}}
                    <div class="flex flex-wrap gap-1 sm:gap-2 mb-5 border-b border-slate-200/80 pb-3" role="tablist">
                        <template x-for="tab in tabs" :key="tab.id">
                            <button
                                type="button"
                                role="tab"
                                @click="setTab(tab.id)"
                                :class="activeTab === tab.id
                                    ? 'bg-xpert-red text-white shadow-md shadow-xpert-red/30'
                                    : 'bg-white/60 text-xpert-violet hover:bg-white'"
                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 sm:px-3.5 py-2 text-[11px] sm:text-xs font-bold transition"
                                :aria-selected="activeTab === tab.id"
                            >
                                <i class="fa-solid" :class="tab.icon"></i>
                                <span x-text="tab.label"></span>
                            </button>
                        </template>
                    </div>

                    {{-- Tab 1: Track --}}
                    <div x-show="activeTab === 'track'" x-transition.opacity.duration.200ms>
                        <form @submit.prevent="trackShipment" class="space-y-4">
                            <label class="block text-sm font-semibold text-xpert-violet">AWB / LR Number</label>
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input
                                    type="text"
                                    x-model="track.awb"
                                    placeholder="e.g. 113439"
                                    class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-xpert-plum placeholder:text-slate-400 focus:border-xpert-red focus:ring-2 focus:ring-xpert-red/20 outline-none"
                                    required
                                    minlength="4"
                                >
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition disabled:opacity-60"
                                    :disabled="track.loading"
                                >
                                    <i class="fa-solid" :class="track.loading ? 'fa-spinner fa-spin' : 'fa-magnifying-glass'"></i>
                                    Track Now
                                </button>
                            </div>
                            <p x-show="track.error" x-text="track.error" class="text-sm text-xpert-red" style="display:none;"></p>
                        </form>

                        <div x-show="track.result" class="mt-5" style="display:none;">
                            <div class="rounded-xl bg-xpert-muted/80 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-wide text-slate-500">AWB</p>
                                        <p class="font-bold text-xpert-violet" x-text="track.result?.awb"></p>
                                    </div>
                                    <span class="rounded-full bg-xpert-violet px-3 py-1 text-xs font-bold text-white" x-text="track.result?.status_label"></span>
                                </div>

                                {{-- Progress steps --}}
                                <div class="flex items-center justify-between mb-5 px-1">
                                    <template x-for="(step, idx) in trackSteps" :key="step">
                                        <div class="flex flex-1 items-center last:flex-none">
                                            <div
                                                class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold border-2 transition"
                                                :class="(track.result?.step ?? 0) >= (idx + 1)
                                                    ? 'bg-xpert-red border-xpert-red text-white'
                                                    : 'bg-white border-slate-300 text-slate-400'"
                                            >
                                                <span x-text="idx + 1"></span>
                                            </div>
                                            <div
                                                x-show="idx < trackSteps.length - 1"
                                                class="h-0.5 flex-1 mx-1"
                                                :class="(track.result?.step ?? 0) > (idx + 1) ? 'bg-xpert-red' : 'bg-slate-300'"
                                            ></div>
                                        </div>
                                    </template>
                                </div>
                                <div class="flex justify-between text-[10px] sm:text-xs text-slate-500 mb-4 px-0.5">
                                    <template x-for="step in trackSteps" :key="'lbl-'+step">
                                        <span class="w-8 sm:w-auto text-center" x-text="step"></span>
                                    </template>
                                </div>

                                <ul class="space-y-3 max-h-48 overflow-y-auto">
                                    <template x-for="(event, i) in (track.result?.events || [])" :key="i">
                                        <li class="flex gap-3 text-sm">
                                            <span class="mt-1.5 h-2 w-2 rounded-full bg-xpert-red shrink-0"></span>
                                            <div>
                                                <p class="font-semibold text-xpert-violet" x-text="event.detail"></p>
                                                <p class="text-xs text-slate-500">
                                                    <span x-text="event.location"></span>
                                                    <span x-show="event.date_human"> · </span>
                                                    <span x-text="event.date_human ? event.date_human + ', ' + event.time_human : ''"></span>
                                                </p>
                                                <p class="text-xs text-slate-600" x-text="event.remarks" x-show="event.remarks"></p>
                                            </div>
                                        </li>
                                    </template>
                                </ul>

                                <div class="mt-4 flex flex-wrap items-center gap-4">
                                    <a
                                        x-show="track.result?.has_pod"
                                        :href="track.result?.pod_url"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:underline"
                                        style="display:none;"
                                    >
                                        <i class="fa-solid fa-file-arrow-down"></i>
                                        Download POD
                                    </a>
                                    <a
                                        :href="'{{ route('tracking.page') }}?awb=' + encodeURIComponent(track.result?.awb || '') + '#track'"
                                        class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition"
                                    >
                                        Full tracking detail <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Pickup --}}
                    <div id="tools" x-show="activeTab === 'pickup'" x-transition.opacity.duration.200ms style="display:none;">
                        <form @submit.prevent="schedulePickup" class="space-y-3">
                            <x-form-spam-fields />
                            <div class="grid sm:grid-cols-2 gap-3">
                                <input type="text" x-model="pickup.contact_name" placeholder="Contact name *" required
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="text" x-model="pickup.company_name" placeholder="Company"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="email" x-model="pickup.email" placeholder="Email *" required
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="tel" x-model="pickup.phone" placeholder="Mobile (10 digit) *" required pattern="[6-9][0-9]{9}"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="text" x-model="pickup.origin_pincode" placeholder="Pickup pincode *" required maxlength="6" pattern="[1-9][0-9]{5}"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="text" x-model="pickup.destination_pincode" placeholder="Destination pincode" maxlength="6"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                            </div>
                            <textarea x-model="pickup.pickup_address" rows="2" placeholder="Pickup address *" required
                                      class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none"></textarea>
                            <div class="grid sm:grid-cols-3 gap-3">
                                <select x-model="pickup.service_type" required
                                        class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                    <option value="ltl">LTL</option>
                                    <option value="ftl">FTL</option>
                                    <option value="express">Express</option>
                                    <option value="air">Air</option>
                                    <option value="odc">ODC</option>
                                    <option value="warehousing">Warehousing</option>
                                </select>
                                <input type="date" x-model="pickup.preferred_date"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                                <input type="number" step="0.1" x-model="pickup.approx_weight_kg" placeholder="Approx kg"
                                       class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-xpert-red outline-none">
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 rounded-xl bg-xpert-slate/60 px-3 py-2.5 ring-1 ring-slate-200">
                                <p class="text-xs font-semibold text-xpert-violet shrink-0">
                                    What is <strong x-text="captcha.question"></strong>?
                                </p>
                                <input type="number" inputmode="numeric" x-model="captcha.answer" required
                                       placeholder="Answer *" autocomplete="off"
                                       class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-xpert-red outline-none">
                            </div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition"
                                    :disabled="pickup.loading">
                                <i class="fa-solid" :class="pickup.loading ? 'fa-spinner fa-spin' : 'fa-calendar-check'"></i>
                                Schedule Pickup
                            </button>
                            <p x-show="pickup.message" x-text="pickup.message"
                               :class="pickup.success ? 'text-emerald-700' : 'text-xpert-red'"
                               class="text-sm font-medium" style="display:none;"></p>
                        </form>
                    </div>
@if ($compact)
        </div>
    </div>
</div>
@else
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@once
@push('scripts')
<script>
function heroTools() {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const initialCaptcha = @js(\App\Support\MathCaptcha::challenge());

    return {
        activeTab: 'track',
        tabs: [
            { id: 'track', label: 'Track & Trace', icon: 'fa-location-crosshairs' },
            { id: 'pickup', label: 'Schedule Pickup', icon: 'fa-calendar-plus' },
        ],
        trackSteps: ['Booked', 'Picked', 'Transit', 'OFD', 'Delivered'],
        track: { awb: '', loading: false, error: '', result: null },
        captcha: { question: initialCaptcha.question, answer: '', token: initialCaptcha.token },
        pickup: {
            contact_name: '', company_name: '', email: '', phone: '',
            origin_pincode: '', destination_pincode: '', pickup_address: '',
            service_type: 'ltl', preferred_date: '', approx_weight_kg: '',
            loading: false, message: '', success: false,
        },

        setTab(id) {
            this.activeTab = id;
            if (id === 'pickup') history.replaceState(null, '', '#tools');
            else if (id === 'track') history.replaceState(null, '', '#hero-tools');
        },

        init() {
            const hash = window.location.hash.replace('#', '');
            if (hash === 'tools' || hash === 'calculator') this.activeTab = 'pickup';
        },

        applyCaptcha(data) {
            if (data?.captcha?.question) {
                this.captcha.question = data.captcha.question;
                this.captcha.token = data.captcha.token || '';
                this.captcha.answer = '';
            }
        },

        async trackShipment() {
            this.track.loading = true;
            this.track.error = '';
            this.track.result = null;
            try {
                const res = await fetch(`{{ route('tracking.show') }}?awb=${encodeURIComponent(this.track.awb)}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (!res.ok || !data.found) {
                    this.track.error = data.message || 'Shipment not found.';
                    return;
                }
                this.track.result = data;
            } catch (e) {
                this.track.error = 'Unable to reach tracking service. Please try again.';
            } finally {
                this.track.loading = false;
            }
        },

        async schedulePickup() {
            this.pickup.loading = true;
            this.pickup.message = '';
            try {
                const res = await fetch('{{ route('pickup.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        ...this.pickup,
                        captcha_answer: this.captcha.answer,
                        captcha_token: this.captcha.token,
                        website: '',
                        form_started: document.querySelector('#tools input[name="form_started"]')?.value || '',
                    }),
                });
                const data = await res.json();
                this.applyCaptcha(data);
                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Submission failed.');
                    this.pickup.success = false;
                    this.pickup.message = firstError;
                    return;
                }
                this.pickup.success = true;
                this.pickup.message = data.message + ' Ref: ' + data.reference_no;
                this.captcha.answer = '';
            } catch (e) {
                this.pickup.success = false;
                this.pickup.message = 'Unable to submit pickup request.';
            } finally {
                this.pickup.loading = false;
            }
        },
    };
}
</script>
<style>[x-cloak]{display:none!important;}</style>
@endpush
@endonce
