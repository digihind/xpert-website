@props([
    'eyebrow' => null,
    'title',
    'lead' => null,
    'align' => 'left',
])

<div @class([
    'max-w-3xl',
    'mx-auto text-center' => $align === 'center',
])>
    @if ($eyebrow)
        <p class="section-label mb-3 {{ $align === 'center' ? '' : '' }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight tracking-tight">
        {{ $title }}
    </h2>
    <div @class([
        'mt-4 h-px w-14 bg-xpert-red',
        'mx-auto' => $align === 'center',
    ]) aria-hidden="true"></div>
    @if ($lead)
        <p class="mt-4 text-slate-600 leading-relaxed">{{ $lead }}</p>
    @endif
    {{ $slot }}
</div>
