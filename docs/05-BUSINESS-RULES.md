# Aturan Bisnis & Logika Perhitungan Sistem (Business Rules)

Dokumen ini menjadi acuan utama penulisan kode pada Controller / Service Class di Laravel 12.

## 1. Kategori Limbah & Aturan Penilaian (Grading)

Sistem hanya menerima **2 kategori limbah** (Catatan: dalam konfigurasi proyek ini kedua kategori tersebut tercatat sebagai kelompok limbah yang dikelola sistem):
1. **Botol**
2. **Kaleng**

### A. Aturan Perhitungan Kategori: BOTOL
Penilaian dilakukan per item berdasarkan kualitas fisik botol yang diverifikasi oleh Admin:

| Grade | Label Kualitas | Poin per 1 Botol | Rumus Perhitungan |
| :---: | :--- | :---: | :--- |
| **A** | Sangat Bagus | **5 Poin** | `jumlah_botol × 5` |
| **B** | Bagus | **4 Poin** | `jumlah_botol × 4` |
| **C** | Cukup | **3 Poin** | `jumlah_botol × 3` |
| **D** | Tidak Layak | **2 Poin** | `jumlah_botol × 2` |

*Contoh:* Peserta menyetor 10 botol dan Admin menilai kualitasnya **Grade B (Bagus)**, maka poin yang didapat = `10 × 4 = 40 Poin`.

### B. Aturan Perhitungan Kategori: KALENG
Penilaian kaleng menggunakan standar satuan berat **500 gram** (setara 1 unit kaleng standar penilaian) dikalikan dengan nilai poin berdasarkan Grade kualitasnya:

* **Unit Konversi Berat:** `1 Unit = 500 gram` (atau `weight_grams / 500`).
* **Skala Nilai Grade Kaleng:**
  * **Grade A (Sangat Bagus):** 5 Poin per 500 gram
  * **Grade B (Bagus):** 4 Poin per 500 gram
  * **Grade C (Cukup):** 3 Poin per 500 gram
  * **Grade D (Tidak Layak):** 2 Poin per 500 gram

*Rumus Perhitungan Kaleng:*
$$\text{Total Poin} = \left\lfloor \frac{\text{Berat (gram)}}{500} \right\rfloor \times \text{Poin Grade}$$
*(Catatan: Pembulatan ke bawah `floor()` disarankan untuk perhitungan poin integer yang presisi, atau menggunakan perhitungan proporsional `(weight_grams / 500) * grade_point` dibulatkan ke integer terdekat sesuai kebijakan latihan).*

*Contoh (dengan kelipatan 500g):*
Peserta menyetor **1.000 gram** kaleng dengan kualitas **Grade A (Sangat Bagus)**:
`(1000 / 500) × 5 = 2 × 5 = 10 Poin`.

## 2. Aturan Penukaran Poin ke Rupiah

* **Nilai Tukar Dasar:** `10 Poin = Rp 1.000` (atau `1 Poin = Rp 100`).
* **Syarat Minimal Penukaran:** Peserta wajib memiliki dan menukarkan **minimal 10 Poin**. Pengajuan di bawah 10 poin akan ditolak oleh validasi sistem (`min:10`).
* **Syarat Kelipatan (Opsional):** Disarankan menggunakan aturan kelipatan 10 (`multiple_of:10` pada validasi Laravel) agar nominal rupiah selalu bulat ribuan (`Rp 1.000`, `Rp 2.000`, dst).
* **Alur Pemotongan Saldo (Point Deduction):**
  1. Saat peserta mengirim form penukaran poin (`status = pending`), saldo `total_points` peserta **langsung dikurangi** sebesar `points_used` untuk mencegah *double spending* (penukaran ganda).
  2. Jika Admin mengubah status menjadi `completed`, saldo tetap terpotong dan transaksi selesai.
  3. Jika Admin mengubah status menjadi `rejected`, sistem otomatis **mengembalikan (`increment`)** `points_used` ke `total_points` milik peserta.

## 3. Implementasi Helper / Service Perhitungan (Contoh Kode Laravel 12)

Anda dapat membuat class `app/Services/PointCalculatorService.php`:

```php
<?php

namespace App\Services;

class PointCalculatorService
{
    public const GRADE_POINTS = [
        'A' => 5, // Sangat Bagus
        'B' => 4, // Bagus
        'C' => 3, // Cukup
        'D' => 2, // Tidak Layak
    ];

    /**
     * Hitung poin berdasarkan kategori, grade, jumlah/berat.
     */
    public function calculateWastePoints(string $category, string$grade, ?int $quantity, ?int $weightGrams): int
    {
        $pointMultiplier = self::GRADE_POINTS[$grade] ?? 0;

        if ($category === 'botol') {
            return ($quantity ?? 0) * $pointMultiplier;
        }

        if ($category === 'kaleng') {
            $units = intdiv(($weightGrams ?? 0), 500);
            return $units * $pointMultiplier;
        }

        return 0;
    }

    /**
     * Konversi poin ke Rupiah (10 poin = Rp 1.000).
     */
    public function convertPointsToIdr(int $points): int
    {
        return $points * 100;
    }
}