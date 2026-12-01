@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<div class="bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-emerald-50 border border-white/20 mb-4">
                    Program Daur Ulang &amp; Insentif Poin
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight mb-4">
                    Ubah Limbah Botol &amp; Kaleng Jadi Saldo Rupiah
                </h1>
                <p class="text-emerald-50 text-base sm:text-lg mb-8 leading-relaxed">
                    Setorkan sampah botol dan kaleng Anda, dapatkan penilaian grade transparan dari Admin, kumpulkan poin, dan cairkan langsung ke Tunai, Transfer Bank, atau E-Wallet.
                </p>
                <div class="flex flex-wrap gap-3">
                    @auth
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('peserta.dashboard') }}"
                           class="px-6 py-3 rounded-xl bg-white text-emerald-700 font-semibold text-sm hover:bg-emerald-50 transition shadow-sm">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-xl bg-white text-emerald-700 font-semibold text-sm hover:bg-emerald-50 transition shadow-sm">
                            Daftar Sebagai Peserta
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-xl bg-emerald-800/50 border border-white/30 text-white font-semibold text-sm hover:bg-emerald-800/70 transition">
                            Masuk ke Akun
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 backdrop-blur-xs border border-white/20 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-emerald-100 font-medium">Setoran Terverifikasi</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($totalApprovedSubmissions) }}</p>
                    <p class="text-xs text-emerald-100 mt-1">Transaksi disetujui</p>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/20 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-emerald-100 font-medium">Total Poin Dibagikan</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($totalPointsDistributed) }}</p>
                    <p class="text-xs text-emerald-100 mt-1">Poin aktif peserta</p>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/20 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-emerald-100 font-medium">Limbah Terkumpul</p>
                    <p class="text-xl font-bold mt-2">{{ number_format($totalBotolCollected) }} <span class="text-sm font-normal">Botol</span></p>
                    <p class="text-sm font-semibold text-emerald-100">{{ number_format($totalKalengGramsCollected) }} gram Kaleng</p>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/20 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-emerald-100 font-medium">Dana Dicairkan</p>
                    <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalIdrDistributed, 0, ',', '.') }}</p>
                    <p class="text-xs text-emerald-100 mt-1">10 Poin = Rp 1.000</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Ketentuan Nilai Tukar Limbah &amp; Poin</h2>
        <p class="text-slate-600 text-sm mt-2">Perhitungan poin otomatis dan transparan berdasarkan kategori dan grade kualitas yang diverifikasi oleh Admin.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
        <!-- Kategori Botol -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Kategori 1</span>
                    <h3 class="text-xl font-bold text-slate-900">Botol (Satuan Pcs)</h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Per 1 Botol</span>
            </div>
            <p class="text-sm text-slate-600 mb-4">Rumus: <code class="bg-slate-100 px-1.5 py-0.5 rounded text-emerald-700 font-mono text-xs">jumlah_botol × poin_grade</code></p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 rounded-l-lg">Grade</th>
                            <th class="px-4 py-2.5">Kualitas</th>
                            <th class="px-4 py-2.5 rounded-r-lg text-right">Poin / Botol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($gradePoints as $code => $pt)
                        <tr>
                            <td class="px-4 py-2.5 font-bold text-emerald-700">Grade {{ $code }}</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $gradeLabels[$code] }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold text-slate-900">{{ $pt }} Poin</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kategori Kaleng -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Kategori 2</span>
                    <h3 class="text-xl font-bold text-slate-900">Kaleng (Satuan Berat)</h3>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Per 500 Gram</span>
            </div>
            <p class="text-sm text-slate-600 mb-4">Rumus: <code class="bg-slate-100 px-1.5 py-0.5 rounded text-emerald-700 font-mono text-xs">floor(berat_gram / 500) × poin_grade</code></p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2.5 rounded-l-lg">Grade</th>
                            <th class="px-4 py-2.5">Kualitas</th>
                            <th class="px-4 py-2.5 rounded-r-lg text-right">Poin / 500g</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($gradePoints as $code => $pt)
                        <tr>
                            <td class="px-4 py-2.5 font-bold text-emerald-700">Grade {{ $code }}</td>
                            <td class="px-4 py-2.5 text-slate-700">{{ $gradeLabels[$code] }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold text-slate-900">{{ $pt }} Poin</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Banner Nilai Tukar Poin -->
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-lg sm:text-xl font-bold text-emerald-900">Konversi Poin ke Rupiah</h3>
            <p class="text-sm text-emerald-800 mt-1">
                Setiap <strong>10 Poin = Rp 1.000</strong> (minimal penukaran 10 Poin, kelipatan 10). Bisa dicairkan via Tunai, Transfer Bank, atau E-Wallet (DANA, GoPay, OVO, ShopeePay).
            </p>
        </div>
        <div class="shrink-0 bg-white px-6 py-4 rounded-xl border border-emerald-200 text-center">
            <span class="text-xs text-slate-500 block">Nilai Tukar Tetap</span>
            <span class="text-2xl font-bold text-emerald-600">10 Poin = Rp 1.000</span>
        </div>
    </div>
</div>
@endsection
