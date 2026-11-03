@props([
    'title',
    'eyebrow' => null,
    'subtitle' => null,
    'image' => 'about-operations.png',
    'compact' => false,
    'priority' => false,
])

@php
    $heroImage = \App\Support\MediaUrl::url($image);
@endphp

{{-- Unified hero: title + description over the banner image --}}
<section @class([
    'relative overflow-hidden bg-xpert-plum',
    'min-h-[16rem] sm:min-h-[18rem] lg:min-h-[20rem]' => ! $compact,
    'min-h-[13rem] sm:min-h-[15rem]' => $compact,
])>
    <img
        src="{{ $heroImage }}"
        alt=""
        class="absolute inset-0 h-full w-full object-cover"
        aria-hidden="true"
        width="1600"
        height="900"
        decoding="async"
        @if ($priority)
            fetchpriority="high"
        @else
            loading="lazy"
        @endif
    >
    <div class="absolute inset-0 bg-gradient-to-r from-xpert-plum/95 via-xpert-plum/78 to-xpert-plum/35"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-xpert-plum/80 via-transparent to-xpert-plum/20"></div>
    <div class="absolute inset-0 opacity-25 hero-mesh mix-blend-soft-light" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-end {{ $compact ? 'py-10 sm:py-12' : 'py-12 sm:py-14 lg:py-16' }}">
        <div class="max-w-3xl text-white">
            @if ($eyebrow)
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-xpert-red mb-3">{{ $eyebrow }}</p>
            @endif
            <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold tracking-tight leading-tight">
                {{ $title }}
            </h1>
            <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
            @if ($subtitle)
                <p class="mt-4 text-white/75 leading-relaxed text-base sm:text-lg max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif
            @if (! $slot->isEmpty())
                <div class="mt-6">{{ $slot }}</div>
            @endif
        </div>
    </div>
</section>
