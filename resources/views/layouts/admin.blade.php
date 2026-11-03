<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="media-library-index" content="{{ route('admin.cms.media') }}">
        <meta name="media-library-store" content="{{ route('admin.cms.media.store') }}">
    @endauth
    <title>@yield('title', 'Admin') — Xpert Logistics CMS</title>
    @include('partials.meta-admin')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-xpert-slate font-sans text-xpert-ink antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:pl-72">
        @include('admin.partials.sidebar')

        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/40 lg:hidden"
        ></div>

        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-4 sm:px-6 backdrop-blur">
            <div class="flex items-center gap-3">
                <button type="button" class="lg:hidden rounded-lg p-2 text-xpert-violet ring-1 ring-slate-200" @click="sidebarOpen = !sidebarOpen">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">@yield('eyebrow', 'Admin')</p>
                    <h1 class="text-base sm:text-lg font-extrabold text-xpert-ink leading-tight">@yield('heading', 'Dashboard')</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-bold text-xpert-ink">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-xpert-violet px-3 py-2 text-xs font-bold text-white hover:bg-xpert-plum transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @include('admin.partials.media-library')

    @livewireScripts
</body>
</html>
