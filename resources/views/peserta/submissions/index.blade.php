@extends('layouts.peserta')

@section('title', 'Riwayat Setoran Limbah')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Setoran Limbah</h1>
            <p class="text-sm text-slate-500">Daftar seluruh pengajuan setoran limbah beserta grade dan poin yang didapat.</p>
        </div>
        <a href="{{ route('peserta.submissions.create') }}"
           class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-xs">
            + Setor Limbah Baru
        </a>
    </div>

    <!-- Filter Status -->
    <div class="flex flex-wrap gap-2">
        @foreach([null => 'Semua', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('peserta.submissions', $key ? ['status' => $key] : []) }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Jumlah / Berat</th>
                        <th class="px-5 py-3.5">Grade Admin</th>
                        <th class="px-5 py-3.5">Poin Didapat</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                            {{ $submission->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800 capitalize">
                            {{ $submission->category }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">
                            @if($submission->category === 'botol')
                                {{ number_format($submission->quantity) }} pcs
                            @else
                                {{ number_format($submission->weight_grams) }} gram
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($submission->grade)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Grade {{ $submission->grade }}
                                </span>
                            @else
                                <span class="text-slate-400 text-xs">Menunggu penilaian</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-bold {{ $submission->status === 'approved' ? 'text-emerald-700' : 'text-slate-400' }}">
                            {{ $submission->status === 'approved' ? '+'.number_format($submission->points_earned).' Poin' : '0 Poin' }}
                        </td>
                        <td class="px-5 py-3.5">
                            @include('partials.status-badge', ['status' => $submission->status])
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs">
                            @if($submission->admin_notes)
                                <p class="font-medium text-slate-800">Admin: {{ $submission->admin_notes }}</p>
                            @endif
                            @if($submission->notes)
                                <p class="text-slate-500">Peserta: {{ $submission->notes }}</p>
                            @endif
                            @if(!$submission->admin_notes && !$submission->notes)
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                            Belum ada data setoran limbah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($submissions->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
