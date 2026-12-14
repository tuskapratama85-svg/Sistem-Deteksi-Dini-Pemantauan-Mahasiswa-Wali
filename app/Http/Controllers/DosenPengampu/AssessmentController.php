<?php

namespace App\Http\Controllers\DosenPengampu;

use App\Http\Controllers\Controller;
use App\Http\Requests\DosenPengampu\StoreAssessmentRequest;
use App\Models\Assessment;
use App\Models\Course;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function __construct(
        protected RiskCalculationService $riskService
    ) {}

    public function index(Request $request): View
    {
        $courses = Course::where('lecturer_id', $request->user()->id)->orderBy('code')->get();
        $courseIds = $courses->pluck('id');

        $courseId = $request->query('course_id');
        $type = $request->query('type');
        $search = trim((string) $request->query('q'));

        $assessments = Assessment::with(['course:id,code,name', 'student:id,nim_nidn,name'])
            ->whereIn('course_id', $courseIds)
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($sq) use ($search) {
                            $sq->where('name', 'like', "%{$search}%")
                                ->orWhere('nim_nidn', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('dosen-pengampu.assessments.index', [
            'assessments' => $assessments,
            'courses' => $courses,
            'courseId' => $courseId,
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $courses = Course::with(['students' => fn ($q) => $q->orderBy('nim_nidn')])
            ->where('lecturer_id', $request->user()->id)
            ->orderBy('code')
            ->get();

        return view('dosen-pengampu.assessments.create', [
            'courses' => $courses,
            'selectedCourseId' => $request->query('course_id', $courses->first()?->id),
        ]);
    }

    public function store(StoreAssessmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = $request->user()->id;

        $assessment = Assessment::create($data);
        $course = Course::with('semester')->find($assessment->course_id);
        if ($course?->semester) {
            $this->riskService->calculateForStudent($assessment->student_id, $course->semester);
        }

        return redirect()->route('pengampu.assessments.index')
            ->with('success', 'Nilai berkala berhasil ditambahkan dan risiko mahasiswa diperbarui.');
    }

    public function show(Request $request, Assessment $assessment): View
    {
        $this->ensureLecturerOwnsCourse($assessment->course, $request->user()->id);
        $assessment->load(['course', 'student', 'recorder']);

        return view('dosen-pengampu.assessments.show', [
            'assessment' => $assessment,
        ]);
    }

    public function edit(Request $request, Assessment $assessment): View
    {
        $this->ensureLecturerOwnsCourse($assessment->course, $request->user()->id);

        $courses = Course::with(['students' => fn ($q) => $q->orderBy('nim_nidn')])
            ->where('lecturer_id', $request->user()->id)
            ->orderBy('code')
            ->get();

        return view('dosen-pengampu.assessments.edit', [
            'assessment' => $assessment,
            'courses' => $courses,
        ]);
    }

    public function update(StoreAssessmentRequest $request, Assessment $assessment): RedirectResponse
    {
        $this->ensureLecturerOwnsCourse($assessment->course, $request->user()->id);

        $data = $request->validated();
        $data['recorded_by'] = $request->user()->id;
        $assessment->update($data);

        $course = Course::with('semester')->find($assessment->course_id);
        if ($course?->semester) {
            $this->riskService->calculateForStudent($assessment->student_id, $course->semester);
        }

        return redirect()->route('pengampu.assessments.index')
            ->with('success', 'Nilai berkala berhasil diperbarui dan risiko mahasiswa disinkronkan.');
    }

    public function destroy(Request $request, Assessment $assessment): RedirectResponse
    {
        $this->ensureLecturerOwnsCourse($assessment->course, $request->user()->id);

        $studentId = $assessment->student_id;
        $semester = $assessment->course?->semester;
        $assessment->delete();

        if ($semester) {
            $this->riskService->calculateForStudent($studentId, $semester);
        }

        return redirect()->route('pengampu.assessments.index')
            ->with('success', 'Nilai berkala berhasil dihapus.');
    }

    protected function ensureLecturerOwnsCourse(?Course $course, int $lecturerId): void
    {
        if (! $course || $course->lecturer_id !== $lecturerId) {
            abort(403, 'Anda tidak berhak mengelola mata kuliah ini.');
        }
    }
}
