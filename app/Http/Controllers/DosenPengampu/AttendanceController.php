<?php

namespace App\Http\Controllers\DosenPengampu;

use App\Http\Controllers\Controller;
use App\Http\Requests\DosenPengampu\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        protected RiskCalculationService $riskService
    ) {}

    public function index(Request $request): View
    {
        $lecturerId = $request->user()->id;
        $courses = Course::where('lecturer_id', $lecturerId)->orderBy('code')->get();
        $courseIds = $courses->pluck('id');

        $courseId = $request->query('course_id');
        $meetingNumber = $request->query('meeting_number');
        $search = trim((string) $request->query('q'));

        $attendances = Attendance::with(['course:id,code,name', 'student:id,nim_nidn,name'])
            ->whereIn('course_id', $courseIds)
            ->when($courseId, fn ($q) => $q->where('course_id', $courseId))
            ->when($meetingNumber, fn ($q) => $q->where('meeting_number', $meetingNumber))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                        ->orWhere('nim_nidn', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('meeting_date')
            ->orderByDesc('meeting_number')
            ->paginate(15)
            ->withQueryString();

        return view('dosen-pengampu.attendances.index', [
            'attendances' => $attendances,
            'courses' => $courses,
            'courseId' => $courseId,
            'meetingNumber' => $meetingNumber,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $courses = Course::with(['students' => fn ($q) => $q->orderBy('nim_nidn')])
            ->where('lecturer_id', $request->user()->id)
            ->orderBy('code')
            ->get();

        return view('dosen-pengampu.attendances.create', [
            'courses' => $courses,
            'selectedCourseId' => $request->query('course_id', $courses->first()?->id),
        ]);
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = $request->user()->id;

        $attendance = Attendance::create($data);
        $course = Course::with('semester')->find($attendance->course_id);
        if ($course?->semester) {
            $this->riskService->calculateForStudent($attendance->student_id, $course->semester);
        }

        return redirect()->route('pengampu.attendances.index')
            ->with('success', 'Data presensi berhasil ditambahkan dan risiko mahasiswa diperbarui.');
    }

    public function show(Request $request, Attendance $attendance): View
    {
        $this->ensureLecturerOwnsCourse($attendance->course, $request->user()->id);
        $attendance->load(['course', 'student', 'recorder']);

        return view('dosen-pengampu.attendances.show', [
            'attendance' => $attendance,
        ]);
    }

    public function edit(Request $request, Attendance $attendance): View
    {
        $this->ensureLecturerOwnsCourse($attendance->course, $request->user()->id);

        $courses = Course::with(['students' => fn ($q) => $q->orderBy('nim_nidn')])
            ->where('lecturer_id', $request->user()->id)
            ->orderBy('code')
            ->get();

        return view('dosen-pengampu.attendances.edit', [
            'attendance' => $attendance,
            'courses' => $courses,
        ]);
    }

    public function update(StoreAttendanceRequest $request, Attendance $attendance): RedirectResponse
    {
        $this->ensureLecturerOwnsCourse($attendance->course, $request->user()->id);

        $data = $request->validated();
        $data['recorded_by'] = $request->user()->id;
        $attendance->update($data);

        $course = Course::with('semester')->find($attendance->course_id);
        if ($course?->semester) {
            $this->riskService->calculateForStudent($attendance->student_id, $course->semester);
        }

        return redirect()->route('pengampu.attendances.index')
            ->with('success', 'Data presensi berhasil diperbarui dan risiko mahasiswa disinkronkan.');
    }

    public function destroy(Request $request, Attendance $attendance): RedirectResponse
    {
        $this->ensureLecturerOwnsCourse($attendance->course, $request->user()->id);

        $studentId = $attendance->student_id;
        $semester = $attendance->course?->semester;
        $attendance->delete();

        if ($semester) {
            $this->riskService->calculateForStudent($studentId, $semester);
        }

        return redirect()->route('pengampu.attendances.index')
            ->with('success', 'Data presensi berhasil dihapus.');
    }

    public function batchForm(Request $request, Course $course): View
    {
        $this->ensureLecturerOwnsCourse($course, $request->user()->id);

        $meetingNumber = (int) $request->query('meeting_number', 9);
        $meetingNumber = max(1, min(16, $meetingNumber));

        $students = $course->students()->orderBy('nim_nidn')->get();
        $existing = Attendance::where('course_id', $course->id)
            ->where('meeting_number', $meetingNumber)
            ->get()
            ->keyBy('student_id');

        $defaultDate = $existing->first()?->meeting_date?->format('Y-m-d') ?? now()->format('Y-m-d');

        return view('dosen-pengampu.attendances.batch', [
            'course' => $course,
            'students' => $students,
            'meetingNumber' => $meetingNumber,
            'defaultDate' => $defaultDate,
            'existing' => $existing,
        ]);
    }

    public function batchStore(Request $request, Course $course): RedirectResponse
    {
        $this->ensureLecturerOwnsCourse($course, $request->user()->id);

        $validated = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1', 'max:16'],
            'meeting_date' => ['required', 'date'],
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'entries.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $enrolledIds = $course->students()->pluck('users.id')->all();

        DB::transaction(function () use ($validated, $course, $enrolledIds, $request) {
            foreach ($validated['entries'] as $studentId => $entry) {
                $sid = (int) $studentId;
                if (! in_array($sid, $enrolledIds, true)) {
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'student_id' => $sid,
                        'meeting_number' => (int) $validated['meeting_number'],
                    ],
                    [
                        'meeting_date' => $validated['meeting_date'],
                        'status' => $entry['status'],
                        'notes' => $entry['notes'] ?? null,
                        'recorded_by' => $request->user()->id,
                    ]
                );
            }
        });

        $recalculated = $this->riskService->recalculateForCourse($course);

        return redirect()->route('pengampu.attendances.index', ['course_id' => $course->id])
            ->with('success', "Presensi pertemuan ke-{$validated['meeting_number']} untuk {$course->name} berhasil disimpan ({$recalculated} mahasiswa dihitung ulang risikonya).");
    }

    protected function ensureLecturerOwnsCourse(?Course $course, int $lecturerId): void
    {
        if (! $course || $course->lecturer_id !== $lecturerId) {
            abort(403, 'Anda tidak berhak mengelola mata kuliah ini.');
        }
    }
}
