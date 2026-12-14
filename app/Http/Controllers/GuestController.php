<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use App\Models\User;
use App\Services\RiskCalculationService;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(RiskCalculationService $riskService): View
    {
        $activeSemester = Semester::active();

        $riskCounts = [
            'aman' => 0,
            'perlu_perhatian' => 0,
            'kritis' => 0,
        ];

        $threshold = null;

        if ($activeSemester) {
            $grouped = RiskAssessment::where('semester_id', $activeSemester->id)
                ->selectRaw('risk_level, COUNT(*) as total')
                ->groupBy('risk_level')
                ->pluck('total', 'risk_level');

            $riskCounts['aman'] = (int) ($grouped['aman'] ?? 0);
            $riskCounts['perlu_perhatian'] = (int) ($grouped['perlu_perhatian'] ?? 0);
            $riskCounts['kritis'] = (int) ($grouped['kritis'] ?? 0);

            $threshold = $riskService->resolveThreshold($activeSemester->id);
        }

        $stats = [
            'total_students' => User::where('role', User::ROLE_MAHASISWA)->where('is_active', true)->count(),
            'total_advisors' => User::where('role', User::ROLE_DOSEN_WALI)->where('is_active', true)->count(),
            'total_courses' => $activeSemester ? Course::where('semester_id', $activeSemester->id)->count() : 0,
            'total_guidance_logs' => GuidanceLog::count(),
        ];

        return view('guest.home', [
            'activeSemester' => $activeSemester,
            'riskCounts' => $riskCounts,
            'threshold' => $threshold,
            'stats' => $stats,
        ]);
    }
}
