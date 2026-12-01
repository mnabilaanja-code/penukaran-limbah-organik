@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Administrator</h1>
        <p class="text-sm text-slate-500">Ringkasan operasional pengelolaan limbah, verifikasi setoran, dan penukaran poin peserta.</p>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Peserta</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalPeserta) }}</p>
            <p class="text-xs text-emerald-600 mt-1 font-medium">Total poin beredar: {{ number_format($totalCirculatingPoints) }} Poin</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Setoran Perlu Verifikasi</p>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ number_format($pendingSubmissionsCount) }}</p>
            <a href="{{ route('admin.submissions', ['status' => 'pending']) }}" class="text-xs text-emerald-600 hover:underline mt-1 inline-block font-medium">
                Proses setoran &rarr;
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penukaran Perlu Diproses</p>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ number_format($pendingRedemptionsCount) }}</p>
            <a href="{{ route('admin.redemptions', ['status' => 'pending']) }}" class="text-xs text-emerald-600 hover:underline mt-1 inline-block font-medium">
                Proses pencairan &rarr;
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Limbah Terkumpul</p>
            <p class="text-lg font-bold text-emerald-700 mt-2">{{ number_format($totalBotolCollected) }} Botol</p>
            <p class="text-sm font-semibold text-slate-700">{{ number_format($totalKalengGramsCollected) }} gram Kaleng</p>
        </div>
    </div>

    <!-- Antrian Verifikasi & Pencairan Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Setoran Limbah Pending</h2>
                <a href="{{ route('admin.submissions', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Kelola Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Peserta</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Estimasi</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pendingSubmissions as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->user->name }}</td>
                            <td class="px-4 py-3 capitalize text-slate-700">{{ $item->category }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                {{ $item->category === 'botol' ? number_format($item->quantity).' pcs' : number_format($item->weight_grams).' gram' }}
                            </td>
                            <td class="px-4 py-3">
                                @include('partials.status-badge', ['status' => $item->status])
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400">Tidak ada setoran pending.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Penukaran Poin Pending</h2>
                <a href="{{ route('admin.redemptions', ['status' => 'pending']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Kelola Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Peserta</th>
                            <th class="px-4 py-3">Poin</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pendingRedemptions as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->user->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ number_format($item->points_used) }}</td>
                            <td class="px-4 py-3 font-semibold text-emerald-700">Rp {{ number_format($item->amount_idr, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->payment_method }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400">Tidak ada penukaran pending.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
