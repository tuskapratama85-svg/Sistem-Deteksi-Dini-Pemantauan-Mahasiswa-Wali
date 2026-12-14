<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourseRequest;
use App\Models\Course;
use App\Models\Semester;
use App\Models\User;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $search = trim((string) $request->query('q'));

        $courses = Course::with(['semester:id,name,is_active', 'lecturer:id,name,nim_nidn'])
            ->withCount('students')
            ->when($semesterId, fn ($q) => $q->where('semester_id', $semesterId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'semesters' => Semester::orderByDesc('code')->get(),
            'semesterId' => $semesterId,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.create', [
            'semesters' => Semester::orderByDesc('code')->get(),
            'lecturers' => User::where('role', User::ROLE_DOSEN_PENGAMPU)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = Course::create($request->validated());

        return redirect()->route('admin.courses.show', $course)
            ->with('success', "Mata kuliah {$course->name} berhasil dibuat. Silakan daftarkan peserta kelas.");
    }

    public function show(Course $course): View
    {
        $course->load(['semester', 'lecturer', 'students' => fn ($q) => $q->orderBy('nim_nidn')]);
        $allStudents = User::where('role', User::ROLE_MAHASISWA)
            ->where('is_active', true)
            ->orderBy('nim_nidn')
            ->get();

        return view('admin.courses.show', [
            'course' => $course,
            'allStudents' => $allStudents,
            'enrolledIds' => $course->students->pluck('id')->all(),
        ]);
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', [
            'course' => $course,
            'semesters' => Semester::orderByDesc('code')->get(),
            'lecturers' => User::where('role', User::ROLE_DOSEN_PENGAMPU)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()->route('admin.courses.index')
            ->with('success', "Mata kuliah {$course->name} berhasil diperbarui.");
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function syncEnrollments(Request $request, Course $course, RiskCalculationService $riskService): RedirectResponse
    {
        $validated = $request->validate([
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => [
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_MAHASISWA),
            ],
        ]);

        $studentIds = $validated['student_ids'] ?? [];
        $previousIds = $course->students()->pluck('users.id')->all();

        $course->students()->sync($studentIds);

        $affectedIds = array_unique(array_merge($previousIds, $studentIds));
        $semester = $course->semester;
        if ($semester) {
            foreach ($affectedIds as $studentId) {
                $riskService->calculateForStudent((int) $studentId, $semester);
            }
        }

        return redirect()->route('admin.courses.show', $course)
            ->with('success', 'Daftar peserta mata kuliah berhasil disinkronkan (' . count($studentIds) . ' mahasiswa).');
    }
}
