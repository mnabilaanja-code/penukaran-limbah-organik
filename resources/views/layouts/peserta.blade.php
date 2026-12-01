<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Peserta') - EcoPoin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar Atas Sederhana (Peserta) -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('peserta.dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                        <span class="font-bold text-lg text-emerald-700 tracking-tight">EcoPoin</span>
                    </a>

                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('peserta.dashboard') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('peserta.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-emerald-700' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('peserta.submissions.create') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('peserta.submissions.create') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-emerald-700' }}">
                            + Setor Limbah
                        </a>
                        <a href="{{ route('peserta.submissions') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('peserta.submissions') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-emerald-700' }}">
                            Riwayat Setoran
                        </a>
                        <a href="{{ route('peserta.redemptions') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('peserta.redemptions*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-emerald-700' }}">
                            Penukaran Poin
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="hidden sm:flex items-center bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full text-xs font-semibold text-emerald-700">
                        <span>{{ number_format(Auth::user()->total_points) }} Poin</span>
                    </div>

                    <div class="text-right hidden sm:block">
                        <span class="text-sm font-semibold text-slate-800 block leading-tight">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-slate-500">Peserta</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 border border-slate-200 text-xs font-medium rounded-lg text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden border-t border-slate-200 bg-slate-50 px-4 py-2 flex items-center justify-between text-xs font-medium">
            <a href="{{ route('peserta.dashboard') }}" class="{{ request()->routeIs('peserta.dashboard') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('peserta.submissions.create') }}" class="text-emerald-600 font-semibold">+ Setor</a>
            <a href="{{ route('peserta.submissions') }}" class="{{ request()->routeIs('peserta.submissions') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Setoran</a>
            <a href="{{ route('peserta.redemptions') }}" class="{{ request()->routeIs('peserta.redemptions*') ? 'text-emerald-700 font-semibold' : 'text-slate-600' }}">Tukar Poin</a>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            Sistem Pengelolaan Limbah & Penukaran Poin &copy; {{ date('Y') }}
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
