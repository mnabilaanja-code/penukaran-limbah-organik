<?php

namespace App\Http\Controllers;

use App\Http\Requests\Peserta\StoreRedemptionRequest;
use App\Http\Requests\Peserta\StoreSubmissionRequest;
use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesertaController extends Controller
{
    public function __construct(protected PointCalculatorService $pointCalculator) {}

    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        $totalPoints = (int) $user->total_points;
        $estimatedIdr = $this->pointCalculator->convertPointsToIdr($totalPoints);

        $totalBotolApproved = (int) $user->wasteSubmissions()
            ->where('category', 'botol')
            ->where('status', 'approved')
            ->sum('quantity');

        $totalKalengApproved = (int) $user->wasteSubmissions()
            ->where('category', 'kaleng')
            ->where('status', 'approved')
            ->sum('weight_grams');

        $pendingSubmissionsCount = $user->wasteSubmissions()->where('status', 'pending')->count();
        $pendingRedemptionsCount = $user->pointRedemptions()->where('status', 'pending')->count();
        $totalIdrCompleted = (int) $user->pointRedemptions()->where('status', 'completed')->sum('amount_idr');

        $recentSubmissions = $user->wasteSubmissions()
            ->latest()
            ->take(5)
            ->get();

        $recentRedemptions = $user->pointRedemptions()
            ->latest()
            ->take(5)
            ->get();

        return view('peserta.dashboard', compact(
            'user',
            'totalPoints',
            'estimatedIdr',
            'totalBotolApproved',
            'totalKalengApproved',
            'pendingSubmissionsCount',
            'pendingRedemptionsCount',
            'totalIdrCompleted',
            'recentSubmissions',
            'recentRedemptions'
        ));
    }

    public function createSubmission()
    {
        $gradePoints = PointCalculatorService::GRADE_POINTS;
        $gradeLabels = PointCalculatorService::GRADE_LABELS;

        return view('peserta.submissions.create', compact('gradePoints', 'gradeLabels'));
    }

    public function storeSubmission(StoreSubmissionRequest $request)
    {
        $validated = $request->validated();
        $category = $validated['category'];

        WasteSubmission::create([
            'user_id' => Auth::id(),
            'category' => $category,
            'quantity' => $category === 'botol' ? (int) $validated['quantity'] : null,
            'weight_grams' => $category === 'kaleng' ? (int) $validated['weight_grams'] : null,
            'grade' => null,
            'points_earned' => 0,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('peserta.submissions')
            ->with('success', 'Pengajuan setoran limbah berhasil dikirim! Menunggu verifikasi dan penilaian grade oleh Admin.');
    }

    public function submissions(Request $request)
    {
        $status = $request->query('status');
        $query = Auth::user()->wasteSubmissions()->with('verifier')->latest();

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $submissions = $query->paginate(10)->withQueryString();

        return view('peserta.submissions.index', compact('submissions', 'status'));
    }

    public function redemptions(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $status = $request->query('status');

        $totalPoints = (int) $user->total_points;
        $estimatedIdr = $this->pointCalculator->convertPointsToIdr($totalPoints);

        $query = $user->pointRedemptions()->with('processor')->latest();

        if ($status && in_array($status, ['pending', 'completed', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $redemptions = $query->paginate(10)->withQueryString();

        return view('peserta.redemptions.index', compact(
            'totalPoints',
            'estimatedIdr',
            'redemptions',
            'status'
        ));
    }

    public function storeRedemption(StoreRedemptionRequest $request)
    {
        $validated = $request->validated();
        $pointsUsed = (int) $validated['points_used'];

        DB::transaction(function () use ($validated, $pointsUsed) {
            /** @var User $user */
            $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();

            if ($pointsUsed > $user->total_points) {
                throw ValidationException::withMessages([
                    'points_used' => "Saldo poin Anda tidak mencukupi (Tersedia: {$user->total_points} poin, Diminta: {$pointsUsed} poin).",
                ]);
            }

            $amountIdr = $this->pointCalculator->convertPointsToIdr($pointsUsed);

            $user->decrement('total_points', $pointsUsed);

            $accountInfo = $validated['account_info'] ?? null;

            PointRedemption::create([
                'user_id' => $user->id,
                'points_used' => $pointsUsed,
                'amount_idr' => $amountIdr,
                'payment_method' => $validated['payment_method'],
                'account_info' => $validated['payment_method'] === 'Tunai'
                    ? ($accountInfo ?: 'Pengambilan Tunai di Lokasi')
                    : $accountInfo,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('peserta.redemptions')
            ->with('success', 'Pengajuan penukaran poin berhasil dibuat! Saldo poin Anda telah dipotong dan menunggu proses Admin.');
    }
}
