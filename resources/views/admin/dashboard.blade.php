@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Minimalist Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ringkasan Dashboard</h1>
            <p class="text-xs text-slate-600 mt-0.5">Statistik operasional, tren aktivitas 7 hari, dan antrian verifikasi.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.submissions', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl bg-white/90 border border-pink-200 text-xs font-semibold text-slate-700 hover:bg-white transition">
                Verifikasi ({{ $pendingSubmissionsCount }})
            </a>
            <a href="{{ route('admin.redemptions', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white transition shadow-xs">
                Pencairan ({{ $pendingRedemptionsCount }})
            </a>
        </div>
    </div>

    <!-- 4 Kartu Statistik Minimalis & Ringkas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white/95 rounded-xl border border-pink-200/80 p-3.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-slate-500">Total Peserta</span>
                <span class="w-7 h-7 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-xl font-bold text-slate-900 mt-1 leading-tight">{{ number_format($totalPeserta) }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ number_format($totalCirculatingPoints) }} poin beredar</p>
        </div>

        <div class="bg-white/95 rounded-xl border border-pink-200/80 p-3.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-slate-500">Setoran Pending</span>
                <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-xl font-bold text-slate-900 mt-1 leading-tight">{{ number_format($pendingSubmissionsCount) }}</p>
            <a href="{{ route('admin.submissions', ['status' => 'pending']) }}" class="text-[11px] text-emerald-600 hover:underline mt-0.5 inline-block font-medium">
                Periksa setoran &rarr;
            </a>
        </div>

        <div class="bg-white/95 rounded-xl border border-pink-200/80 p-3.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-slate-500">Penukaran Pending</span>
                <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-xl font-bold text-slate-900 mt-1 leading-tight">{{ number_format($pendingRedemptionsCount) }}</p>
            <a href="{{ route('admin.redemptions', ['status' => 'pending']) }}" class="text-[11px] text-emerald-600 hover:underline mt-0.5 inline-block font-medium">
                Proses pencairan &rarr;
            </a>
        </div>

        <div class="bg-white/95 rounded-xl border border-pink-200/80 p-3.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-slate-500">Limbah Terkumpul</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </span>
            </div>
            <p class="text-lg font-bold text-slate-900 mt-1 leading-tight">{{ number_format($totalBotolCollected) }} <span class="text-[11px] font-medium text-slate-500">Botol</span></p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ number_format($totalKalengGramsCollected) }} gram Kaleng</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
        <!-- Line Chart Tren 7 Hari -->
        <div class="lg:col-span-2 bg-white/95 rounded-xl border border-pink-200/80 p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Tren Aktivitas (7 Hari Terakhir)</h2>
                    <p class="text-[11px] text-slate-500">Perbandingan jumlah setoran limbah dan pengajuan penukaran poin.</p>
                </div>
            </div>
            <div class="relative h-52">
                <canvas id="activityTrendChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart Status & Grade -->
        <div class="bg-white/95 rounded-xl border border-pink-200/80 p-4 flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Status Setoran Limbah</h2>
                <p class="text-[11px] text-slate-500">Proporsi status seluruh pengajuan setoran.</p>
            </div>

            <div class="relative h-40 my-2 flex items-center justify-center">
                <canvas id="submissionStatusChart"></canvas>
            </div>

            <div class="pt-2.5 border-t border-slate-100">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Distribusi Grade (Approved)</p>
                <div class="grid grid-cols-4 gap-1.5 text-center">
                    @foreach($gradeDistribution as $grade => $count)
                        <div class="rounded-lg bg-slate-50 border border-slate-100 py-1">
                            <span class="block text-[10px] font-bold text-slate-500">Grade {{ $grade }}</span>
                            <span class="block text-xs font-bold text-slate-800">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Antrian Terbaru Minimalis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white/95 rounded-xl border border-pink-200/80 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Antrian Setoran Pending</h2>
                <a href="{{ route('admin.submissions', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Peserta</th>
                            <th class="px-4 py-2.5">Kategori</th>
                            <th class="px-4 py-2.5">Estimasi</th>
                            <th class="px-4 py-2.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pendingSubmissions as $item)
                        <tr class="hover:bg-pink-50/40">
                            <td class="px-4 py-2.5 font-medium text-slate-800">{{ $item->user->name }}</td>
                            <td class="px-4 py-2.5 capitalize text-slate-600">{{ $item->category }}</td>
                            <td class="px-4 py-2.5 text-slate-600">
                                {{ $item->category === 'botol' ? number_format($item->quantity).' pcs' : number_format($item->weight_grams).' gram' }}
                            </td>
                            <td class="px-4 py-2.5 text-right">
                                @include('partials.status-badge', ['status' => $item->status])
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-400 text-xs">Tidak ada setoran pending.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white/95 rounded-xl border border-pink-200/80 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Antrian Penukaran Pending</h2>
                <a href="{{ route('admin.redemptions', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50/70 text-[11px] uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Peserta</th>
                            <th class="px-4 py-2.5">Poin</th>
                            <th class="px-4 py-2.5">Nominal</th>
                            <th class="px-4 py-2.5 text-right">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pendingRedemptions as $item)
                        <tr class="hover:bg-pink-50/40">
                            <td class="px-4 py-2.5 font-medium text-slate-800">{{ $item->user->name }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ number_format($item->points_used) }}</td>
                            <td class="px-4 py-2.5 font-semibold text-emerald-700">Rp {{ number_format($item->amount_idr, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 text-right text-slate-600">{{ $item->payment_method }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-400 text-xs">Tidak ada penukaran pending.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Chart === 'undefined') return;

    const trendLabels = @json($chartTrendLabels);
    const trendSubmissions = @json($chartTrendSubmissions);
    const trendRedemptions = @json($chartTrendRedemptions);
    const statusCounts = @json($submissionStatusCounts);

    // 1. Line Chart Tren Aktivitas
    const trendCtx = document.getElementById('activityTrendChart').getContext('2d');
    new window.Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [
                {
                    label: 'Setoran Limbah',
                    data: trendSubmissions,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.10)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                },
                {
                    label: 'Penukaran Poin',
                    data: trendRedemptions,
                    borderColor: '#E11D48',
                    backgroundColor: 'rgba(225, 29, 72, 0.08)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 11 }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 }, color: '#64748B' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0, font: { size: 11 }, color: '#64748B' },
                    grid: { color: '#F1F5F9' }
                }
            }
        }
    });

    // 2. Doughnut Chart Status Setoran
    const statusCtx = document.getElementById('submissionStatusChart').getContext('2d');
    const totalStatus = (statusCounts.pending || 0) + (statusCounts.approved || 0) + (statusCounts.rejected || 0);

    new window.Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                data: totalStatus > 0
                    ? [statusCounts.pending, statusCounts.approved, statusCounts.rejected]
                    : [1, 0, 0],
                backgroundColor: totalStatus > 0
                    ? ['#F59E0B', '#10B981', '#EF4444']
                    : ['#E2E8F0', '#E2E8F0', '#E2E8F0'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    enabled: totalStatus > 0
                }
            }
        }
    });
});
</script>
@endpush
