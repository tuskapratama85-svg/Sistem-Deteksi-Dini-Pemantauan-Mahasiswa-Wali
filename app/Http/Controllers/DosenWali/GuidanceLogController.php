<?php

namespace App\Http\Controllers\DosenWali;

use App\Http\Controllers\Controller;
use App\Http\Requests\DosenWali\StoreGuidanceLogRequest;
use App\Models\Advisorship;
use App\Models\Consultation;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuidanceLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $logs = GuidanceLog::with(['student:id,nim_nidn,name', 'consultation:id,topic'])
            ->where('advisor_id', $request->user()->id)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('problem_summary', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%")
                                ->orWhere('nim_nidn', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('guidance_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('dosen-wali.logs.index', [
            'logs' => $logs,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $advisorId = $request->user()->id;
        $activeSemester = Semester::active();

        $advisees = Advisorship::with('student:id,nim_nidn,name')
            ->where('advisor_id', $advisorId)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->get()
            ->pluck('student')
            ->filter()
            ->sortBy('nim_nidn');

        $consultations = Consultation::with('student:id,nim_nidn,name')
            ->where('advisor_id', $advisorId)
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->latest()
            ->get();

        return view('dosen-wali.logs.create', [
            'advisees' => $advisees,
            'consultations' => $consultations,
            'selectedStudentId' => $request->query('student_id'),
            'selectedConsultationId' => $request->query('consultation_id'),
        ]);
    }

    public function store(StoreGuidanceLogRequest $request): RedirectResponse
    {
        $advisorId = $request->user()->id;
        $validated = $request->validated();
        $activeSemester = Semester::active();

        $advisorship = Advisorship::where('advisor_id', $advisorId)
            ->where('student_id', $validated['student_id'])
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->firstOrFail();

        $riskLevel = RiskAssessment::where('student_id', $validated['student_id'])
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->value('risk_level') ?? 'aman';

        $log = GuidanceLog::create([
            'advisorship_id' => $advisorship->id,
            'consultation_id' => $validated['consultation_id'] ?? null,
            'advisor_id' => $advisorId,
            'student_id' => $validated['student_id'],
            'guidance_date' => $validated['guidance_date'],
            'problem_summary' => $validated['problem_summary'],
            'solution_notes' => $validated['solution_notes'],
            'follow_up_plan' => $validated['follow_up_plan'] ?? null,
            'risk_level_snapshot' => $riskLevel,
        ]);

        if ($log->consultation_id) {
            Consultation::where('id', $log->consultation_id)
                ->where('advisor_id', $advisorId)
                ->update(['status' => 'selesai']);
        }

        return redirect()->route('wali.logs.index')
            ->with('success', 'Catatan logbook bimbingan berhasil disimpan.');
    }

    public function show(Request $request, GuidanceLog $guidanceLog): View
    {
        $this->ensureOwner($guidanceLog, $request->user()->id);
        $guidanceLog->load(['student', 'advisor', 'consultation']);

        return view('dosen-wali.logs.show', [
            'log' => $guidanceLog,
        ]);
    }

    public function edit(Request $request, GuidanceLog $guidanceLog): View
    {
        $this->ensureOwner($guidanceLog, $request->user()->id);
        $activeSemester = Semester::active();

        $advisees = Advisorship::with('student:id,nim_nidn,name')
            ->where('advisor_id', $request->user()->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->get()
            ->pluck('student')
            ->filter();

        return view('dosen-wali.logs.edit', [
            'log' => $guidanceLog,
            'advisees' => $advisees,
        ]);
    }

    public function update(StoreGuidanceLogRequest $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        $this->ensureOwner($guidanceLog, $request->user()->id);

        $validated = $request->validated();
        $guidanceLog->update([
            'student_id' => $validated['student_id'],
            'guidance_date' => $validated['guidance_date'],
            'problem_summary' => $validated['problem_summary'],
            'solution_notes' => $validated['solution_notes'],
            'follow_up_plan' => $validated['follow_up_plan'] ?? null,
        ]);

        return redirect()->route('wali.logs.index')
            ->with('success', 'Catatan logbook bimbingan berhasil diperbarui.');
    }

    public function destroy(Request $request, GuidanceLog $guidanceLog): RedirectResponse
    {
        $this->ensureOwner($guidanceLog, $request->user()->id);
        $guidanceLog->delete();

        return redirect()->route('wali.logs.index')
            ->with('success', 'Catatan logbook bimbingan berhasil dihapus.');
    }

    protected function ensureOwner(GuidanceLog $log, int $advisorId): void
    {
        if ($log->advisor_id !== $advisorId) {
            abort(403, 'Anda tidak berhak mengakses catatan bimbingan ini.');
        }
    }
}
