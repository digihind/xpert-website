@props(['title', 'eyebrow' => null, 'subtitle' => null])

<section class="bg-xpert-violet text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-30 hero-mesh"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        @if ($eyebrow)
            <p class="section-label text-xpert-red mb-2">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 text-white/70 max-w-2xl">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
