<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeSemester = Semester::active();

        $riskCounts = [
            'aman' => 0,
            'perlu_perhatian' => 0,
            'kritis' => 0,
        ];

        $priorityStudents = collect();

        if ($activeSemester) {
            $grouped = RiskAssessment::where('semester_id', $activeSemester->id)
                ->selectRaw('risk_level, COUNT(*) as total')
                ->groupBy('risk_level')
                ->pluck('total', 'risk_level');

            $riskCounts['aman'] = (int) ($grouped['aman'] ?? 0);
            $riskCounts['perlu_perhatian'] = (int) ($grouped['perlu_perhatian'] ?? 0);
            $riskCounts['kritis'] = (int) ($grouped['kritis'] ?? 0);

            $priorityStudents = RiskAssessment::with(['student.advisorship.advisor'])
                ->where('semester_id', $activeSemester->id)
                ->orderByDesc('risk_score')
                ->take(8)
                ->get();
        }

        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('role', User::ROLE_MAHASISWA)->where('is_active', true)->count(),
            'total_courses' => $activeSemester ? Course::where('semester_id', $activeSemester->id)->count() : 0,
            'total_guidance_logs' => GuidanceLog::count(),
        ];

        return view('admin.dashboard', [
            'activeSemester' => $activeSemester,
            'riskCounts' => $riskCounts,
            'priorityStudents' => $priorityStudents,
            'stats' => $stats,
        ]);
    }
}
