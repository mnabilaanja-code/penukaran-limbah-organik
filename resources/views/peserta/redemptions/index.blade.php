@extends('layouts.peserta')

@section('title', 'Penukaran Poin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Penukaran Poin ke Rupiah</h1>
        <p class="text-sm text-slate-500">Tukarkan poin Anda menjadi Rupiah (minimal 10 Poin, kelipatan 10). Nilai tukar: 10 Poin = Rp 1.000.</p>
    </div>

    <!-- Form Penukaran Poin (Bagian Atas) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-6 text-white shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">Saldo Poin Tersedia</p>
                <p class="text-4xl font-bold mt-2">{{ number_format($totalPoints) }} <span class="text-base font-normal text-emerald-100">Poin</span></p>
                <p class="text-sm text-emerald-50 mt-2">Setara <strong>Rp {{ number_format($estimatedIdr, 0, ',', '.') }}</strong></p>
            </div>
            <div class="mt-6 pt-4 border-t border-white/20 text-xs text-emerald-50 space-y-1">
                <p>&bull; Minimal penukaran: <strong>10 Poin</strong> (Rp 1.000)</p>
                <p>&bull; Kelipatan penukaran: <strong>10 Poin</strong></p>
                <p>&bull; Saldo langsung terpotong saat pengajuan dikirim dan akan dikembalikan otomatis jika ditolak Admin.</p>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Form Pengajuan Pencairan Poin</h2>

            <form action="{{ route('peserta.redemptions.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="points_used" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Poin (minimal 10, kelipatan 10)</label>
                        <input type="number" id="points_used" name="points_used" min="10" step="10"
                               max="{{ max(10, $totalPoints) }}"
                               value="{{ old('points_used', $totalPoints >= 10 ? 10 : '') }}" required
                               placeholder="Contoh: 10, 20, 50..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Nominal Rupiah</label>
                        <div class="px-3.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm" id="idrPreview">
                            Rp 1.000
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-slate-700 mb-1">Metode Pencairan</label>
                        <select id="payment_method" name="payment_method" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @foreach(['Tunai', 'Transfer Bank', 'DANA', 'GoPay', 'OVO', 'ShopeePay'] as $method)
                                <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="account_info" class="block text-sm font-medium text-slate-700 mb-1">
                            Nomor Rekening / HP <span id="accountOptionalLabel" class="text-slate-400 font-normal hidden">(opsional untuk Tunai)</span>
                        </label>
                        <input type="text" id="account_info" name="account_info" value="{{ old('account_info') }}"
                               placeholder="Contoh: 081234567890 a.n. Budi"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            @if($totalPoints < 10) disabled @endif
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold transition shadow-xs {{ $totalPoints >= 10 ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-slate-200 text-slate-500 cursor-not-allowed' }}">
                        {{ $totalPoints >= 10 ? 'Ajukan Penukaran Poin' : 'Poin Belum Mencukupi (Min. 10 Poin)' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat Status Penukaran Poin (Bagian Bawah) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-bold text-slate-900">Riwayat Penukaran Poin</h2>
            <div class="flex flex-wrap gap-2">
                @foreach([null => 'Semua', 'pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $key => $label)
                    <a href="{{ route('peserta.redemptions', $key ? ['status' => $key] : []) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === $key ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Poin Ditukar</th>
                        <th class="px-5 py-3.5">Nominal Rupiah</th>
                        <th class="px-5 py-3.5">Metode &amp; Tujuan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Catatan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($redemptions as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ number_format($item->points_used) }} Poin</td>
                        <td class="px-5 py-3.5 font-bold text-emerald-700">Rp {{ number_format($item->amount_idr, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-800 block">{{ $item->payment_method }}</span>
                            <span class="text-xs text-slate-500">{{ $item->account_info ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            @include('partials.status-badge', ['status' => $item->status])
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $item->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada riwayat penukaran poin.</td>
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pointsInput = document.getElementById('points_used');
    const idrPreview = document.getElementById('idrPreview');
    const paymentMethod = document.getElementById('payment_method');
    const accountInput = document.getElementById('account_info');
    const accountOptionalLabel = document.getElementById('accountOptionalLabel');

    function updateIdrPreview() {
        const pts = Math.max(0, parseInt(pointsInput.value || '0', 10));
        const idr = pts * 100;
        idrPreview.textContent = 'Rp ' + idr.toLocaleString('id-ID');
    }

    function updateAccountRequirement() {
        const isTunai = paymentMethod.value === 'Tunai';
        accountInput.required = !isTunai;
        if (isTunai) {
            accountOptionalLabel.classList.remove('hidden');
        } else {
            accountOptionalLabel.classList.add('hidden');
        }
    }

    pointsInput.addEventListener('input', updateIdrPreview);
    paymentMethod.addEventListener('change', updateAccountRequirement);

    updateIdrPreview();
    updateAccountRequirement();
});
</script>
@endpush
