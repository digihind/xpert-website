@extends('layouts.app')

@section('title', $title ?? 'Legal')
@section('meta_description', ($title ?? 'Legal').' — Xpert Logistics')

@section('content')
<x-inner-hero
    :title="$title"
    eyebrow="Legal"
    :subtitle="isset($updated) ? 'Last updated: '.$updated : null"
    image="hero-bg-geometric.png"
    compact
/>

<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-10">
        @if (($kind ?? '') === 'privacy')
            @foreach ([
                ['Information we collect', 'When you use quote, pickup, tracking or contact forms, we may collect name, email, phone, company details and shipment-related information needed to respond and operate services.'],
                ['How we use information', 'Data is used to process inquiries, fulfil logistics services, improve operations, meet legal obligations and communicate service updates. We do not sell personal data.'],
                ['Retention & security', 'We retain information as required for operations, claims and compliance, and apply reasonable administrative and technical safeguards.'],
                ['Contact', 'Privacy questions: '.\App\Support\Company::EMAIL_INFO.' · '.\App\Support\Company::PHONE.' · '.\App\Support\Company::HQ_CITY.'.'],
            ] as [$h, $p])
                <div>
                    <h2 class="text-xl font-extrabold text-xpert-ink">{{ $h }}</h2>
                    <div class="mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-4 text-slate-600 leading-relaxed">{{ $p }}</p>
                </div>
            @endforeach
        @else
            @foreach ([
                ['Use of services', 'By booking or using our services — including website tools — you agree to provide accurate shipment details, comply with banned-goods rules, and pay applicable charges.'],
                ['Liability', 'Liability for loss or damage is governed by the applicable contract of carriage, waybill terms and Indian law. Declared value and special cargo require prior agreement.'],
                ['Website tools', 'Tracking and pickup tools are provided for convenience. Operational status may lag real-time events; contact the desk for critical exceptions.'],
                ['Contact', 'Questions on terms: '.\App\Support\Company::EMAIL_INFO.' · '.\App\Support\Company::PHONE.'.'],
            ] as [$h, $p])
                <div>
                    <h2 class="text-xl font-extrabold text-xpert-ink">{{ $h }}</h2>
                    <div class="mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-4 text-slate-600 leading-relaxed">{{ $p }}</p>
                </div>
            @endforeach
        @endif

        <a href="{{ route('banned-items') }}" class="inline-flex text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
            View banned / dangerous goods →
        </a>
    </div>
</section>
@endsection
