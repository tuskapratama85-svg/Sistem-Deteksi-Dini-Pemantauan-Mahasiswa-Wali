<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\Consultation;
use App\Models\EarlyWarning;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, RiskCalculationService $riskService): View
    {
        $student = $request->user();
        $activeSemester = Semester::active();

        $advisorship = Advisorship::with('advisor:id,nim_nidn,name,email,phone')
            ->where('student_id', $student->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->first();

        $riskAssessment = null;
        $courseBreakdown = [];
        $threshold = null;

        if ($activeSemester) {
            $riskAssessment = RiskAssessment::where('student_id', $student->id)
                ->where('semester_id', $activeSemester->id)
                ->first() ?? $riskService->calculateForStudent($student, $activeSemester);

            $courseBreakdown = $riskService->getCourseBreakdown($student, $activeSemester);
            $threshold = $riskService->resolveThreshold($activeSemester->id);
        }

        $warnings = EarlyWarning::where('student_id', $student->id)
            ->latest()
            ->take(5)
            ->get();

        $recentConsultations = Consultation::where('student_id', $student->id)
            ->latest()
            ->take(3)
            ->get();

        return view('mahasiswa.dashboard', [
            'student' => $student,
            'activeSemester' => $activeSemester,
            'advisorship' => $advisorship,
            'riskAssessment' => $riskAssessment,
            'courseBreakdown' => $courseBreakdown,
            'threshold' => $threshold,
            'warnings' => $warnings,
            'recentConsultations' => $recentConsultations,
        ]);
    }

    public function markWarningRead(Request $request, EarlyWarning $warning): RedirectResponse
    {
        if ($warning->student_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengakses peringatan dini ini.');
        }

        $warning->update(['is_read_by_student' => true]);

        return back()->with('success', 'Peringatan dini ditandai sudah dibaca.');
    }

    public function guidanceLogs(Request $request): View
    {
        $logs = GuidanceLog::with(['advisor:id,name,nim_nidn', 'consultation:id,topic'])
            ->where('student_id', $request->user()->id)
            ->orderByDesc('guidance_date')
            ->paginate(10);

        return view('mahasiswa.logs.index', [
            'logs' => $logs,
        ]);
    }
}
