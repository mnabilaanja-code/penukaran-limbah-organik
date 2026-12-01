@extends('layouts.admin')

@section('title', 'Verifikasi Limbah')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi &amp; Penilaian Limbah</h1>
            <p class="text-sm text-slate-500">Periksa setoran peserta, tetapkan Grade (A-D), koreksi jumlah/berat aktual, dan setujui atau tolak.</p>
        </div>

        <form method="GET" action="{{ route('admin.submissions') }}" class="flex gap-2">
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

    <!-- Tab Filter Status -->
    <div class="flex flex-wrap gap-2">
        @php
            $tabs = [
                null => ['label' => 'Semua', 'count' => $statusCounts['all']],
                'pending' => ['label' => 'Pending', 'count' => $statusCounts['pending']],
                'approved' => ['label' => 'Approved', 'count' => $statusCounts['approved']],
                'rejected' => ['label' => 'Rejected', 'count' => $statusCounts['rejected']],
            ];
        @endphp
        @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.submissions', array_filter(['status' => $key, 'search' => $search])) }}"
               class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === $key ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Tabel Setoran -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">ID &amp; Tanggal</th>
                        <th class="px-5 py-3.5">Peserta</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Jumlah / Berat</th>
                        <th class="px-5 py-3.5">Grade</th>
                        <th class="px-5 py-3.5">Poin</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="font-semibold text-slate-800 block">#{{ $item->id }}</span>
                            <span class="text-xs text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-900 block">{{ $item->user->name }}</span>
                            <span class="text-xs text-slate-500">{{ $item->user->email }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-semibold capitalize text-slate-800">{{ $item->category }}</td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ $item->category === 'botol' ? number_format($item->quantity).' pcs' : number_format($item->weight_grams).' gram' }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($item->grade)
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Grade {{ $item->grade }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-bold {{ $item->status === 'approved' ? 'text-emerald-700' : 'text-slate-400' }}">
                            {{ $item->status === 'approved' ? '+'.number_format($item->points_earned) : '0' }}
                        </td>
                        <td class="px-5 py-3.5">
                            @include('partials.status-badge', ['status' => $item->status])
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if($item->status === 'pending')
                                <button type="button"
                                        onclick="openVerifyModal({{ Js::from([
                                            'id' => $item->id,
                                            'user_name' => $item->user->name,
                                            'category' => $item->category,
                                            'quantity' => $item->quantity,
                                            'weight_grams' => $item->weight_grams,
                                            'notes' => $item->notes,
                                            'approve_url' => route('admin.submissions.approve', $item),
                                            'reject_url' => route('admin.submissions.reject', $item),
                                        ]) }})"
                                        class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                    Verifikasi
                                </button>
                            @else
                                <span class="text-xs text-slate-400">
                                    {{ $item->verifier ? 'Oleh '.$item->verifier->name : 'Selesai' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-400">Tidak ada data setoran limbah.</td>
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

<!-- Modal Verifikasi & Penilaian Limbah -->
<div id="verifyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900" id="verifyModalTitle">Verifikasi Setoran</h3>
            <button type="button" onclick="closeVerifyModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <div class="p-6 space-y-5">
            <!-- Info Input Peserta -->
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 text-sm space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500">Peserta:</span>
                    <span class="font-semibold text-slate-900" id="modalUserName">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kategori:</span>
                    <span class="font-semibold text-emerald-700 uppercase" id="modalCategory">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Catatan Peserta:</span>
                    <span class="text-slate-700 text-right" id="modalPesertaNotes">-</span>
                </div>
            </div>

            <!-- Form Approve -->
            <form id="approveForm" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="modalGrade" class="block text-sm font-medium text-slate-700 mb-1">Tetapkan Grade Kualitas</label>
                    <select id="modalGrade" name="grade" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($gradePoints as $code => $pts)
                            <option value="{{ $code }}">Grade {{ $code }} ({{ $gradeLabels[$code] }}) - {{ $pts }} Poin</option>
                        @endforeach
                    </select>
                </div>

                <div id="modalBotolWrap">
                    <label for="modalQuantity" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Botol Aktual (pcs)</label>
                    <input type="number" id="modalQuantity" name="quantity" min="1" step="1"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div id="modalKalengWrap" class="hidden">
                    <label for="modalWeightGrams" class="block text-sm font-medium text-slate-700 mb-1">Berat Kaleng Aktual (gram)</label>
                    <input type="number" id="modalWeightGrams" name="weight_grams" min="1" step="1"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <p class="text-xs text-slate-500 mt-1">1 Unit penilaian = 500 gram (pembulatan ke bawah).</p>
                </div>

                <!-- Preview Poin Otomatis -->
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Preview Poin Didapat</span>
                    <span class="text-2xl font-bold text-emerald-700" id="modalPointsPreview">0 Poin</span>
                </div>

                <div>
                    <label for="modalAdminNotes" class="block text-sm font-medium text-slate-700 mb-1">Catatan Admin <span class="text-slate-400 font-normal">(opsional saat setuju, wajib jika ditolak)</span></label>
                    <textarea id="modalAdminNotes" name="admin_notes" rows="2" placeholder="Catatan hasil pemeriksaan fisik limbah..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    <p id="modalAdminNotesError" class="hidden text-xs text-red-600 mt-1 font-medium">
                        Silakan isi Catatan Admin sebagai alasan penolakan setoran.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-200">
                    <button type="button" onclick="submitReject()"
                            class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                        Tolak (Reject)
                    </button>

                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="closeVerifyModal()"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                            Setujui (Approve)
                        </button>
                    </div>
                </div>
            </form>

            <!-- Hidden Reject Form -->
            <form id="rejectForm" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="admin_notes" id="rejectAdminNotesInput">
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const gradePointsMap = @json($gradePoints);
let currentCategory = 'botol';
let currentRejectUrl = '';

function openVerifyModal(data) {
    currentCategory = data.category;
    currentRejectUrl = data.reject_url;

    document.getElementById('verifyModalTitle').textContent = `Verifikasi Setoran #${data.id}`;
    document.getElementById('modalUserName').textContent = data.user_name;
    document.getElementById('modalCategory').textContent = data.category;
    document.getElementById('modalPesertaNotes').textContent = data.notes || '-';

    const approveForm = document.getElementById('approveForm');
    approveForm.action = data.approve_url;

    const botolWrap = document.getElementById('modalBotolWrap');
    const kalengWrap = document.getElementById('modalKalengWrap');
    const qtyInput = document.getElementById('modalQuantity');
    const weightInput = document.getElementById('modalWeightGrams');

    if (data.category === 'botol') {
        botolWrap.classList.remove('hidden');
        kalengWrap.classList.add('hidden');
        qtyInput.disabled = false;
        qtyInput.required = true;
        qtyInput.value = data.quantity || 1;
        weightInput.disabled = true;
        weightInput.required = false;
    } else {
        botolWrap.classList.add('hidden');
        kalengWrap.classList.remove('hidden');
        qtyInput.disabled = true;
        qtyInput.required = false;
        weightInput.disabled = false;
        weightInput.required = true;
        weightInput.value = data.weight_grams || 500;
    }

    document.getElementById('modalGrade').value = 'A';
    const noteEl = document.getElementById('modalAdminNotes');
    noteEl.value = '';
    noteEl.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
    document.getElementById('modalAdminNotesError').classList.add('hidden');
    updatePointsPreview();

    const modal = document.getElementById('verifyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeVerifyModal() {
    const modal = document.getElementById('verifyModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function updatePointsPreview() {
    const grade = document.getElementById('modalGrade').value;
    const multiplier = gradePointsMap[grade] || 0;
    let points = 0;

    if (currentCategory === 'botol') {
        const qty = Math.max(0, parseInt(document.getElementById('modalQuantity').value || '0', 10));
        points = qty * multiplier;
    } else {
        const grams = Math.max(0, parseInt(document.getElementById('modalWeightGrams').value || '0', 10));
        points = Math.floor(grams / 500) * multiplier;
    }

    document.getElementById('modalPointsPreview').textContent = `${points.toLocaleString('id-ID')} Poin`;
}

function submitReject() {
    const noteEl = document.getElementById('modalAdminNotes');
    const errorEl = document.getElementById('modalAdminNotesError');
    const reason = noteEl.value.trim();

    if (!reason) {
        noteEl.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        errorEl.classList.remove('hidden');
        noteEl.focus();
        return;
    }

    noteEl.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
    errorEl.classList.add('hidden');

    const rejectForm = document.getElementById('rejectForm');
    rejectForm.action = currentRejectUrl;
    document.getElementById('rejectAdminNotesInput').value = reason;
    rejectForm.submit();
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('modalGrade').addEventListener('change', updatePointsPreview);
    document.getElementById('modalQuantity').addEventListener('input', updatePointsPreview);
    document.getElementById('modalWeightGrams').addEventListener('input', updatePointsPreview);
    document.getElementById('modalAdminNotes').addEventListener('input', function () {
        if (this.value.trim()) {
            this.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
            document.getElementById('modalAdminNotesError').classList.add('hidden');
        }
    });
    document.getElementById('verifyModal').addEventListener('click', function (e) {
        if (e.target === this) closeVerifyModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeVerifyModal();
    });
});
</script>
@endpush
