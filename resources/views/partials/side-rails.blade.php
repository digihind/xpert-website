{{-- Floating side utilities (SILPL-inspired) --}}
<div class="hidden lg:flex fixed right-0 top-1/2 -translate-y-1/2 z-40 flex-col gap-0 shadow-2xl rounded-l-xl overflow-hidden">
    <a href="{{ route('portal.client') }}" class="flex h-12 w-12 items-center justify-center bg-xpert-violet text-white hover:bg-xpert-red transition" title="Client Login">
        <i class="fa-solid fa-users"></i>
    </a>
    <a href="{{ route('portal.franchise') }}" class="flex h-12 w-12 items-center justify-center bg-xpert-plum text-white hover:bg-xpert-red transition" title="Franchise Login">
        <i class="fa-solid fa-user-tie"></i>
    </a>
    <a href="{{ route('admin.login') }}" class="flex h-12 w-12 items-center justify-center bg-xpert-red text-white hover:bg-xpert-red-dark transition" title="ERP / Admin Login">
        <i class="fa-solid fa-right-to-bracket"></i>
    </a>
    <a href="{{ route('tracking.page') }}" class="flex h-12 w-12 items-center justify-center bg-xpert-violet text-white hover:bg-xpert-red transition" title="Track Shipment">
        <i class="fa-solid fa-location-crosshairs"></i>
    </a>
    <a href="{{ route('contact') }}" class="flex h-12 w-12 items-center justify-center bg-xpert-plum text-white hover:bg-xpert-red transition" title="Contact">
        <i class="fa-solid fa-headset"></i>
    </a>
</div>

<a
    href="{{ route('contact') }}#feedback"
    class="hidden md:flex fixed left-0 top-[40%] z-40 items-center gap-2 rounded-r-lg bg-xpert-ink px-2 py-3 text-white text-[11px] font-bold tracking-wide side-rail hover:bg-xpert-red transition"
>
    <i class="fa-solid fa-comment-dots rotate-180 mb-2"></i>
    Feedback
</a>
