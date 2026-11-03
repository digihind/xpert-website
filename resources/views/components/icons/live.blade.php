{{-- Unique Xpert animated SVG icon set (not third-party shared icons) --}}
@props([
    'name' => 'technology',
    'class' => '',
])

@php
    $wrap = trim('xpert-live-icon ' . $class);
@endphp

<span {{ $attributes->merge(['class' => $wrap, 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('technology')
            <svg class="xpert-live-icon__svg" viewBox="0 0 64 64" fill="none">
                <rect class="xli-screen" x="8" y="10" width="48" height="34" rx="4" stroke="currentColor" stroke-width="2.5"/>
                <rect class="xli-glow" x="14" y="16" width="22" height="3" rx="1.5" fill="#e52e3d"/>
                <rect class="xli-bar xli-bar--1" x="14" y="24" width="36" height="2.5" rx="1.25" fill="#3a103b" opacity="0.55"/>
                <rect class="xli-bar xli-bar--2" x="14" y="31" width="28" height="2.5" rx="1.25" fill="#3a103b" opacity="0.4"/>
                <rect class="xli-bar xli-bar--3" x="14" y="38" width="18" height="2.5" rx="1.25" fill="#e52e3d" opacity="0.7"/>
                <path d="M22 50h20" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M18 54h28" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <circle class="xli-pulse" cx="46" cy="20" r="3" fill="#e52e3d"/>
            </svg>
            @break

        @case('workforce')
            <svg class="xpert-live-icon__svg" viewBox="0 0 64 64" fill="none">
                <circle class="xli-head xli-head--main" cx="32" cy="20" r="8" stroke="currentColor" stroke-width="2.5"/>
                <path class="xli-body xli-body--main" d="M18 48c2.5-9 8-13 14-13s11.5 4 14 13" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <circle class="xli-head xli-head--left" cx="14" cy="26" r="5.5" stroke="#e52e3d" stroke-width="2.2"/>
                <path d="M6 48c1.5-6 5-9 8-9" stroke="#e52e3d" stroke-width="2.2" stroke-linecap="round"/>
                <circle class="xli-head xli-head--right" cx="50" cy="26" r="5.5" stroke="#e52e3d" stroke-width="2.2"/>
                <path d="M58 48c-1.5-6-5-9-8-9" stroke="#e52e3d" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
            @break

        @case('presence')
            <svg class="xpert-live-icon__svg" viewBox="0 0 64 64" fill="none">
                <path class="xli-pin" d="M32 8c-9 0-16 7-16 16 0 12 16 28 16 28s16-16 16-28c0-9-7-16-16-16z" stroke="currentColor" stroke-width="2.5" fill="rgba(229,46,61,0.08)"/>
                <circle class="xli-pin-core" cx="32" cy="24" r="6" stroke="#e52e3d" stroke-width="2.5"/>
                <circle class="xli-ripple xli-ripple--1" cx="32" cy="24" r="8" stroke="#e52e3d" stroke-width="1.5"/>
                <circle class="xli-ripple xli-ripple--2" cx="32" cy="24" r="8" stroke="#e52e3d" stroke-width="1.5"/>
                <path d="M20 56h24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" opacity="0.45"/>
            </svg>
            @break

        @case('infrastructure')
            <svg class="xpert-live-icon__svg" viewBox="0 0 64 64" fill="none">
                <path d="M8 52V28l12-10 12 10v24" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M20 52V34h12v18" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                <path class="xli-wing" d="M32 36h18l6 8v8H32" stroke="#e52e3d" stroke-width="2.5" stroke-linejoin="round"/>
                <rect class="xli-door" x="24" y="40" width="6" height="12" rx="1" fill="#3a103b" opacity="0.55"/>
                <rect class="xli-win xli-win--1" x="12" y="32" width="5" height="5" rx="1" fill="#e52e3d" opacity="0.75"/>
                <rect class="xli-win xli-win--2" x="12" y="40" width="5" height="5" rx="1" fill="#e52e3d" opacity="0.45"/>
                <rect class="xli-win xli-win--3" x="38" y="40" width="5" height="5" rx="1" fill="#3a103b" opacity="0.45"/>
                <path d="M6 52h52" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            @break
    @endswitch
</span>
