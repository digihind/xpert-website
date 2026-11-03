<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — Xpert Logistics CMS</title>
    @include('partials.meta-admin')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden py-16 px-4">
        <img src="{{ asset('images/graphics/hero-bg-geometric.png') }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
        <div class="absolute inset-0 bg-xpert-plum/88"></div>

        <div class="relative w-full max-w-md rounded-2xl bg-white p-8 sm:p-10 ring-1 ring-slate-200 shadow-2xl">
            <img src="{{ asset('images/logo/xpert-logo.png') }}" alt="Xpert Logistics" class="h-12 mx-auto mb-6">
            <h1 class="text-center text-xl font-extrabold text-xpert-ink">Admin / CMS Login</h1>
            <div class="mx-auto mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
            <p class="mt-4 text-center text-sm text-slate-500">Sign in to manage website content, services and blog posts.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-xpert-red focus:ring-xpert-red/20">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-xpert-red focus:ring-xpert-red/20">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-xpert-red focus:ring-xpert-red">
                    Remember me
                </label>
                <x-math-captcha />
                <button type="submit" class="w-full rounded-lg bg-xpert-red py-3.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition">
                    Sign In
                </button>
            </form>

            <p class="mt-5 text-center text-xs text-slate-400">
                <a href="{{ route('home') }}" class="text-xpert-red font-semibold hover:underline">← Back to website</a>
            </p>
        </div>
    </section>
</body>
</html>
