<?php

namespace App\Http\Controllers\DosenPengampu;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $lecturer = $request->user();
        $activeSemester = Semester::active();

        $courses = Course::with(['semester:id,name'])
            ->withCount(['students', 'attendances', 'assessments'])
            ->where('lecturer_id', $lecturer->id)
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->orderBy('code')
            ->get();

        $totalStudents = $courses->sum('students_count');
        $totalAttendances = $courses->sum('attendances_count');
        $totalAssessments = $courses->sum('assessments_count');

        return view('dosen-pengampu.dashboard', [
            'activeSemester' => $activeSemester,
            'courses' => $courses,
            'stats' => [
                'total_courses' => $courses->count(),
                'total_students' => $totalStudents,
                'total_attendances' => $totalAttendances,
                'total_assessments' => $totalAssessments,
            ],
        ]);
    }
}
