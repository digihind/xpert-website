@extends('layouts.app')

@section('title', 'Banned / Dangerous Goods')
@section('meta_description', 'Items restricted or banned for carriage without special clearance.')

@section('content')
<x-inner-hero
    title="Banned / Dangerous Goods"
    eyebrow="Policies"
    subtitle="Items that cannot be accepted for carriage without special clearance."
    image="service-odc.png"
/>

<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14">
            <div class="lg:col-span-5">
                <x-section-heading
                    eyebrow="Compliance"
                    title="Protect people, assets and network integrity"
                    lead="These categories are generally not accepted on standard surface, air or rail products. Dangerous goods and specialty cargo require prior written clearance from operations."
                />
                <p class="mt-6 text-sm text-slate-500">
                    For ODC / project cargo clearance, contact
                    <a href="{{ \App\Support\Company::phoneHref() }}" class="font-bold text-xpert-red hover:underline">{{ \App\Support\Company::PHONE }}</a>
                    before booking.
                </p>
            </div>

            <div class="lg:col-span-7">
                <ul class="rounded-2xl bg-xpert-slate/50 p-6 sm:p-8 ring-1 ring-slate-200 divide-y divide-slate-200">
                    @foreach ($items as $item)
                        <li class="flex gap-3 py-3.5 first:pt-0 last:pb-0 text-sm text-slate-700 leading-snug">
                            <span class="mt-1.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-xpert-red/10 text-xpert-red">
                                <i class="fa-solid fa-ban text-[10px]"></i>
                            </span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'Unsure if your cargo is restricted?',
    'ctaBody' => 'Describe the commodity — we’ll confirm acceptance before you book.',
    'ctaHref' => route('contact'),
    'ctaLabel' => 'Ask operations',
])
@endsection
