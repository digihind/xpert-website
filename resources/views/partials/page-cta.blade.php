@php
    $ctaTitle = $ctaTitle ?? 'How can we help you? Talk with our shipping specialists.';
    $ctaBody = $ctaBody ?? null;
    $ctaHref = $ctaHref ?? route('quote');
    $ctaLabel = $ctaLabel ?? 'Request a free consultation';
@endphp
<section class="py-14 lg:py-16 bg-xpert-violet relative overflow-hidden">
    <div class="absolute inset-0 opacity-25 hero-mesh" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">{{ $ctaTitle }}</h2>
                @if ($ctaBody)
                    <p class="mt-3 text-white/70 leading-relaxed">{{ $ctaBody }}</p>
                @endif
            </div>
            <a href="{{ $ctaHref }}"
               class="inline-flex shrink-0 items-center justify-center rounded-lg bg-xpert-red px-7 py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/30">
                {{ $ctaLabel }}
            </a>
        </div>
    </div>
</section>
