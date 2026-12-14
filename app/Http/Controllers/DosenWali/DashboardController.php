<?php

namespace App\Http\Controllers\DosenWali;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\Consultation;
use App\Models\EarlyWarning;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $advisor = $request->user();
        $activeSemester = Semester::active();

        $adviseeIds = Advisorship::where('advisor_id', $advisor->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->pluck('student_id');

        $riskAssessments = collect();
        $riskCounts = ['aman' => 0, 'perlu_perhatian' => 0, 'kritis' => 0];

        if ($activeSemester && $adviseeIds->isNotEmpty()) {
            $riskAssessments = RiskAssessment::with('student:id,nim_nidn,name,email')
                ->where('semester_id', $activeSemester->id)
                ->whereIn('student_id', $adviseeIds)
                ->orderByDesc('risk_score')
                ->get();

            $riskCounts['aman'] = $riskAssessments->where('risk_level', 'aman')->count();
            $riskCounts['perlu_perhatian'] = $riskAssessments->where('risk_level', 'perlu_perhatian')->count();
            $riskCounts['kritis'] = $riskAssessments->where('risk_level', 'kritis')->count();
        }

        $pendingConsultationsCount = Consultation::where('advisor_id', $advisor->id)
            ->where('status', 'menunggu')
            ->count();

        $guidanceLogsCount = GuidanceLog::where('advisor_id', $advisor->id)->count();

        $unreadWarnings = EarlyWarning::with('student:id,nim_nidn,name')
            ->where('advisor_id', $advisor->id)
            ->where('is_read_by_advisor', false)
            ->latest()
            ->take(5)
            ->get();

        return view('dosen-wali.dashboard', [
            'activeSemester' => $activeSemester,
            'riskAssessments' => $riskAssessments,
            'riskCounts' => $riskCounts,
            'pendingConsultationsCount' => $pendingConsultationsCount,
            'guidanceLogsCount' => $guidanceLogsCount,
            'unreadWarnings' => $unreadWarnings,
            'totalAdvisees' => $adviseeIds->count(),
        ]);
    }

    public function markWarningRead(Request $request, EarlyWarning $warning): RedirectResponse
    {
        if ($warning->advisor_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengakses notifikasi ini.');
        }

        $warning->update(['is_read_by_advisor' => true]);

        return back()->with('success', 'Notifikasi peringatan dini ditandai sudah dibaca.');
    }
}
