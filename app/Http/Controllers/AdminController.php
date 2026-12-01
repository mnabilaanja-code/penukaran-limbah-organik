<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\ApproveSubmissionRequest;
use App\Http\Requests\Admin\ProcessRedemptionRequest;
use App\Http\Requests\Admin\RejectSubmissionRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct(protected PointCalculatorService $pointCalculator) {}

    public function dashboard()
    {
        $totalPeserta = User::where('role', 'peserta')->count();
        $pendingSubmissionsCount = WasteSubmission::where('status', 'pending')->count();
        $pendingRedemptionsCount = PointRedemption::where('status', 'pending')->count();

        $totalBotolCollected = (int) WasteSubmission::where('category', 'botol')
            ->where('status', 'approved')
            ->sum('quantity');

        $totalKalengGramsCollected = (int) WasteSubmission::where('category', 'kaleng')
            ->where('status', 'approved')
            ->sum('weight_grams');

        $totalCirculatingPoints = (int) User::where('role', 'peserta')->sum('total_points');

        $pendingSubmissions = WasteSubmission::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingRedemptions = PointRedemption::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Data Chart: Tren 7 hari terakhir
        $days = collect(range(6, 0))->map(fn (int $offset) => now()->subDays($offset)->startOfDay());
        $startDate = $days->first();

        $dailySubmissions = WasteSubmission::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn ($row) => $row->created_at->format('Y-m-d'))
            ->map->count();

        $dailyRedemptions = PointRedemption::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn ($row) => $row->created_at->format('Y-m-d'))
            ->map->count();

        $chartTrendLabels = $days->map(fn ($date) => $date->translatedFormat('d M'))->values();
        $chartTrendSubmissions = $days->map(fn ($date) => (int) ($dailySubmissions[$date->format('Y-m-d')] ?? 0))->values();
        $chartTrendRedemptions = $days->map(fn ($date) => (int) ($dailyRedemptions[$date->format('Y-m-d')] ?? 0))->values();

        // Data Chart: Status setoran & distribusi grade (approved)
        $submissionStatusCounts = [
            'pending' => $pendingSubmissionsCount,
            'approved' => WasteSubmission::where('status', 'approved')->count(),
            'rejected' => WasteSubmission::where('status', 'rejected')->count(),
        ];

        $gradeCountsRaw = WasteSubmission::where('status', 'approved')
            ->whereNotNull('grade')
            ->selectRaw('grade, COUNT(*) as total')
            ->groupBy('grade')
            ->pluck('total', 'grade');

        $gradeDistribution = collect(['A', 'B', 'C', 'D'])
            ->mapWithKeys(fn (string $grade) => [$grade => (int) ($gradeCountsRaw[$grade] ?? 0)])
            ->all();

        return view('admin.dashboard', compact(
            'totalPeserta',
            'pendingSubmissionsCount',
            'pendingRedemptionsCount',
            'totalBotolCollected',
            'totalKalengGramsCollected',
            'totalCirculatingPoints',
            'pendingSubmissions',
            'pendingRedemptions',
            'chartTrendLabels',
            'chartTrendSubmissions',
            'chartTrendRedemptions',
            'submissionStatusCounts',
            'gradeDistribution'
        ));
    }

    public function submissions(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = WasteSubmission::with(['user', 'verifier'])->latest();

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $submissions = $query->paginate(12)->withQueryString();

        $statusCounts = [
            'all' => WasteSubmission::count(),
            'pending' => WasteSubmission::where('status', 'pending')->count(),
            'approved' => WasteSubmission::where('status', 'approved')->count(),
            'rejected' => WasteSubmission::where('status', 'rejected')->count(),
        ];

        $gradePoints = PointCalculatorService::GRADE_POINTS;
        $gradeLabels = PointCalculatorService::GRADE_LABELS;

        return view('admin.submissions.index', compact(
            'submissions',
            'status',
            'search',
            'statusCounts',
            'gradePoints',
            'gradeLabels'
        ));
    }

    public function approveSubmission(ApproveSubmissionRequest $request, WasteSubmission $submission)
    {
        $validated = $request->validated();

        $result = DB::transaction(function () use ($submission, $validated) {
            $lockedSubmission = WasteSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();

            if ($lockedSubmission->status !== 'pending') {
                return ['ok' => false, 'points' => 0];
            }

            $owner = User::whereKey($lockedSubmission->user_id)->lockForUpdate()->firstOrFail();

            $quantity = $lockedSubmission->category === 'botol'
                ? (int) $validated['quantity']
                : null;
            $weightGrams = $lockedSubmission->category === 'kaleng'
                ? (int) $validated['weight_grams']
                : null;

            $pointsEarned = $this->pointCalculator->calculateWastePoints(
                $lockedSubmission->category,
                $validated['grade'],
                $quantity,
                $weightGrams
            );

            $lockedSubmission->update([
                'verified_by' => Auth::id(),
                'grade' => $validated['grade'],
                'quantity' => $quantity,
                'weight_grams' => $weightGrams,
                'points_earned' => $pointsEarned,
                'status' => 'approved',
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            if ($pointsEarned > 0) {
                $owner->increment('total_points', $pointsEarned);
            }

            return ['ok' => true, 'points' => $pointsEarned];
        });

        if (! $result['ok']) {
            return back()->with('error', "Setoran #{$submission->id} sudah diproses sebelumnya.");
        }

        return back()->with('success', "Setoran #{$submission->id} disetujui (Grade {$validated['grade']}). {$result['points']} poin ditambahkan ke saldo peserta.");
    }

    public function rejectSubmission(RejectSubmissionRequest $request, WasteSubmission $submission)
    {
        $validated = $request->validated();

        $updated = DB::transaction(function () use ($submission, $validated) {
            $lockedSubmission = WasteSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();

            if ($lockedSubmission->status !== 'pending') {
                return false;
            }

            $lockedSubmission->update([
                'verified_by' => Auth::id(),
                'points_earned' => 0,
                'status' => 'rejected',
                'admin_notes' => $validated['admin_notes'],
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', "Setoran #{$submission->id} sudah diproses sebelumnya.");
        }

        return back()->with('success', "Setoran #{$submission->id} berhasil ditolak.");
    }

    public function redemptions(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = PointRedemption::with(['user', 'processor'])->latest();

        if ($status && in_array($status, ['pending', 'completed', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $redemptions = $query->paginate(12)->withQueryString();

        $statusCounts = [
            'all' => PointRedemption::count(),
            'pending' => PointRedemption::where('status', 'pending')->count(),
            'completed' => PointRedemption::where('status', 'completed')->count(),
            'rejected' => PointRedemption::where('status', 'rejected')->count(),
        ];

        return view('admin.redemptions.index', compact(
            'redemptions',
            'status',
            'search',
            'statusCounts'
        ));
    }

    public function completeRedemption(ProcessRedemptionRequest $request, PointRedemption $redemption)
    {
        $validated = $request->validated();

        $updated = DB::transaction(function () use ($redemption, $validated) {
            $lockedRedemption = PointRedemption::whereKey($redemption->id)->lockForUpdate()->firstOrFail();

            if ($lockedRedemption->status !== 'pending') {
                return false;
            }

            $lockedRedemption->update([
                'status' => 'completed',
                'processed_by' => Auth::id(),
                'notes' => $validated['notes'] ?? 'Pencairan dana telah diselesaikan oleh Admin.',
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', "Pengajuan penukaran #{$redemption->id} sudah diproses sebelumnya.");
        }

        return back()->with('success', "Penukaran #{$redemption->id} sebesar Rp ".number_format($redemption->amount_idr, 0, ',', '.').' berhasil diselesaikan.');
    }

    public function rejectRedemption(ProcessRedemptionRequest $request, PointRedemption $redemption)
    {
        $validated = $request->validated();

        $updated = DB::transaction(function () use ($redemption, $validated) {
            $lockedRedemption = PointRedemption::whereKey($redemption->id)->lockForUpdate()->firstOrFail();

            if ($lockedRedemption->status !== 'pending') {
                return false;
            }

            $owner = User::whereKey($lockedRedemption->user_id)->lockForUpdate()->firstOrFail();

            $lockedRedemption->update([
                'status' => 'rejected',
                'processed_by' => Auth::id(),
                'notes' => $validated['notes'],
            ]);

            $owner->increment('total_points', $lockedRedemption->points_used);

            return true;
        });

        if (! $updated) {
            return back()->with('error', "Pengajuan penukaran #{$redemption->id} sudah diproses sebelumnya.");
        }

        return back()->with('success', "Penukaran #{$redemption->id} ditolak. {$redemption->points_used} poin telah dikembalikan ke saldo peserta.");
    }

    public function users(Request $request)
    {
        $search = $request->query('search');

        $query = User::where('role', 'peserta')
            ->withCount(['wasteSubmissions', 'pointRedemptions'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function storeUser(StoreUserRequest $request)
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'peserta',
            'total_points' => 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Peserta {$validated['name']} berhasil ditambahkan.");
    }

    public function updateUser(UpdateUserRequest $request, User $user)
    {
        if (! $user->isPeserta()) {
            return back()->with('error', 'Hanya data akun peserta yang dapat diubah melalui menu ini.');
        }

        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => $request->boolean('is_active', $user->is_active),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', "Data peserta {$user->name} berhasil diperbarui.");
    }

    public function toggleUserStatus(User $user)
    {
        if (! $user->isPeserta()) {
            return back()->with('error', 'Status administrator tidak dapat diubah di menu ini.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $label = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun peserta {$user->name} berhasil {$label}.");
    }

    public function destroyUser(User $user)
    {
        if (! $user->isPeserta()) {
            return back()->with('error', 'Akun administrator tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun peserta {$name} beserta riwayatnya berhasil dihapus.");
    }
}
