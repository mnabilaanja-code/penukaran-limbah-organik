@extends('layouts.admin')

@section('title', 'Kelola Penukaran Poin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kelola Penukaran Poin</h1>
            <p class="text-sm text-slate-500">Proses pencairan poin peserta. Jika ditolak, poin akan otomatis dikembalikan ke saldo peserta.</p>
        </div>

        <form method="GET" action="{{ route('admin.redemptions') }}" class="flex gap-2">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / email peserta..."
                   class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2">
        @php
            $tabs = [
                null => ['label' => 'Semua', 'count' => $statusCounts['all']],
                'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending']],
                'completed' => ['label' => 'Completed', 'count' => $statusCounts['completed']],
                'rejected' => ['label' => 'Rejected', 'count' => $statusCounts['rejected']],
            ];
        @endphp
        @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.redemptions', array_filter(['status' => $key, 'search' => $search])) }}"
               class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === $key ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">ID &amp; Tanggal</th>
                        <th class="px-5 py-3.5">Peserta</th>
                        <th class="px-5 py-3.5">Poin</th>
                        <th class="px-5 py-3.5">Nominal Rupiah</th>
                        <th class="px-5 py-3.5">Metode &amp; Rekening</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($redemptions as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="font-semibold text-slate-800 block">#{{ $item->id }}</span>
                            <span class="text-xs text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-900 block">{{ $item->user->name }}</span>
                            <span class="text-xs text-slate-500">{{ $item->user->email }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ number_format($item->points_used) }} Poin</td>
                        <td class="px-5 py-3.5 font-bold text-emerald-700">Rp {{ number_format($item->amount_idr, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-800 block">{{ $item->payment_method }}</span>
                            <span class="text-xs text-slate-500">{{ $item->account_info ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            @include('partials.status-badge', ['status' => $item->status])
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if($item->status === 'pending')
                                <div class="inline-flex items-center space-x-2">
                                    <button type="button"
                                            onclick="openRedemptionModal('complete', {{ Js::from([
                                                'id' => $item->id,
                                                'user_name' => $item->user->name,
                                                'amount_idr' => number_format($item->amount_idr, 0, ',', '.'),
                                                'points_used' => $item->points_used,
                                                'payment_method' => $item->payment_method,
                                                'account_info' => $item->account_info,
                                                'url' => route('admin.redemptions.complete', $item),
                                            ]) }})"
                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                        Selesaikan Transfer
                                    </button>
                                    <button type="button"
                                            onclick="openRedemptionModal('reject', {{ Js::from([
                                                'id' => $item->id,
                                                'user_name' => $item->user->name,
                                                'amount_idr' => number_format($item->amount_idr, 0, ',', '.'),
                                                'points_used' => $item->points_used,
                                                'payment_method' => $item->payment_method,
                                                'account_info' => $item->account_info,
                                                'url' => route('admin.redemptions.reject', $item),
                                            ]) }})"
                                            class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                        Tolak
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-slate-500 block">{{ $item->notes ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-400">Tidak ada data penukaran poin.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($redemptions->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $redemptions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Proses Penukaran -->
<div id="redemptionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900" id="redemptionModalTitle">Proses Penukaran</h3>
            <button type="button" onclick="closeRedemptionModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form id="redemptionForm" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm space-y-1">
                <p><span class="text-slate-500">Peserta:</span> <strong id="rmUserName">-</strong></p>
                <p><span class="text-slate-500">Poin / Nominal:</span> <strong id="rmAmount">-</strong></p>
                <p><span class="text-slate-500">Tujuan:</span> <strong id="rmTarget">-</strong></p>
            </div>

            <div id="rmAlertBox" class="p-3 rounded-xl text-xs"></div>

            <div>
                <label for="rmNotes" class="block text-sm font-medium text-slate-700 mb-1" id="rmNotesLabel">Catatan Admin</label>
                <textarea id="rmNotes" name="notes" rows="3"
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeRedemptionModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="rmSubmitBtn" class="px-5 py-2 rounded-xl text-white text-sm font-semibold transition">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openRedemptionModal(action, data) {
    const form = document.getElementById('redemptionForm');
    const title = document.getElementById('redemptionModalTitle');
    const alertBox = document.getElementById('rmAlertBox');
    const notes = document.getElementById('rmNotes');
    const notesLabel = document.getElementById('rmNotesLabel');
    const submitBtn = document.getElementById('rmSubmitBtn');

    form.action = data.url;
    document.getElementById('rmUserName').textContent = data.user_name;
    document.getElementById('rmAmount').textContent = `${data.points_used} Poin (Rp ${data.amount_idr})`;
    document.getElementById('rmTarget').textContent = `${data.payment_method} - ${data.account_info || '-'}`;
    notes.value = '';

    if (action === 'complete') {
        title.textContent = `Selesaikan Transfer #${data.id}`;
        alertBox.className = 'p-3 rounded-xl text-xs bg-emerald-50 text-emerald-800 border border-emerald-200';
        alertBox.textContent = 'Status akan diubah menjadi Completed. Saldo poin peserta tetap terpotong.';
        notesLabel.textContent = 'Catatan / Referensi Transfer (opsional)';
        notes.required = false;
        notes.placeholder = 'Contoh: Transfer berhasil ref #123456';
        submitBtn.className = 'px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition';
        submitBtn.textContent = 'Selesaikan Transfer';
    } else {
        title.textContent = `Tolak Penukaran #${data.id}`;
        alertBox.className = 'p-3 rounded-xl text-xs bg-red-50 text-red-800 border border-red-200';
        alertBox.textContent = `Status akan diubah menjadi Rejected dan ${data.points_used} poin akan otomatis dikembalikan ke saldo peserta.`;
        notesLabel.textContent = 'Alasan Penolakan (wajib diisi)';
        notes.required = true;
        notes.placeholder = 'Contoh: Nomor rekening tidak valid atau atas nama tidak sesuai.';
        submitBtn.className = 'px-5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition';
        submitBtn.textContent = 'Tolak & Kembalikan Poin';
    }

    const modal = document.getElementById('redemptionModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeRedemptionModal() {
    const modal = document.getElementById('redemptionModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('redemptionModal').addEventListener('click', function (e) {
        if (e.target === this) closeRedemptionModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRedemptionModal();
    });
});
</script>
@endpush
