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

                                <form action="{{ route('admin.users.toggle-status', $peserta) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $peserta->is_active ? 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                        {{ $peserta->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.users.destroy', $peserta) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus akun peserta {{ addslashes($peserta->name) }}? Semua riwayat setoran & penukaran akan ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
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
<div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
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
@endsection

@push('scripts')
<script>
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

    const modal = document.getElementById('userModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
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

    const modal = document.getElementById('userModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeUserModal() {
    const modal = document.getElementById('userModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endpush
