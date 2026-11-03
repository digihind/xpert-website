@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $content['title'].' — About Us')
@section('meta_description', $content['lead'])

@section('content')
<x-inner-hero
    :title="$content['title']"
    :eyebrow="$content['eyebrow']"
    :subtitle="$content['lead']"
    :image="$content['image'] ?? 'about-operations.png'"
/>

{{-- Founded strip --}}
<section class="bg-white border-b border-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-3">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-xpert-red">Established</p>
                <p class="mt-2 text-5xl sm:text-6xl font-extrabold text-xpert-ink tracking-tight">{{ $content['founded'] }}</p>
                <p class="mt-2 text-sm font-semibold text-slate-500">{{ $content['founded_label'] ?? 'Entrepreneurial foundation' }}</p>
            </div>
            <div class="lg:col-span-9">
                <h2 class="text-xl sm:text-2xl font-extrabold text-xpert-ink leading-tight">{{ $content['story_title'] ?? 'From a 2015 start to a multimodal logistics partner' }}</h2>
                <div class="mt-3 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-4 text-slate-600 leading-relaxed max-w-3xl">{{ $content['story'] }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Leadership --}}
@if (! empty($content['people']))
<section class="py-14 lg:py-20 bg-xpert-slate/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :eyebrow="$content['dir_eyebrow'] ?? 'Directory'"
            :title="$content['dir_title'] ?? 'Leadership'"
            :lead="$content['dir_lead'] ?? 'Two leaders stewarding strategy, operations and the Xpert quality promise.'"
        />

        <div class="mt-10 grid lg:grid-cols-2 gap-6 lg:gap-8">
            @foreach ($content['people'] as $person)
                <article class="group rounded-2xl bg-white ring-1 ring-slate-200 shadow-lg shadow-xpert-violet/5 overflow-hidden flex flex-col">
                    <div class="h-1.5 bg-xpert-red" aria-hidden="true"></div>

                    <div class="p-6 sm:p-8 flex flex-col flex-1">
                        <div class="flex items-start gap-5">
                            <div class="relative shrink-0">
                                @if (! empty($person['photo']))
                                    <img
                                        src="{{ \App\Support\MediaUrl::url($person['photo'] ?? null) }}"
                                        alt="{{ $person['name'] }}"
                                        class="h-28 w-28 sm:h-32 sm:w-32 rounded-2xl object-cover ring-1 ring-slate-200"
                                    >
                                @else
                                    <div
                                        class="flex h-28 w-28 sm:h-32 sm:w-32 flex-col items-center justify-center rounded-2xl bg-xpert-slate ring-1 ring-dashed ring-slate-300 text-center"
                                        aria-label="Profile photo placeholder for {{ $person['name'] }}"
                                    >
                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-xpert-violet text-white text-lg font-extrabold">
                                            {{ $person['initials'] }}
                                        </span>
                                        <span class="mt-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Photo</span>
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 pt-1">
                                <h2 class="text-xl sm:text-2xl font-extrabold text-xpert-ink leading-tight">{{ $person['name'] }}</h2>
                                <p class="mt-1 text-sm font-bold text-xpert-red">{{ $person['role'] }}</p>
                                @if (! empty($person['location']))
                                    <p class="mt-2 text-xs font-medium text-slate-500">{{ $person['location'] }}</p>
                                @endif
                                @if (! empty($person['since']))
                                    <p class="mt-1 text-xs text-slate-400">{{ $person['since'] }}</p>
                                @endif

                                @if (! empty($person['linkedin']))
                                    <a
                                        href="{{ $person['linkedin'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-xpert-violet hover:text-xpert-red transition"
                                    >
                                        <i class="fa-brands fa-linkedin text-base text-[#0A66C2]"></i>
                                        LinkedIn profile
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-50"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if (! empty($person['body']) || ! empty($person['highlights']))
                            <div class="mt-6 h-px w-full bg-slate-100" aria-hidden="true"></div>
                        @endif

                        @if (! empty($person['body']))
                            <p class="mt-5 text-sm text-slate-600 leading-relaxed flex-1">{{ $person['body'] }}</p>
                        @endif

                        @if (! empty($person['highlights']))
                            <ul class="mt-5 space-y-2">
                                @foreach ($person['highlights'] as $item)
                                    <li class="flex gap-2.5 text-sm text-slate-700">
                                        <i class="fa-solid fa-check mt-0.5 text-xpert-red text-xs"></i>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Team cards --}}
@if (! empty($content['team']))
<section @class([
    'py-14 lg:py-20',
    'bg-white' => ! empty($content['people']),
    'bg-xpert-slate/50' => empty($content['people']),
])>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :eyebrow="$content['team_eyebrow'] ?? 'People'"
            :title="$content['team_title'] ?? 'Our team'"
            :lead="$content['team_lead'] ?? 'Operations, sales and desk owners across the Xpert network.'"
        />

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 lg:gap-6">
            @foreach ($content['team'] as $member)
                @php
                    $email = trim((string) ($member['email'] ?? ''));
                    $phone = trim((string) ($member['phone'] ?? ''));
                    $phoneHref = $phone !== '' ? 'tel:'.preg_replace('/[^\d+]/', '', $phone) : null;
                @endphp
                <article class="rounded-2xl bg-white ring-1 ring-slate-200 overflow-hidden flex flex-col text-center shadow-sm shadow-xpert-violet/5">
                    <div class="relative aspect-[4/5] bg-xpert-slate overflow-hidden">
                        @if (! empty($member['photo']))
                            <img
                                src="{{ \App\Support\MediaUrl::url($member['photo'] ?? null) }}"
                                alt="{{ $member['name'] }}"
                                class="absolute inset-0 h-full w-full object-cover object-top"
                                loading="lazy"
                            >
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-xpert-violet text-white text-xl font-extrabold">
                                    {{ $member['initials'] ?? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member['name'], 0, 2)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="text-base font-extrabold text-xpert-ink leading-snug">{{ $member['name'] }}</h3>
                        @if (! empty($member['role']))
                            <p class="mt-1 text-sm font-bold text-xpert-red">{{ $member['role'] }}</p>
                        @endif
                        @if (! empty($member['location']))
                            <p class="mt-2 text-xs font-medium text-slate-500">
                                <i class="fa-solid fa-location-dot text-xpert-red/70 mr-1" aria-hidden="true"></i>
                                {{ $member['location'] }}
                            </p>
                        @endif

                        @if ($email !== '' || $phone !== '')
                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-center gap-2.5">
                                @if ($email !== '')
                                    <a
                                        href="mailto:{{ $email }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-xpert-slate text-xpert-violet ring-1 ring-slate-200 hover:bg-xpert-red hover:text-white hover:ring-xpert-red transition"
                                        title="{{ $email }}"
                                        aria-label="Email {{ $member['name'] }}"
                                    >
                                        <i class="fa-solid fa-envelope text-sm" aria-hidden="true"></i>
                                    </a>
                                @endif
                                @if ($phone !== '')
                                    <a
                                        href="{{ $phoneHref }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-xpert-slate text-xpert-violet ring-1 ring-slate-200 hover:bg-xpert-red hover:text-white hover:ring-xpert-red transition"
                                        title="{{ $phone }}"
                                        aria-label="Call {{ $member['name'] }}"
                                    >
                                        <i class="fa-solid fa-phone text-sm" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Compact facts --}}
<section class="py-12 bg-white border-t border-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-3 gap-6 text-center sm:text-left">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-xpert-red">HQ</p>
                <p class="mt-2 font-extrabold text-xpert-ink">{{ Company::HQ_CITY }}</p>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-xpert-red">Founded</p>
                <p class="mt-2 font-extrabold text-xpert-ink">{{ $content['founded'] }}</p>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-xpert-red">Tagline</p>
                <p class="mt-2 font-extrabold text-xpert-ink">{{ Company::TAGLINE }}</p>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => ($content['cta_title'] ?? null) ?: 'Work with Xpert leadership teams',
    'ctaBody' => ($content['cta_body'] ?? null) ?: 'Talk to our desk about enterprise lanes, franchise or careers.',
    'ctaHref' => route('contact'),
    'ctaLabel' => ($content['cta_label'] ?? null) ?: 'Contact us',
])
@endsection
