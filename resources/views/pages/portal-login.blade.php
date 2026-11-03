@extends('layouts.app')

@section('title', $portal ?? 'Portal Login')
@section('meta_robots', 'noindex, nofollow')
@section('meta_description', 'Secure portal login for '.($portal ?? 'Xpert Logistics').'.')

@section('content')
<section class="relative min-h-[70vh] flex items-center justify-center overflow-hidden py-16 px-4">
    <img src="{{ asset('images/graphics/hero-bg-geometric.png') }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-xpert-plum/85"></div>
    <div class="absolute inset-0 opacity-40 hero-mesh mix-blend-multiply"></div>

    <div class="relative w-full max-w-md rounded-2xl bg-white p-8 sm:p-10 ring-1 ring-slate-200 shadow-2xl">
        <img src="{{ asset('images/logo/xpert-logo.png') }}" alt="Xpert Logistics" class="h-12 mx-auto mb-6">
        <h1 class="text-center text-xl font-extrabold text-xpert-ink">{{ $portal ?? 'Portal Login' }}</h1>
        <div class="mx-auto mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
        <p class="mt-4 text-center text-sm text-slate-500 leading-relaxed">
            Secure authentication ships in the next phase. For now, use website tools and contact forms.
        </p>
        <form class="mt-6 space-y-4 opacity-55 pointer-events-none" aria-disabled="true">
            <input type="email" placeholder="Email" class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm">
            <input type="password" placeholder="Password" class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm">
            <button type="button" class="w-full rounded-lg bg-xpert-red py-3.5 text-sm font-bold text-white">Sign In (Coming Soon)</button>
        </form>
        <p class="mt-5 text-center text-xs text-slate-400">
            <a href="{{ route('home') }}" class="text-xpert-red font-semibold hover:underline">← Back to website</a>
        </p>
    </div>
</section>
@endsection
