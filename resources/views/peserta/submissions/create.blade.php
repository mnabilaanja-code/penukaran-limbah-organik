@extends('layouts.peserta')

@section('title', 'Setor Limbah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Input Setoran Limbah</h1>
            <p class="text-sm text-slate-500">Pilih kategori limbah dan masukkan estimasi jumlah atau berat awal. Poin final ditentukan setelah Admin memverifikasi grade kualitas.</p>
        </div>
        <a href="{{ route('peserta.submissions') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">&larr; Kembali</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
        <form action="{{ route('peserta.submissions.store') }}" method="POST" class="space-y-6" id="submissionForm">
            @csrf

            <!-- Pilihan Kategori (Radio Button) -->
            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-3">Kategori Limbah</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition category-option" data-category="botol">
                        <input type="radio" name="category" value="botol" class="mt-1 text-emerald-600 focus:ring-emerald-500"
                               {{ old('category', 'botol') === 'botol' ? 'checked' : '' }}>
                        <div class="ml-3">
                            <span class="block text-sm font-bold text-slate-900">Botol (pcs)</span>
                            <span class="block text-xs text-slate-500 mt-0.5">Penilaian per 1 botol (2 - 5 poin tergantung grade).</span>
                        </div>
                    </label>

                    <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition category-option" data-category="kaleng">
                        <input type="radio" name="category" value="kaleng" class="mt-1 text-emerald-600 focus:ring-emerald-500"
                               {{ old('category') === 'kaleng' ? 'checked' : '' }}>
                        <div class="ml-3">
                            <span class="block text-sm font-bold text-slate-900">Kaleng (gram)</span>
                            <span class="block text-xs text-slate-500 mt-0.5">Penilaian per 500 gram (2 - 5 poin per unit 500g).</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Input Dinamis: Botol -->
            <div id="botolFields" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Botol (pcs)</label>
                        <input type="number" id="quantity" name="quantity" min="1" step="1" value="{{ old('quantity', 10) }}"
                               placeholder="Contoh: 10"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label for="estimated_grade" class="block text-sm font-medium text-slate-700 mb-1">Estimasi Grade Awal <span class="text-slate-400 font-normal">(simulasi)</span></label>
                        <select id="estimated_grade" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @foreach($gradePoints as $code => $pts)
                                <option value="{{ $pts }}">Grade {{ $code }} - {{ $gradeLabels[$code] }} ({{ $pts }} poin/botol)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Input Dinamis: Kaleng -->
            <div id="kalengFields" class="space-y-4 hidden">
                <div>
                    <label for="weight_grams" class="block text-sm font-medium text-slate-700 mb-1">Estimasi Berat (gram)</label>
                    <input type="number" id="weight_grams" name="weight_grams" min="1" step="1" value="{{ old('weight_grams', 1000) }}"
                           placeholder="Contoh: 1000"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <p class="text-xs text-slate-500 mt-1">1 Unit penilaian = 500 gram (pembulatan ke bawah per 500 gram).</p>
                </div>
            </div>

            <!-- Box Estimasi Poin -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Simulasi Estimasi Poin</span>
                    <p class="text-xs text-emerald-800 mt-0.5" id="estimationHint">Poin final ditentukan setelah Admin memeriksa kondisi fisik dan menetapkan Grade.</p>
                </div>
                <div class="text-right">
                    <span class="text-2xl font-bold text-emerald-700" id="estimatedPointsText">0 Poin</span>
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Catatan <span class="text-slate-400 font-normal">(opsional)</span></label>
                <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Botol air mineral bersih tanpa label, sudah dicuci..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="{{ route('peserta.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-xs">
                    Kirim Setoran (Pending)
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryRadios = document.querySelectorAll('input[name="category"]');
    const categoryOptions = document.querySelectorAll('.category-option');
    const botolFields = document.getElementById('botolFields');
    const kalengFields = document.getElementById('kalengFields');
    const quantityInput = document.getElementById('quantity');
    const weightInput = document.getElementById('weight_grams');
    const gradeSelect = document.getElementById('estimated_grade');
    const estimatedPointsText = document.getElementById('estimatedPointsText');

    function updateCategoryUI() {
        const selected = document.querySelector('input[name="category"]:checked')?.value || 'botol';

        categoryOptions.forEach(opt => {
            if (opt.dataset.category === selected) {
                opt.classList.add('border-emerald-600', 'bg-emerald-50/50');
                opt.classList.remove('border-slate-200');
            } else {
                opt.classList.remove('border-emerald-600', 'bg-emerald-50/50');
                opt.classList.add('border-slate-200');
            }
        });

        if (selected === 'botol') {
            botolFields.classList.remove('hidden');
            kalengFields.classList.add('hidden');
            quantityInput.disabled = false;
            weightInput.disabled = true;
        } else {
            botolFields.classList.add('hidden');
            kalengFields.classList.remove('hidden');
            quantityInput.disabled = true;
            weightInput.disabled = false;
        }

        calculateEstimate();
    }

    function calculateEstimate() {
        const selected = document.querySelector('input[name="category"]:checked')?.value || 'botol';
        const gradePts = parseInt(gradeSelect.value || '5', 10);

        if (selected === 'botol') {
            const qty = Math.max(0, parseInt(quantityInput.value || '0', 10));
            const pts = qty * gradePts;
            estimatedPointsText.textContent = `${pts} Poin`;
        } else {
            const grams = Math.max(0, parseInt(weightInput.value || '0', 10));
            const units = Math.floor(grams / 500);
            estimatedPointsText.textContent = `${units * 2} – ${units * 5} Poin (${units} unit × 500g)`;
        }
    }

    categoryRadios.forEach(r => r.addEventListener('change', updateCategoryUI));
    quantityInput.addEventListener('input', calculateEstimate);
    weightInput.addEventListener('input', calculateEstimate);
    gradeSelect.addEventListener('change', calculateEstimate);

    updateCategoryUI();
});
</script>
@endpush
