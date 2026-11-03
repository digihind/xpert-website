@extends('layouts.app')

@section('title', ($page['title'] ?? 'About Us').' — Company')
@section('meta_description', $page['lead'] ?? 'Xpert Logistics — enterprise multimodal logistics from Jamshedpur. Surface, air, rail, warehousing & ODC across India. We Run With Quality.')

@section('content')
<div x-data="aboutPage(@js($keyFacts))">

    <x-page-hero
        :title="$page['title'] ?? 'About Xpert Logistics'"
        :eyebrow="$page['eyebrow'] ?? 'Company'"
        :subtitle="$page['lead'] ?? 'We Run With Quality — multimodal freight for enterprise shippers across India.'"
    />

    {{-- Intro --}}
    <section class="py-14 lg:py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                <div class="max-w-xl">
                    <p class="section-label mb-3">{{ $page['intro_label'] ?? 'The company' }}</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                        {{ $page['intro_title'] ?? 'Built for shippers who need certainty' }}
                    </h2>
                    <p class="mt-4 text-slate-600 leading-relaxed">
                        {{ $page['intro_p1'] ?? '' }}
                    </p>
                    <p class="mt-3 text-slate-600 leading-relaxed">
                        {{ $page['intro_p2'] ?? '' }}
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ([
                            ['about.technology', 'Technology'],
                            ['about.management', 'Leadership'],
                            ['about.clientele', 'Clientele'],
                            ['coverage', 'Network'],
                        ] as [$route, $label])
                            <a href="{{ route($route) }}"
                               class="rounded-lg bg-xpert-slate px-3.5 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red transition">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('quote') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                            Get a quote
                        </a>
                        <a href="{{ route('coverage') }}"
                           class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                            Our network <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="overflow-hidden rounded-2xl ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/10 bg-xpert-muted">
                        <img
                            src="{{ \App\Support\MediaUrl::url($page['image'] ?? 'about-operations.png') }}"
                            alt="Xpert logistics operations"
                            class="w-full h-64 sm:h-80 object-cover object-[center_30%]"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission · Vision · Values · Clarity --}}
    <section id="purpose" class="about-purpose py-14 lg:py-16 relative overflow-hidden">
        <div class="about-purpose__wash" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="section-label mb-3">{{ $page['purpose_label'] ?? 'Purpose' }}</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight tracking-tight">
                    {{ $page['purpose_title'] ?? 'What drives every lane we run' }}
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                @if (! empty($page['purpose_lead']))
                    <p class="mt-5 text-slate-600 leading-relaxed">{{ $page['purpose_lead'] }}</p>
                @endif
            </div>

            <div class="about-purpose__grid mt-10 lg:mt-12">
                @foreach ($page['pillars'] ?? [] as $i => $pillar)
                    <article class="about-purpose__tile about-purpose__tile--{{ $pillar['tone'] ?? 'light' }}">
                        <div class="about-purpose__top">
                            <span class="about-purpose__index" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="about-purpose__icon" aria-hidden="true">
                                <i class="fa-solid {{ $pillar['icon'] ?? 'fa-circle' }}"></i>
                            </span>
                        </div>
                        <h3 class="about-purpose__title">{{ $pillar['title'] }}</h3>
                        <p class="about-purpose__body">{{ $pillar['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Capabilities — left / right --}}
    @php $modes = $page['modes']; @endphp
    <section class="py-14 lg:py-16 bg-xpert-slate/70" x-data="{ m: 0, lines: @js(collect($modes)->pluck('line')->all()) }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                <div class="max-w-xl">
                    <p class="section-label mb-3">{{ $page['cap_label'] }}</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">
                        {{ $page['cap_title'] }}
                    </h2>
                    <p class="mt-4 text-slate-600 leading-relaxed">
                        {{ $page['cap_lead'] }}
                    </p>

                    <div class="mt-6 grid grid-cols-2 gap-2" role="tablist">
                        @foreach ($modes as $i => $mode)
                            <button
                                type="button"
                                role="tab"
                                @click="m = {{ $i }}"
                                :aria-selected="m === {{ $i }}"
                                class="flex items-center gap-2.5 rounded-xl px-3.5 py-3 text-left text-sm font-bold transition ring-1"
                                :class="m === {{ $i }}
                                    ? 'bg-xpert-red text-white ring-xpert-red shadow-md shadow-xpert-red/25'
                                    : 'bg-white text-xpert-violet ring-slate-200 hover:ring-xpert-red/40'"
                            >
                                <i class="fa-solid {{ $mode['icon'] }}"></i>
                                {{ $mode['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <p class="mt-5 text-sm text-slate-600 leading-relaxed min-h-[2.75rem]" x-text="lines[m]"></p>
                </div>

                <div>
                    <div class="relative overflow-hidden rounded-2xl bg-xpert-ink ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/10 aspect-[4/3] sm:aspect-[16/10] max-h-80">
                        @foreach ($modes as $i => $mode)
                            <img
                                src="{{ \App\Support\MediaUrl::url($mode['image'] ?? null) }}"
                                alt="{{ $mode['label'] }}"
                                class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300"
                                :class="m === {{ $i }} ? 'opacity-100' : 'opacity-0'"
                            >
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section id="network" class="py-14 lg:py-16 bg-xpert-violet text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-25 hero-mesh" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div>
                <p class="section-label text-xpert-red mb-2">{{ $page['stats_label'] }}</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold">{{ $page['stats_title'] }}</h2>
            </div>
            <div class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($page['stats'] as $stat)
                    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 px-4 py-5 sm:px-5">
                        <p class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $stat['num'] }}</p>
                        <p class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-wide text-white/55">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Journey (year facts) --}}
    <section id="journey" class="py-14 lg:py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto">
                <p class="section-label mb-2">{{ $page['journey_label'] }}</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink">{{ $page['journey_title'] }}</h2>
            </div>

            <div class="mt-8 flex items-center gap-2 sm:gap-3" role="tablist">
                <button
                    type="button"
                    @click="prev()"
                    :disabled="index === 0"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-violet text-white disabled:opacity-30 hover:bg-xpert-red transition"
                    aria-label="Earlier years"
                >
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <div class="flex flex-1 flex-wrap justify-center gap-2">
                    <template x-for="(fact, i) in visible" :key="fact.year">
                        <button
                            type="button"
                            role="tab"
                            @click="select(index + i)"
                            :aria-selected="index + i === active"
                            class="min-w-[3.5rem] rounded-full px-3 py-2 text-sm font-extrabold ring-1 transition"
                            :class="index + i === active
                                ? 'bg-xpert-red text-white ring-xpert-red'
                                : 'bg-xpert-slate text-xpert-violet ring-slate-200 hover:ring-xpert-red/50'"
                            x-text="fact.year"
                        ></button>
                    </template>
                </div>
                <button
                    type="button"
                    @click="next()"
                    :disabled="index >= facts.length - visibleCount"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-xpert-violet text-white disabled:opacity-30 hover:bg-xpert-red transition"
                    aria-label="Later years"
                >
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>

            <div class="mt-6 rounded-2xl bg-xpert-slate/50 p-5 sm:p-7 ring-1 ring-slate-200" x-show="current" x-cloak>
                <h3 class="text-lg font-extrabold text-xpert-ink">
                    Facts of <span class="text-xpert-red" x-text="current?.year"></span>
                </h3>
                <ul class="mt-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-2.5">
                    <template x-for="(item, i) in (current?.items || [])" :key="i">
                        <li class="flex gap-2.5 text-sm text-slate-700 leading-snug">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-xpert-red"></span>
                            <span x-text="item"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-14 bg-xpert-violet relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 hero-mesh" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $page['cta_title'] }}</h2>
                <p class="mt-2 text-white/70 max-w-lg">{{ $page['cta_body'] }}</p>
            </div>
            <a href="{{ route('quote') }}"
               class="inline-flex shrink-0 items-center justify-center rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/30">
                {{ $page['cta_label'] }}
            </a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
function aboutPage(facts) {
    return {
        facts,
        active: 0,
        index: 0,
        visibleCount: 4,
        get current() { return this.facts[this.active] || null; },
        get visible() { return this.facts.slice(this.index, this.index + this.visibleCount); },
        select(i) {
            this.active = i;
            if (i < this.index) this.index = i;
            if (i >= this.index + this.visibleCount) this.index = i - this.visibleCount + 1;
        },
        prev() {
            if (this.index > 0) this.index--;
            if (this.active < this.index) this.active = this.index;
        },
        next() {
            if (this.index < this.facts.length - this.visibleCount) this.index++;
            if (this.active >= this.index + this.visibleCount) this.active = this.index + this.visibleCount - 1;
        },
        sync() {
            const w = window.innerWidth;
            this.visibleCount = w >= 900 ? 6 : w >= 640 ? 5 : 4;
            this.index = Math.min(this.index, Math.max(0, this.facts.length - this.visibleCount));
        },
        init() {
            this.sync();
            window.addEventListener('resize', () => this.sync());
        },
    };
}
</script>
@endpush
