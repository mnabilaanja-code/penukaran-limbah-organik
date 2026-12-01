<?php

namespace App\Http\Controllers;

use App\Models\PointRedemption;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;

class HomeController extends Controller
{
    public function index()
    {
        $gradePoints = PointCalculatorService::GRADE_POINTS;
        $gradeLabels = PointCalculatorService::GRADE_LABELS;

        $totalApprovedSubmissions = WasteSubmission::where('status', 'approved')->count();
        $totalPointsDistributed = (int) WasteSubmission::where('status', 'approved')->sum('points_earned');
        $totalIdrDistributed = (int) PointRedemption::where('status', 'completed')->sum('amount_idr');
        $totalBotolCollected = (int) WasteSubmission::where('category', 'botol')->where('status', 'approved')->sum('quantity');
        $totalKalengGramsCollected = (int) WasteSubmission::where('category', 'kaleng')->where('status', 'approved')->sum('weight_grams');

        return view('home', compact(
            'gradePoints',
            'gradeLabels',
            'totalApprovedSubmissions',
            'totalPointsDistributed',
            'totalIdrDistributed',
            'totalBotolCollected',
            'totalKalengGramsCollected'
        ));
    }
}
