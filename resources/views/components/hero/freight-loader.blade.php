{{-- Photorealistic people loading sequence (soft live crossfade) --}}
<div
    class="freight-3d"
    x-data="{
        i: 0,
        labels: ['Operator picking freight', 'Loading into multitrailer', 'Freight secured on trailer'],
        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            setInterval(() => { this.i = (this.i + 1) % 3 }, 2800);
        }
    }"
    role="img"
    aria-label="Xpert Logistics team loading freight into a branded multitrailer"
>
    <div class="freight-3d__stage">
        <img
            src="{{ asset('images/graphics/xpert-people/a.png') }}"
            alt="Forklift operator approaching Xpert multitrailer with pallet"
            class="freight-3d__frame is-active"
            :class="{ 'is-active': i === 0 }"
            width="1280"
            height="720"
            decoding="async"
            fetchpriority="high"
            draggable="false"
        >
        <img
            src="{{ asset('images/graphics/xpert-people/b.png') }}"
            alt="Operator loading freight into Xpert trailer"
            class="freight-3d__frame"
            :class="{ 'is-active': i === 1 }"
            width="1280"
            height="720"
            decoding="async"
            draggable="false"
        >
        <img
            src="{{ asset('images/graphics/xpert-people/c.png') }}"
            alt="Operator after securing freight on Xpert trailer"
            class="freight-3d__frame"
            :class="{ 'is-active': i === 2 }"
            width="1280"
            height="720"
            decoding="async"
            draggable="false"
        >
        <noscript>
            <img
                src="{{ asset('images/graphics/xpert-people-load.gif') }}"
                alt="Xpert Logistics operators loading freight"
                class="freight-3d__fallback"
            >
        </noscript>
    </div>

    <div class="freight-3d__badge">
        <img src="{{ asset('images/logo/xpert-logo.png') }}" alt="Xpert Logistics" class="freight-3d__logo">
    </div>

    <div class="freight-3d__caption">
        <span class="freight-3d__live" aria-hidden="true"></span>
        <span x-text="labels[i]">Operator picking freight</span>
    </div>
</div>
