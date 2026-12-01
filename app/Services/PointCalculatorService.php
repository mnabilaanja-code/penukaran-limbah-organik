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

    public const GRADE_LABELS = [
        'A' => 'Sangat Bagus',
        'B' => 'Bagus',
        'C' => 'Cukup',
        'D' => 'Tidak Layak',
    ];

    public const KALENG_UNIT_GRAMS = 500;

    public const IDR_PER_POINT = 100;

    public const MIN_REDEMPTION_POINTS = 10;

    /**
     * Hitung poin berdasarkan kategori, grade, jumlah/berat.
     */
    public function calculateWastePoints(string $category, string $grade, ?int $quantity, ?int $weightGrams): int
    {
        $pointMultiplier = self::GRADE_POINTS[$grade] ?? 0;

        if ($pointMultiplier <= 0) {
            return 0;
        }

        if ($category === 'botol') {
            return max(0, (int) ($quantity ?? 0)) * $pointMultiplier;
        }

        if ($category === 'kaleng') {
            $units = intdiv(max(0, (int) ($weightGrams ?? 0)), self::KALENG_UNIT_GRAMS);

            return $units * $pointMultiplier;
        }

        return 0;
    }

    /**
     * Konversi poin ke Rupiah (10 poin = Rp 1.000).
     */
    public function convertPointsToIdr(int $points): int
    {
        return max(0, $points) * self::IDR_PER_POINT;
    }
}
