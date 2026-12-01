<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - EcoPoin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-100 text-slate-800 min-h-screen flex">

    @php
        $pendingSubmissionsBadge = \App\Models\WasteSubmission::where('status', 'pending')->count();
        $pendingRedemptionsBadge = \App\Models\PointRedemption::where('status', 'pending')->count();
    @endphp

    <!-- Sidebar Kiri (Desktop) -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-pink-50 border-r border-pink-200 z-30">
        <div class="flex items-center space-x-2.5 h-16 px-6 border-b border-pink-200">
            <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </div>
            <div>
                <span class="font-bold text-base text-emerald-700 block leading-tight">EcoPoin</span>
                <span class="text-[11px] font-medium text-slate-500">Panel Administrator</span>
            </div>
        </div>

        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.submissions') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.submissions*') ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Verifikasi Limbah</span>
                </span>
                @if($pendingSubmissionsBadge > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.submissions*') ? 'bg-white text-emerald-700' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $pendingSubmissionsBadge }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.redemptions') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.redemptions*') ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Penukaran Poin</span>
                </span>
                @if($pendingRedemptionsBadge > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.redemptions*') ? 'bg-white text-emerald-700' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $pendingRedemptionsBadge }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.users') }}"
               class="flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users*') ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Manajemen Peserta</span>
            </a>
        </nav>

        <div class="p-4 border-t border-pink-200 bg-pink-100/70">
            <div class="flex items-center justify-between">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-emerald-600 font-medium">Administrator</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 border border-pink-200 bg-white text-xs font-medium rounded-lg text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-pink-50 border-b border-pink-200 sticky top-0 z-30">
            <div class="px-4 h-14 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <span class="font-bold text-emerald-700">EcoPoin Admin</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1 border border-pink-200 bg-white text-xs rounded-lg text-slate-700">Keluar</button>
                </form>
            </div>
            <div class="border-t border-pink-200 px-4 py-2 bg-pink-100/70 flex items-center justify-between text-xs font-medium overflow-x-auto space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
                <a href="{{ route('admin.submissions') }}" class="{{ request()->routeIs('admin.submissions*') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Verifikasi ({{ $pendingSubmissionsBadge }})</a>
                <a href="{{ route('admin.redemptions') }}" class="{{ request()->routeIs('admin.redemptions*') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Penukaran ({{ $pendingRedemptionsBadge }})</a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Peserta</a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
