<?php

namespace App\Services;

use App\Models\Advisorship;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\EarlyWarning;
use App\Models\RiskAssessment;
use App\Models\RiskThreshold;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Support\Collection;

class RiskCalculationService
{
    /**
     * Hitung ulang status risiko seorang mahasiswa pada semester tertentu.
     */
    public function calculateForStudent(User|int $student, Semester|int|null $semester = null): ?RiskAssessment
    {
        $studentModel = $student instanceof User ? $student : User::find($student);
        if (! $studentModel || $studentModel->role !== User::ROLE_MAHASISWA) {
            return null;
        }

        $semesterModel = match (true) {
            $semester instanceof Semester => $semester,
            is_int($semester) => Semester::find($semester),
            default => Semester::active(),
        };

        if (! $semesterModel) {
            return null;
        }

        $threshold = $this->resolveThreshold($semesterModel->id);
        $breakdown = $this->getCourseBreakdown($studentModel, $semesterModel);

        $attendanceRate = $this->computeOverallAttendanceRate($studentModel->id, $breakdown);
        $averageScore = $this->computeOverallAverageScore($breakdown);

        $attendanceDeficit = max(0.0, 100.0 - $attendanceRate);
        $scoreDeficit = max(0.0, 100.0 - $averageScore);

        $riskScore = round(
            (($threshold->attendance_weight / 100) * $attendanceDeficit)
            + (($threshold->score_weight / 100) * $scoreDeficit),
            2
        );

        $riskLevel = $this->classifyRiskLevel($attendanceRate, $averageScore, $threshold);

        $riskAssessment = RiskAssessment::updateOrCreate(
            [
                'student_id' => $studentModel->id,
                'semester_id' => $semesterModel->id,
            ],
            [
                'attendance_rate' => $attendanceRate,
                'average_score' => $averageScore,
                'risk_score' => $riskScore,
                'risk_level' => $riskLevel,
                'calculated_at' => now(),
            ]
        );

        $this->maybeTriggerEarlyWarning($studentModel, $semesterModel, $riskAssessment, $breakdown, $threshold);

        return $riskAssessment;
    }

    /**
     * Hitung ulang risiko semua mahasiswa pada suatu mata kuliah.
     */
    public function recalculateForCourse(Course $course): int
    {
        $semester = $course->semester;
        if (! $semester) {
            return 0;
        }

        $students = $course->students()->where('is_active', true)->get();
        $count = 0;

        foreach ($students as $student) {
            if ($this->calculateForStudent($student, $semester)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Hitung ulang risiko seluruh mahasiswa aktif pada suatu semester.
     */
    public function recalculateForSemester(Semester $semester): int
    {
        $studentIds = User::query()
            ->where('role', User::ROLE_MAHASISWA)
            ->where('is_active', true)
            ->where(function ($query) use ($semester) {
                $query->whereHas('enrolledCourses', fn ($q) => $q->where('semester_id', $semester->id))
                    ->orWhereHas('advisorships', fn ($q) => $q->where('semester_id', $semester->id));
            })
            ->pluck('id');

        $students = User::whereIn('id', $studentIds)->get();
        $count = 0;

        foreach ($students as $student) {
            if ($this->calculateForStudent($student, $semester)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Rincian metrik kehadiran & nilai berkala per mata kuliah di semester tertentu.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCourseBreakdown(User $student, Semester $semester): array
    {
        $courses = $student->enrolledCourses()
            ->where('semester_id', $semester->id)
            ->with('lecturer:id,name')
            ->orderBy('code')
            ->get();

        if ($courses->isEmpty()) {
            return [];
        }

        $courseIds = $courses->pluck('id');

        $attendancesByCourse = Attendance::where('student_id', $student->id)
            ->whereIn('course_id', $courseIds)
            ->get()
            ->groupBy('course_id');

        $assessmentsByCourse = Assessment::where('student_id', $student->id)
            ->whereIn('course_id', $courseIds)
            ->orderBy('id')
            ->get()
            ->groupBy('course_id');

        $breakdown = [];

        foreach ($courses as $course) {
            /** @var Collection<int, Attendance> $attList */
            $attList = $attendancesByCourse->get($course->id, collect());
            $totalMeetings = $attList->count();
            $hadir = $attList->where('status', 'hadir')->count();
            $izin = $attList->where('status', 'izin')->count();
            $sakit = $attList->where('status', 'sakit')->count();
            $alpa = $attList->where('status', 'alpa')->count();

            $courseAttendanceRate = $totalMeetings > 0
                ? round((($hadir + (0.5 * ($izin + $sakit))) / $totalMeetings) * 100, 2)
                : 100.00;

            /** @var Collection<int, Assessment> $assList */
            $assList = $assessmentsByCourse->get($course->id, collect());
            $courseAverageScore = $this->calculateWeightedCourseScore($assList);

            $breakdown[] = [
                'course_id' => $course->id,
                'course_code' => $course->code,
                'course_name' => $course->name,
                'sks' => $course->sks,
                'type' => $course->typeLabel(),
                'lecturer_name' => $course->lecturer?->name ?? '-',
                'total_meetings' => $totalMeetings,
                'hadir' => $hadir,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'attendance_rate' => $courseAttendanceRate,
                'assessments_count' => $assList->count(),
                'average_score' => $courseAverageScore,
                'has_assessments' => $assList->isNotEmpty(),
                'has_attendances' => $totalMeetings > 0,
                'assessments' => $assList->map(fn (Assessment $a) => [
                    'type' => $a->typeLabel(),
                    'title' => $a->title,
                    'score' => (float) $a->score,
                    'weight' => (float) $a->weight,
                ])->values()->all(),
            ];
        }

        return $breakdown;
    }

    public function resolveThreshold(int $semesterId): RiskThreshold
    {
        return RiskThreshold::where('semester_id', $semesterId)->first()
            ?? new RiskThreshold([
                'semester_id' => $semesterId,
                'min_attendance_safe' => 80.00,
                'min_attendance_warning' => 65.00,
                'min_score_safe' => 70.00,
                'min_score_warning' => 55.00,
                'attendance_weight' => 40,
                'score_weight' => 60,
            ]);
    }

    protected function computeOverallAttendanceRate(int $studentId, array $breakdown): float
    {
        $courseIds = collect($breakdown)->pluck('course_id');
        if ($courseIds->isEmpty()) {
            return 100.00;
        }

        $attendances = Attendance::where('student_id', $studentId)
            ->whereIn('course_id', $courseIds)
            ->get();

        $total = $attendances->count();
        if ($total === 0) {
            return 100.00;
        }

        $hadir = $attendances->where('status', 'hadir')->count();
        $izinSakit = $attendances->whereIn('status', ['izin', 'sakit'])->count();

        return round((($hadir + (0.5 * $izinSakit)) / $total) * 100, 2);
    }

    protected function computeOverallAverageScore(array $breakdown): float
    {
        $coursesWithScores = collect($breakdown)->filter(fn ($row) => $row['has_assessments']);
        if ($coursesWithScores->isEmpty()) {
            return 100.00;
        }

        return round((float) $coursesWithScores->avg('average_score'), 2);
    }

    protected function calculateWeightedCourseScore(Collection $assessments): float
    {
        if ($assessments->isEmpty()) {
            return 100.00;
        }

        $totalWeight = (float) $assessments->sum('weight');
        if ($totalWeight <= 0) {
            return round((float) $assessments->avg('score'), 2);
        }

        $weightedSum = $assessments->sum(fn (Assessment $a) => ((float) $a->score) * ((float) $a->weight));

        return round($weightedSum / $totalWeight, 2);
    }

    protected function classifyRiskLevel(float $attendanceRate, float $averageScore, RiskThreshold $threshold): string
    {
        if ($attendanceRate < (float) $threshold->min_attendance_warning || $averageScore < (float) $threshold->min_score_warning) {
            return 'kritis';
        }

        if ($attendanceRate < (float) $threshold->min_attendance_safe || $averageScore < (float) $threshold->min_score_safe) {
            return 'perlu_perhatian';
        }

        return 'aman';
    }

    protected function maybeTriggerEarlyWarning(
        User $student,
        Semester $semester,
        RiskAssessment $riskAssessment,
        array $breakdown,
        RiskThreshold $threshold
    ): void {
        if (! in_array($riskAssessment->risk_level, ['perlu_perhatian', 'kritis'], true)) {
            return;
        }

        $severity = $riskAssessment->risk_level === 'kritis' ? 'critical' : 'warning';

        $recentExists = EarlyWarning::where('risk_assessment_id', $riskAssessment->id)
            ->where('severity', $severity)
            ->where(function ($q) {
                $q->where('is_read_by_advisor', false)
                    ->orWhere('is_read_by_student', false);
            })
            ->where('created_at', '>=', now()->subHours(24))
            ->exists();

        if ($recentExists) {
            return;
        }

        $advisorship = Advisorship::where('student_id', $student->id)
            ->where('semester_id', $semester->id)
            ->where('status', 'aktif')
            ->first();

        $flaggedCourses = collect($breakdown)
            ->filter(function ($row) use ($threshold) {
                return ($row['has_attendances'] && $row['attendance_rate'] < (float) $threshold->min_attendance_safe)
                    || ($row['has_assessments'] && $row['average_score'] < (float) $threshold->min_score_safe);
            })
            ->pluck('course_name')
            ->values()
            ->all();

        $courseText = ! empty($flaggedCourses)
            ? ' Mata kuliah terdampak: ' . implode(', ', $flaggedCourses) . '.'
            : '';

        $title = $severity === 'critical'
            ? "Peringatan Kritis: {$student->name} ({$student->nim_nidn})"
            : "Perlu Perhatian: {$student->name} ({$student->nim_nidn})";

        $message = sprintf(
            'Status risiko akademik %s pada semester %s. Kehadiran rata-rata %.1f%% dan rata-rata nilai berkala %.1f.%s',
            $riskAssessment->riskLevelLabel(),
            $semester->name,
            (float) $riskAssessment->attendance_rate,
            (float) $riskAssessment->average_score,
            $courseText
        );

        EarlyWarning::create([
            'student_id' => $student->id,
            'advisor_id' => $advisorship?->advisor_id,
            'risk_assessment_id' => $riskAssessment->id,
            'title' => $title,
            'message' => $message,
            'severity' => $severity,
            'is_read_by_advisor' => false,
            'is_read_by_student' => false,
        ]);
    }
}
