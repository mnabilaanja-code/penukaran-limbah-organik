@extends('layouts.admin')

@section('title', 'Manajemen Peserta')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Peserta</h1>
            <p class="text-sm text-slate-500">Kelola data peserta, pantau saldo poin, serta aktifkan atau nonaktifkan akun peserta.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <form method="GET" action="{{ route('admin.users') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, HP..."
                       class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="submit" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                    Cari
                </button>
            </form>

            <button type="button" onclick="openCreateUserModal()"
                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-xs">
                + Tambah Peserta
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Peserta</th>
                        <th class="px-5 py-3.5">No. HP &amp; Alamat</th>
                        <th class="px-5 py-3.5">Total Poin</th>
                        <th class="px-5 py-3.5">Aktivitas</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $peserta)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <span class="font-semibold text-slate-900 block">{{ $peserta->name }}</span>
                            <span class="text-xs text-slate-500">{{ $peserta->email }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            <span class="font-medium text-slate-800 block">{{ $peserta->phone ?? '-' }}</span>
                            <span class="text-slate-500">{{ \Illuminate\Support\Str::limit($peserta->address ?? '-', 40) }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-emerald-700">
                            {{ number_format($peserta->total_points) }} Poin
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            {{ $peserta->waste_submissions_count }} setoran &bull; {{ $peserta->point_redemptions_count }} penukaran
                        </td>
                        <td class="px-5 py-3.5">
                            @if($peserta->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center space-x-2">
                                <button type="button"
                                        onclick="openEditUserModal({{ Js::from([
                                            'id' => $peserta->id,
                                            'name' => $peserta->name,
                                            'email' => $peserta->email,
                                            'phone' => $peserta->phone,
                                            'address' => $peserta->address,
                                            'is_active' => $peserta->is_active,
                                            'url' => route('admin.users.update', $peserta),
                                        ]) }})"
                                        class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                    Edit
                                </button>

                                <button type="button"
                                        onclick="openToggleStatusModal({{ Js::from([
                                            'name' => $peserta->name,
                                            'is_active' => $peserta->is_active,
                                            'url' => route('admin.users.toggle-status', $peserta),
                                        ]) }})"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $peserta->is_active ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                    {{ $peserta->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>

                                <button type="button"
                                        onclick="openDeleteUserModal({{ Js::from([
                                            'name' => $peserta->name,
                                            'email' => $peserta->email,
                                            'url' => route('admin.users.destroy', $peserta),
                                        ]) }})"
                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data peserta.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah / Edit Peserta -->
<div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4" onclick="if (event.target === this) closeUserModal()">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900" id="userModalTitle">Tambah Peserta</h3>
            <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form id="userForm" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="userFormMethod" value="POST">

            <div>
                <label for="uName" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" id="uName" name="name" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="uEmail" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" id="uEmail" name="email" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="uPhone" class="block text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" id="uPhone" name="phone"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="uAddress" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea id="uAddress" name="address" rows="2"
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div>
                <label for="uPassword" class="block text-sm font-medium text-slate-700 mb-1" id="uPasswordLabel">Password</label>
                <input type="password" id="uPassword" name="password"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <label class="inline-flex items-center text-sm text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="uIsActive" name="is_active" value="1" checked
                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 mr-2">
                Akun Aktif
            </label>

            <div class="flex justify-end space-x-2 pt-2 border-t border-slate-200">
                <button type="button" onclick="closeUserModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Ubah Status Akun -->
<div id="toggleStatusModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4" onclick="if (event.target === this) closeToggleStatusModal()">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900" id="toggleStatusTitle">Konfirmasi Status Akun</h3>
            <button type="button" onclick="closeToggleStatusModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form id="toggleStatusForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="flex items-start space-x-3">
                <div id="toggleStatusIconWrap" class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-yellow-100 text-yellow-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed" id="toggleStatusMessage"></p>
            </div>

            <div class="flex justify-end space-x-2 pt-2 border-t border-slate-200">
                <button type="button" onclick="closeToggleStatusModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="toggleStatusSubmitBtn" class="px-5 py-2 rounded-xl text-white text-sm font-semibold transition">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Peserta -->
<div id="deleteUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4" onclick="if (event.target === this) closeDeleteUserModal()">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Hapus Akun Peserta</h3>
            <button type="button" onclick="closeDeleteUserModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form id="deleteUserForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('DELETE')

            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="text-sm text-slate-600 space-y-1.5">
                    <p>Yakin ingin menghapus akun peserta <strong class="text-slate-900" id="deleteUserName">-</strong> (<span id="deleteUserEmail">-</span>)?</p>
                    <p class="text-xs text-red-600 font-medium">Semua riwayat setoran limbah dan penukaran poin milik peserta ini akan ikut terhapus secara permanen.</p>
                </div>
            </div>

            <div class="flex justify-end space-x-2 pt-2 border-t border-slate-200">
                <button type="button" onclick="closeDeleteUserModal()"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showModal(id) {
    const modal = document.getElementById(id);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function hideModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openCreateUserModal() {
    document.getElementById('userModalTitle').textContent = 'Tambah Peserta Baru';
    document.getElementById('userForm').action = "{{ route('admin.users.store') }}";
    document.getElementById('userFormMethod').value = 'POST';

    document.getElementById('uName').value = '';
    document.getElementById('uEmail').value = '';
    document.getElementById('uPhone').value = '';
    document.getElementById('uAddress').value = '';
    document.getElementById('uPassword').value = '';
    document.getElementById('uPassword').required = true;
    document.getElementById('uPasswordLabel').textContent = 'Password (minimal 6 karakter)';
    document.getElementById('uIsActive').checked = true;

    showModal('userModal');
}

function openEditUserModal(user) {
    document.getElementById('userModalTitle').textContent = `Edit Peserta: ${user.name}`;
    document.getElementById('userForm').action = user.url;
    document.getElementById('userFormMethod').value = 'PUT';

    document.getElementById('uName').value = user.name || '';
    document.getElementById('uEmail').value = user.email || '';
    document.getElementById('uPhone').value = user.phone || '';
    document.getElementById('uAddress').value = user.address || '';
    document.getElementById('uPassword').value = '';
    document.getElementById('uPassword').required = false;
    document.getElementById('uPasswordLabel').textContent = 'Password Baru (kosongkan jika tidak diubah)';
    document.getElementById('uIsActive').checked = !!user.is_active;

    showModal('userModal');
}

function closeUserModal() {
    hideModal('userModal');
}

function openToggleStatusModal(user) {
    document.getElementById('toggleStatusForm').action = user.url;

    const title = document.getElementById('toggleStatusTitle');
    const message = document.getElementById('toggleStatusMessage');
    const iconWrap = document.getElementById('toggleStatusIconWrap');
    const submitBtn = document.getElementById('toggleStatusSubmitBtn');

    if (user.is_active) {
        title.textContent = 'Nonaktifkan Akun Peserta';
        message.innerHTML = `Apakah Anda yakin ingin menonaktifkan akun <strong class="text-slate-900">${escapeHtml(user.name)}</strong>? Peserta tidak akan bisa login selama akun nonaktif.`;
        iconWrap.className = 'w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-yellow-100 text-yellow-700';
        submitBtn.className = 'px-5 py-2 rounded-xl bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-semibold transition';
        submitBtn.textContent = 'Ya, Nonaktifkan';
    } else {
        title.textContent = 'Aktifkan Akun Peserta';
        message.innerHTML = `Aktifkan kembali akun <strong class="text-slate-900">${escapeHtml(user.name)}</strong> agar peserta dapat login dan bertransaksi kembali?`;
        iconWrap.className = 'w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-emerald-100 text-emerald-700';
        submitBtn.className = 'px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition';
        submitBtn.textContent = 'Ya, Aktifkan';
    }

    showModal('toggleStatusModal');
}

function closeToggleStatusModal() {
    hideModal('toggleStatusModal');
}

function openDeleteUserModal(user) {
    document.getElementById('deleteUserForm').action = user.url;
    document.getElementById('deleteUserName').textContent = user.name;
    document.getElementById('deleteUserEmail').textContent = user.email;
    showModal('deleteUserModal');
}

function closeDeleteUserModal() {
    hideModal('deleteUserModal');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeUserModal();
        closeToggleStatusModal();
        closeDeleteUserModal();
    }
});
</script>
@endpush
