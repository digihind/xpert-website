@php use App\Support\Company; @endphp
<div class="bg-xpert-plum text-white text-[11px] sm:text-xs border-b border-white/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1.5 py-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <a href="{{ Company::phoneHref() }}" class="inline-flex items-center gap-2 hover:text-xpert-red transition">
                    <i class="fa-solid fa-phone text-xpert-red"></i>
                    <span>{{ Company::PHONE }}</span>
                </a>
                <a href="{{ Company::infoMailHref() }}" class="hidden min-[380px]:inline-flex items-center gap-2 hover:text-xpert-red transition">
                    <i class="fa-solid fa-envelope text-xpert-red"></i>
                    <span>{{ Company::EMAIL_INFO }}</span>
                </a>
                <span class="hidden sm:inline-flex items-center gap-1.5 text-white/80">
                    <i class="fa-solid fa-bolt text-xpert-red"></i>
                    <span>{{ Company::DESK_RESPONSE_SHORT }}</span>
                </span>
            </div>
            <div class="hidden md:flex items-center gap-4 text-white/70">
                <a href="{{ route('tracking.page') }}" class="hover:text-white transition">Track & Trace</a>
                <a href="{{ route('quote') }}" class="hover:text-white transition">Get a Quote</a>
                <a href="{{ route('pickup') }}" class="hover:text-white transition">Schedule Pickup</a>
            </div>
        </div>
    </div>
</div>
