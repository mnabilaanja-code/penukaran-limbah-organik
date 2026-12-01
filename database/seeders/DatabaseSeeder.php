<?php

namespace Database\Seeders;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $calculator = new PointCalculatorService();

        // 1. Akun Admin & Peserta
        $admin = User::updateOrCreate(
            ['email' => 'admin@limbah.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081111111111',
                'address' => 'Kantor Bank Sampah Pusat',
                'total_points' => 0,
                'is_active' => true,
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'peserta@limbah.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'peserta',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 10',
                'total_points' => 0,
                'is_active' => true,
            ]
        );

        $siti = User::updateOrCreate(
            ['email' => 'siti@limbah.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('password123'),
                'role' => 'peserta',
                'phone' => '081298765432',
                'address' => 'Jl. Sudirman No. 25',
                'total_points' => 0,
                'is_active' => true,
            ]
        );

        // 2. Sample Setoran Limbah (WasteSubmissions)
        // Budi: 10 Botol Grade B (10 * 4 = 40 poin, approved)
        $ptsBotolBudi = $calculator->calculateWastePoints('botol', 'B', 10, null);
        WasteSubmission::create([
            'user_id' => $budi->id,
            'verified_by' => $admin->id,
            'category' => 'botol',
            'quantity' => 10,
            'weight_grams' => null,
            'grade' => 'B',
            'points_earned' => $ptsBotolBudi,
            'status' => 'approved',
            'notes' => '10 botol plastik air mineral bersih.',
            'admin_notes' => 'Kondisi botol baik, masuk Grade B.',
        ]);

        // Budi: 1000g Kaleng Grade A ((1000 / 500) * 5 = 10 poin, approved)
        $ptsKalengBudi = $calculator->calculateWastePoints('kaleng', 'A', null, 1000);
        WasteSubmission::create([
            'user_id' => $budi->id,
            'verified_by' => $admin->id,
            'category' => 'kaleng',
            'quantity' => null,
            'weight_grams' => 1000,
            'grade' => 'A',
            'points_earned' => $ptsKalengBudi,
            'status' => 'approved',
            'notes' => 'Kaleng minuman aluminium kering.',
            'admin_notes' => 'Timbangan 1.000 gram, kualitas sangat bagus (Grade A).',
        ]);

        // Siti: 15 Botol (pending)
        WasteSubmission::create([
            'user_id' => $siti->id,
            'verified_by' => null,
            'category' => 'botol',
            'quantity' => 15,
            'weight_grams' => null,
            'grade' => null,
            'points_earned' => 0,
            'status' => 'pending',
            'notes' => '15 botol ukuran sedang.',
        ]);

        // Siti: 1500g Kaleng (pending)
        WasteSubmission::create([
            'user_id' => $siti->id,
            'verified_by' => null,
            'category' => 'kaleng',
            'quantity' => null,
            'weight_grams' => 1500,
            'grade' => null,
            'points_earned' => 0,
            'status' => 'pending',
            'notes' => 'Kaleng susu & minuman 1.5 kg.',
        ]);

        // 3. Sample Penukaran Poin (PointRedemptions)
        // Budi menukar 20 poin -> Rp 2.000 (completed)
        PointRedemption::create([
            'user_id' => $budi->id,
            'processed_by' => $admin->id,
            'points_used' => 20,
            'amount_idr' => $calculator->convertPointsToIdr(20),
            'payment_method' => 'DANA',
            'account_info' => '081234567890 (Budi Santoso)',
            'status' => 'completed',
            'notes' => 'Saldo DANA telah ditransfer.',
        ]);

        // Budi menukar 10 poin -> Rp 1.000 (pending)
        PointRedemption::create([
            'user_id' => $budi->id,
            'processed_by' => null,
            'points_used' => 10,
            'amount_idr' => $calculator->convertPointsToIdr(10),
            'payment_method' => 'Tunai',
            'account_info' => 'Pengambilan Tunai di Lokasi',
            'status' => 'pending',
            'notes' => null,
        ]);

        // Sinkronkan saldo total_points Budi: 40 + 10 - 20 - 10 = 20 poin
        $budi->update(['total_points' => ($ptsBotolBudi + $ptsKalengBudi) - 20 - 10]);
    }
}
