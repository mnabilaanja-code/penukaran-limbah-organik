@extends('layouts.peserta')

@section('title', 'Dashboard Peserta')

@section('content')
<div class="space-y-6">
    <!-- Header & Aksi Cepat -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-slate-500">Pantau poin aktif, riwayat setoran limbah, dan penukaran poin Anda.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('peserta.submissions.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-xs">
                + Setor Limbah
            </a>
            <a href="{{ route('peserta.redemptions') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-white border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-sm font-semibold transition">
                Tukar Poin
            </a>
        </div>
    </div>

    <!-- Kartu Saldo & Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-sm">
            <p class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">Total Poin Aktif</p>
            <p class="text-4xl font-bold mt-2">{{ number_format($totalPoints) }} <span class="text-base font-normal text-emerald-100">Poin</span></p>
            <p class="text-sm text-emerald-50 mt-2">
                Estimasi nilai: <strong>Rp {{ number_format($estimatedIdr, 0, ',', '.') }}</strong>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total Limbah Disetor (Approved)</p>
            <div class="mt-3 space-y-1.5">
                <p class="text-xl font-bold text-slate-900">{{ number_format($totalBotolApproved) }} <span class="text-sm font-normal text-slate-500">Botol (pcs)</span></p>
                <p class="text-xl font-bold text-slate-900">{{ number_format($totalKalengApproved) }} <span class="text-sm font-normal text-slate-500">gram Kaleng</span></p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Status Transaksi &amp; Pencairan</p>
            <div class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">Setoran Pending:</span>
                    <span class="font-semibold text-yellow-700">{{ $pendingSubmissionsCount }} transaksi</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Penukaran Pending:</span>
                    <span class="font-semibold text-yellow-700">{{ $pendingRedemptionsCount }} pengajuan</span>
                </div>
                <div class="flex justify-between border-t border-slate-100 pt-2">
                    <span class="text-slate-600">Total Dana Cair:</span>
                    <span class="font-bold text-emerald-700">Rp {{ number_format($totalIdrCompleted, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Ringkasan: 5 Aktivitas Terakhir -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 5 Setoran Terakhir -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">5 Setoran Limbah Terakhir</h2>
                <a href="{{ route('peserta.submissions') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Jumlah/Berat</th>
                            <th class="px-4 py-3">Poin</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentSubmissions as $item)
                        <tr>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800 capitalize">{{ $item->category }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                @if($item->category === 'botol')
                                    {{ number_format($item->quantity) }} pcs
                                @else
                                    {{ number_format($item->weight_grams) }} gram
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-emerald-700">
                                {{ $item->status === 'approved' ? '+'.$item->points_earned : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @include('partials.status-badge', ['status' => $item->status])
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada setoran limbah.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5 Penukaran Poin Terakhir -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">5 Penukaran Poin Terakhir</h2>
                <a href="{{ route('peserta.redemptions') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Poin</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentRedemptions as $redemption)
                        <tr>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $redemption->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ number_format($redemption->points_used) }}</td>
                            <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($redemption->amount_idr, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $redemption->payment_method }}</td>
                            <td class="px-4 py-3">
                                @include('partials.status-badge', ['status' => $redemption->status])
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada pengajuan penukaran poin.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
