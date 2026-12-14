<?php

namespace App\Http\Controllers\DosenWali;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\Consultation;
use App\Models\EarlyWarning;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use App\Models\User;
use App\Services\GeminiAdvisorService;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdviseeController extends Controller
{
    public function index(Request $request): View
    {
        $advisor = $request->user();
        $activeSemester = Semester::active();
        $riskFilter = $request->query('risk_level', 'semua');
        $search = trim((string) $request->query('q'));

        $adviseeIds = Advisorship::where('advisor_id', $advisor->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->pluck('student_id');

        $advisees = RiskAssessment::with('student:id,nim_nidn,name,email,phone')
            ->whereIn('student_id', $adviseeIds)
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->when($riskFilter !== 'semua' && in_array($riskFilter, ['aman', 'perlu_perhatian', 'kritis'], true), fn ($q) => $q->where('risk_level', $riskFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                        ->orWhere('nim_nidn', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('risk_score')
            ->paginate(10)
            ->withQueryString();

        return view('dosen-wali.advisees.index', [
            'advisees' => $advisees,
            'riskFilter' => $riskFilter,
            'search' => $search,
            'activeSemester' => $activeSemester,
        ]);
    }

    public function show(Request $request, User $student, RiskCalculationService $riskService): View
    {
        $activeSemester = Semester::active();
        $this->ensureAdviseeBelongsToAdvisor($student, $request->user()->id, $activeSemester);

        $riskAssessment = RiskAssessment::where('student_id', $student->id)
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->first();

        if (! $riskAssessment && $activeSemester) {
            $riskAssessment = $riskService->calculateForStudent($student, $activeSemester);
        }

        $courseBreakdown = $activeSemester
            ? $riskService->getCourseBreakdown($student, $activeSemester)
            : [];

        $warnings = EarlyWarning::where('student_id', $student->id)
            ->latest()
            ->take(5)
            ->get();

        $consultations = Consultation::where('student_id', $student->id)
            ->where('advisor_id', $request->user()->id)
            ->latest()
            ->get();

        $guidanceLogs = GuidanceLog::where('student_id', $student->id)
            ->where('advisor_id', $request->user()->id)
            ->orderByDesc('guidance_date')
            ->get();

        return view('dosen-wali.advisees.show', [
            'student' => $student,
            'activeSemester' => $activeSemester,
            'riskAssessment' => $riskAssessment,
            'courseBreakdown' => $courseBreakdown,
            'warnings' => $warnings,
            'consultations' => $consultations,
            'guidanceLogs' => $guidanceLogs,
        ]);
    }

    public function analyzeWithAi(
        Request $request,
        User $student,
        RiskCalculationService $riskService,
        GeminiAdvisorService $geminiService
    ): RedirectResponse {
        $activeSemester = Semester::active();
        $this->ensureAdviseeBelongsToAdvisor($student, $request->user()->id, $activeSemester);

        if (! $activeSemester) {
            return back()->with('error', 'Tidak ada semester aktif untuk dianalisis.');
        }

        $riskAssessment = $riskService->calculateForStudent($student, $activeSemester);
        $breakdown = $riskService->getCourseBreakdown($student, $activeSemester);

        if (! $riskAssessment) {
            return back()->with('error', 'Data risiko mahasiswa tidak ditemukan.');
        }

        $analysis = $geminiService->analyzeStudent($student, $riskAssessment, $breakdown);

        $sourceMsg = $analysis['source'] === 'gemini'
            ? 'Analisis dan rekomendasi strategi bimbingan berhasil dihasilkan oleh Gemini AI.'
            : 'Analisis berbasis aturan (fallback) berhasil dibuat karena API Key Gemini belum dikonfigurasi atau layanan sedang tidak terjangkau.';

        return redirect()->route('wali.advisees.show', $student)
            ->with('success', $sourceMsg);
    }

    protected function ensureAdviseeBelongsToAdvisor(User $student, int $advisorId, ?Semester $activeSemester): void
    {
        $isAdvisee = Advisorship::where('advisor_id', $advisorId)
            ->where('student_id', $student->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->exists();

        if (! $isAdvisee) {
            abort(403, 'Anda tidak memiliki akses ke data mahasiswa ini.');
        }
    }
}
