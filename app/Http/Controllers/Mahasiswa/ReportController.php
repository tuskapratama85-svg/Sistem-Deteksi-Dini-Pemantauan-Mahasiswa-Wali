<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function exportPdf(Request $request): Response
    {
        $student = $request->user();
        $activeSemester = Semester::active();

        $advisorship = Advisorship::with('advisor')
            ->where('student_id', $student->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->first();

        $logs = GuidanceLog::with(['student:id,nim_nidn,name', 'advisor:id,name,nim_nidn'])
            ->where('student_id', $student->id)
            ->orderByDesc('guidance_date')
            ->get();

        $riskSummaries = RiskAssessment::with('student:id,nim_nidn,name')
            ->where('student_id', $student->id)
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->get();

        $pdf = Pdf::loadView('reports.guidance-summary-pdf', [
            'title' => 'Rekapitulasi Evaluasi Akademik & Riwayat Bimbingan Mahasiswa',
            'advisor' => $advisorship?->advisor,
            'student' => $student,
            'activeSemester' => $activeSemester,
            'logs' => $logs,
            'riskSummaries' => $riskSummaries,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("rekap-bimbingan-{$student->nim_nidn}.pdf");
    }
}
