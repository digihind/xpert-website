@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', ($page['title'] ?? 'Careers at Xpert').' Logistics')
@section('meta_description', $page['lead'] ?? 'Careers at Xpert Logistics — hub operations, enterprise sales, warehouse, QSS and control-tower roles across India.')

@section('content')
@php
    $depts = collect($openings)->pluck('dept')->unique()->values()->all();
@endphp

<div
    x-data="{
        dept: 'All',
        depts: @js(array_merge(['All'], $depts)),
        show(jobDept) {
            return this.dept === 'All' || this.dept === jobDept;
        }
    }"
>

    <x-inner-hero
        :title="$page['title'] ?? 'Careers at Xpert'"
        :eyebrow="$page['eyebrow'] ?? 'Join us'"
        :subtitle="$page['lead'] ?? ''"
        :image="$page['image'] ?? 'about-operations.png'"
    >
        <div class="flex flex-wrap gap-3">
            <a href="#roles"
               class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
                View open roles
            </a>
            <a href="#apply"
               class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
                Apply now
            </a>
        </div>
    </x-inner-hero>

    {{-- Overview --}}
    <section class="relative overflow-hidden bg-white py-14 lg:py-20">
        <div class="pointer-events-none absolute -right-24 top-16 h-72 w-72 rounded-full bg-xpert-violet/5 blur-3xl" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                <div class="lg:col-span-6 reveal">
                    <p class="section-label mb-3">{{ $page['intro_label'] ?? 'Life at Xpert' }}</p>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.1rem] font-extrabold text-xpert-ink leading-tight tracking-tight">
                        {{ $page['intro_title'] ?? 'Work where plant clocks set the pace' }}
                    </h2>
                    <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-6 text-slate-600 leading-relaxed text-base sm:text-lg">
                        {{ $page['intro_p1'] ?? '' }}
                    </p>
                    <p class="mt-4 text-slate-600 leading-relaxed">
                        {{ $page['intro_p2'] ?? '' }}
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#roles" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                            Browse roles <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                            About the company
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 reveal" style="--d: 120ms">
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-[1.75rem] bg-gradient-to-br from-xpert-red/10 via-transparent to-xpert-violet/10" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-2xl aspect-[16/11] bg-xpert-muted ring-1 ring-slate-200/80 shadow-[0_24px_60px_-28px_rgba(58,16,59,0.45)]">
                            <img
                                src="{{ asset('images/graphics/service-multimodal.png') }}"
                                alt="Xpert logistics team operations"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-xpert-plum/90 via-xpert-plum/40 to-transparent px-5 py-5">
                                <div class="flex items-center gap-3 text-white">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white shadow-lg shadow-xpert-red/30">
                                        <i class="fa-solid fa-users text-sm"></i>
                                    </span>
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/70">Teams</p>
                                        <p class="text-sm font-bold">Ops · Sales · Warehouse · QSS · Control tower</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why join --}}
    <section class="py-14 lg:py-16 bg-xpert-slate/70 relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-xpert-violet/20 to-transparent" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl reveal">
                <x-section-heading
                    :eyebrow="$page['pillars_label'] ?? 'Why Xpert'"
                    :title="$page['pillars_title'] ?? 'A desk that still answers after shift change'"
                    :lead="$page['pillars_lead'] ?? ''"
                />
            </div>

            <div class="mt-10 career-pillars">
                @foreach ($page['pillars'] ?? [] as $i => $pillar)
                    <article class="career-pillar reveal" style="--d: {{ $i * 70 }}ms">
                        <span class="career-pillar__icon" aria-hidden="true">
                            <i class="fa-solid {{ $pillar['icon'] }}"></i>
                        </span>
                        <div>
                            <h3 class="text-lg font-extrabold text-xpert-ink">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $pillar['copy'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Open roles --}}
    <section id="roles" class="scroll-mt-28 py-14 lg:py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
                <div class="max-w-xl reveal">
                    <x-section-heading
                        :eyebrow="$page['roles_label'] ?? 'Open roles'"
                        :title="$page['roles_title'] ?? 'Where we need owners now'"
                        :lead="$page['roles_lead'] ?? ''"
                    />
                </div>
                <nav class="flex flex-wrap gap-2 reveal" style="--d: 80ms" aria-label="Filter by department">
                    <template x-for="d in depts" :key="d">
                        <button
                            type="button"
                            @click="dept = d"
                            class="rounded-lg px-3.5 py-2 text-xs font-bold transition"
                            :class="dept === d
                                ? 'bg-xpert-violet text-white'
                                : 'bg-xpert-slate text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red'"
                            x-text="d"
                        ></button>
                    </template>
                </nav>
            </div>

            <div class="career-roles">
                @foreach ($openings as $i => $job)
                    <a
                        href="#apply"
                        x-show="show(@js($job['dept']))"
                        @click="$dispatch('career-role', @js(['id' => $job['id'] ?? null, 'title' => $job['title']]))"
                        class="career-role group reveal"
                        style="--d: {{ $i * 60 }}ms"
                    >
                        <div class="career-role__meta">
                            <span class="career-role__dept">{{ $job['dept'] }}</span>
                            <span class="career-role__loc">{{ $job['location'] }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="career-role__title">{{ $job['title'] }}</h3>
                            <p class="mt-1 text-sm text-slate-500">Open · Apply below</p>
                        </div>
                        <span class="career-role__badge">Hiring</span>
                        <span class="career-role__arrow" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Apply --}}
    @php
        $openPositions = collect($openings)->filter(fn ($j) => ! empty($j['id']))->values();
    @endphp
    <section id="apply" class="scroll-mt-28 py-14 lg:py-16 bg-xpert-slate/60 relative"
             x-data="{
                position: @js(old('position', '')),
                applyRole(detail) {
                    if (detail && detail.id) {
                        this.position = String(detail.id);
                    } else {
                        this.position = 'other';
                    }
                    if (this.$refs.msg && detail && detail.title) {
                        this.$refs.msg.value = 'Cover note for: ' + detail.title + '\n\n';
                    }
                }
             }"
             @career-role.window="applyRole($event.detail)">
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
                        {{ $page['apply_title'] ?? 'Tell us where you fit' }}
                    </h2>
                    <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-5 text-slate-600 leading-relaxed">
                        {{ $page['apply_lead'] ?? 'Choose an open role (or Other roles), upload your resume in PDF or DOC, and share a short background. HR will follow up.' }}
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
                </div>

                <div class="lg:col-span-7 reveal" style="--d: 100ms">
                    <form method="POST" action="{{ route('career.apply') }}" enctype="multipart/form-data" class="franchise-form space-y-4">
                        @csrf
                        <x-form-spam-fields />
                        <div class="flex items-end justify-between gap-4 mb-2">
                            <h3 class="text-lg font-extrabold text-xpert-ink">Submit application</h3>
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
                        </div>
                        <input name="phone" value="{{ old('phone') }}" placeholder="Phone"
                               class="franchise-form__input">

                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Position *</label>
                            <select name="position" x-model="position" required class="franchise-form__input">
                                <option value="">Select open position</option>
                                @foreach ($openPositions as $job)
                                    <option value="{{ $job['id'] }}">{{ $job['title'] }}@if (!empty($job['dept'])) — {{ $job['dept'] }}@endif</option>
                                @endforeach
                                <option value="other">Other roles</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Resume (PDF or DOC) *</label>
                            <input
                                type="file"
                                name="resume"
                                required
                                accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                class="franchise-form__input file:mr-3 file:rounded-md file:border-0 file:bg-xpert-violet file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white"
                            >
                            <p class="mt-1.5 text-xs text-slate-500">PDF, DOC or DOCX · max 5 MB</p>
                        </div>

                        <textarea
                            x-ref="msg"
                            name="message"
                            rows="4"
                            placeholder="Brief background / cover note"
                            class="franchise-form__input"
                        >{{ old('message') }}</textarea>
                        <x-math-captcha />
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center rounded-lg bg-xpert-red px-8 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                            Submit application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@include('partials.page-cta', [
    'ctaTitle' => 'Ready to own a lane, not just a title?',
    'ctaBody' => 'Browse open roles above — or apply with your resume and HR will guide the next step.',
    'ctaHref' => '#apply',
    'ctaLabel' => 'Apply now',
])
@endsection
