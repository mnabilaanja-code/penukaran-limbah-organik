---

### 2. File: `02-PRD.md` (Product Requirements Document)

```markdown
# Product Requirements Document (PRD)

## 1. Informasi Proyek
* **Nama Produk:** Sistem Pengelolaan Limbah & Penukaran Poin
* **Tech Stack:** Laravel 12 (Monolit), Blade Template, Manual Authentication, MySQL
* **Tujuan:** Proyek latihan pembelajaran untuk memahami autentikasi manual, multi-role access control (Admin & Peserta), logika bisnis perhitungan poin otomatis, dan manajemen transaksi penukaran poin.

## 2. Role Pengguna
1. **Admin:** Bertanggung jawab memvalidasi setoran limbah dari peserta, menentukan grade kualitas/berat akhir, memproses pengajuan penukaran poin menjadi uang tunai, serta melihat laporan keseluruhan.
2. **Peserta:** Pengguna umum yang mendaftar secara mandiri, menginput data pengajuan setor limbah (Botol & Kaleng), memantau akumulasi poin, dan mengajukan pencairan poin ke rupiah.

## 3. Fitur Utama (Functional Requirements)

### A. Autentikasi Manual (Tanpa Breeze/Jetstream)
* **FR-01 Registrasi Peserta:** Form pendaftaran mandiri (Nama, Email, Password, No. HP/Alamat). Default role otomatis `peserta`.
* **FR-02 Login & Logout:** Autentikasi menggunakan `Auth::attempt()`, regenerasi session, dan redirect berdasarkan role (`/admin/dashboard` atau `/peserta/dashboard`).
* **FR-03 Role Middleware:** Middleware kustom `RoleMiddleware` untuk membatasi akses halaman Admin dan Peserta.

### B. Modul Peserta
* **FR-04 Dashboard Peserta:** Menampilkan total poin aktif, total berat/jumlah limbah disetor, dan status transaksi terakhir.
* **FR-05 Input Setoran Limbah:** Peserta memilih kategori limbah (**Botol** atau **Kaleng**) dan menginput estimasi jumlah/berat awal. Status awal setoran adalah `pending`.
* **FR-06 Riwayat Setoran:** Melihat daftar setoran beserta status verifikasi (`pending`, `approved`, `rejected`), grade yang diberikan admin, dan poin yang didapat.
* **FR-07 Penukaran Poin:** Mengajukan pencairan poin ke Rupiah (minimal 10 poin) dengan memilih metode pencairan (Tunai / Transfer / E-Wallet).

### C. Modul Admin
* **FR-08 Dashboard Admin:** Ringkasan statistik total limbah terkumpul, total poin beredar, jumlah setoran menunggu verifikasi, dan pengajuan penukaran poin.
* **FR-09 Manajemen Peserta:** Melihat daftar peserta, detail saldo poin, dan mengaktifkan/menonaktifkan akun peserta.
* **FR-10 Verifikasi & Penilaian Limbah:** Admin memeriksa setoran berstatus `pending`, menetapkan **Grade Kualitas (A, B, C, D)** untuk Botol atau **Berat Aktual (Gram)** untuk Kaleng, lalu sistem otomatis menghitung dan menambahkan poin ke saldo peserta.
* **FR-11 Manajemen Penukaran Poin:** Admin memverifikasi pengajuan penukaran poin peserta (`pending` -> `completed` atau `rejected`). Jika ditolak, poin dikembalikan ke saldo peserta.

## 4. Non-Functional Requirements
* **Keamanan:** Proteksi CSRF pada seluruh form, hashing password menggunakan `Hash::make()`, dan validasi input sisi server (Form Request).
* **Integritas Data:** Menggunakan `DB::transaction()` saat proses penambahan dan pemotongan poin agar saldo tidak korup