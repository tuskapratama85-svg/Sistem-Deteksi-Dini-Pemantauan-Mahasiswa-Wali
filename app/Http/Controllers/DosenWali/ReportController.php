<?php

namespace App\Http\Controllers\DosenWali;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function exportPdf(Request $request): Response
    {
        $advisor = $request->user();
        $activeSemester = Semester::active();
        $studentId = $request->query('student_id');

        $selectedStudent = null;
        if ($studentId) {
            $isAdvisee = Advisorship::where('advisor_id', $advisor->id)
                ->where('student_id', $studentId)
                ->where('status', 'aktif')
                ->exists();

            if (! $isAdvisee) {
                abort(403, 'Anda tidak berhak mencetak laporan untuk mahasiswa ini.');
            }
            $selectedStudent = User::findOrFail($studentId);
        }

        $logs = GuidanceLog::with(['student:id,nim_nidn,name'])
            ->where('advisor_id', $advisor->id)
            ->when($selectedStudent, fn ($q) => $q->where('student_id', $selectedStudent->id))
            ->orderByDesc('guidance_date')
            ->get();

        $adviseeIds = Advisorship::where('advisor_id', $advisor->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->pluck('student_id');

        $riskSummaries = RiskAssessment::with('student:id,nim_nidn,name')
            ->whereIn('student_id', $adviseeIds)
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->when($selectedStudent, fn ($q) => $q->where('student_id', $selectedStudent->id))
            ->orderByDesc('risk_score')
            ->get();

        $pdf = Pdf::loadView('reports.guidance-summary-pdf', [
            'title' => 'Laporan Rekapitulasi Perwalian & Logbook Bimbingan Akademik',
            'advisor' => $advisor,
            'student' => $selectedStudent,
            'activeSemester' => $activeSemester,
            'logs' => $logs,
            'riskSummaries' => $riskSummaries,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = $selectedStudent
            ? "laporan-bimbingan-{$selectedStudent->nim_nidn}.pdf"
            : 'laporan-perwalian-bkd.pdf';

        return $pdf->download($filename);
    }
}
