### 4. File: `04-DESIGN-UI.md` (Desain Antarmuka & Wireframe Struktur Halaman)

```markdown
# Desain Antarmuka & Struktur Navigasi (UI/UX)

## 1. Struktur Routing & Halaman

### A. Halaman Publik (Guest)
* `GET /` -> Landing page singkat informasi nilai tukar limbah & tombol Login/Register.
* `GET /login` & `POST /login` -> Form masuk (Email & Password).
* `GET /register` & `POST /register` -> Form pendaftaran khusus **Peserta**.

### B. Halaman Peserta (`/peserta/...`)
Menggunakan layout `layouts/peserta.blade.php` dengan Navbar atas sederhana:
1. **Dashboard (`/peserta/dashboard`)**
   * **Kartu Saldo:** Menampilkan **Total Poin Aktif** dan estimasi nilai Rupiahnya.
   * **Aksi Cepat:** Tombol "+ Setor Limbah" dan "Tukar Poin".
   * **Tabel Ringkasan:** 5 aktivitas setoran dan penukaran terakhir.
2. **Form Input Setoran (`/peserta/submissions/create`)**
   * Radio Button / Select Kategori: `Botol` atau `Kaleng`.
   * Input Dinamis (Alpine.js / Vanilla JS):
     * Jika pilih **Botol**: Muncul input `Jumlah Botol (pcs)` dan estimasi grade awal.
     * Jika pilih **Kaleng**: Muncul input `Estimasi Berat (gram)`.
   * Textarea `Catatan` (opsional).
3. **Riwayat Setoran (`/peserta/submissions`)**
   * Tabel berisi: Tanggal, Kategori, Jumlah/Berat, Grade dari Admin, Poin Didapat, dan Badge Status (`Kuning: Pending`, `Hijau: Approved`, `Merah: Rejected`).
4. **Penukaran Poin (`/peserta/redemptions`)**
   * Form di bagian atas: Input `Jumlah Poin` (kelipatan/minimal 10), otomatis menampilkan kalkulasi Rupiah (`Rp 1.000` per 10 poin), input `Metode Pencairan`, dan `Nomor Rekening/HP`.
   * Tabel di bagian bawah: Riwayat status penukaran poin.

### C. Halaman Admin (`/admin/...`)
Menggunakan layout `layouts/admin.blade.php` dengan Sidebar kiri:
1. **Dashboard Admin (`/admin/dashboard`)**
   * 4 Kartu Statistik: Total Peserta, Setoran Perlu Verifikasi (`Pending`), Penukaran Poin Perlu Diproses (`Pending`), Total Limbah Terkumpul.
2. **Verifikasi Limbah (`/admin/submissions`)**
   * Tab filter: `Semua`, `Pending`, `Approved`, `Rejected`.
   * Modal / Halaman Detail Verifikasi:
     * Admin melihat input peserta.
     * Admin memilih **Grade (`A`, `B`, `C`, `D`)** dan mengoreksi jumlah botol atau berat kaleng aktual jika perlu.
     * Preview poin otomatis sebelum klik tombol **Setujui (Approve)** atau **Tolak (Reject)**.
3. **Kelola Penukaran Poin (`/admin/redemptions`)**
   * Daftar pengajuan pencairan dana dari peserta.
   * Tombol aksi: **Selesaikan Transfer (`Completed`)** atau **Tolak (`Rejected`)**.
4. **Manajemen Peserta (`/admin/users`)**
   * Tabel daftar seluruh peserta, total poin mereka, serta fitur CRUD dasar (Tambah/Edit/Hapus peserta).

## 2. Panduan Komponen Visual (Tailwind CSS)
* **Warna Utama:** Hijau Emerald (`emerald-600`) untuk tema lingkungan/daur ulang.
* **Status Badge:**
  * `pending`: `bg-yellow-100 text-yellow-800`
  * `approved` / `completed`: `bg-green-100 text-green-800`
  * `rejected`: `bg-red-100 text-red-800`