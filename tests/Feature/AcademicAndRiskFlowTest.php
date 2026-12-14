<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\RiskAssessment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AcademicAndRiskFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $pengampu1;
    protected User $pengampu2;
    protected Course $course1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->pengampu1 = User::where('email', 'pengampu1@upi.edu')->firstOrFail();
        $this->pengampu2 = User::where('email', 'pengampu2@upi.edu')->firstOrFail();
        $this->course1 = Course::where('code', 'IK301')->firstOrFail();
    }

    public function test_lecturer_cannot_access_other_lecturers_course(): void
    {
        $this->actingAs($this->pengampu2)
            ->get(route('pengampu.attendances.batch', $this->course1))
            ->assertStatus(403);
    }

    public function test_attendance_and_assessment_crud_recalculate_risk_automatically(): void
    {
        $student = User::where('email', 'tuska@upi.edu')->firstOrFail();

        // Batch attendance meeting 9
        $this->actingAs($this->pengampu1)->post(route('pengampu.attendances.batch.store', $this->course1), [
            'meeting_number' => 9,
            'meeting_date' => '2026-11-10',
            'entries' => [
                $student->id => ['status' => 'alpa', 'notes' => 'Uji hitung ulang'],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'course_id' => $this->course1->id,
            'student_id' => $student->id,
            'meeting_number' => 9,
            'status' => 'alpa',
        ]);

        // Assessment create -> update -> delete
        $this->actingAs($this->pengampu1)->post(route('pengampu.assessments.store'), [
            'course_id' => $this->course1->id,
            'student_id' => $student->id,
            'type' => 'kuis',
            'title' => 'Kuis Tambahan',
            'score' => 95,
            'weight' => 10,
        ])->assertRedirect(route('pengampu.assessments.index'));

        $assessment = Assessment::where('title', 'Kuis Tambahan')->where('student_id', $student->id)->firstOrFail();

        $this->actingAs($this->pengampu1)->put(route('pengampu.assessments.update', $assessment), [
            'course_id' => $this->course1->id,
            'student_id' => $student->id,
            'type' => 'kuis',
            'title' => 'Kuis Tambahan',
            'score' => 92,
            'weight' => 10,
        ])->assertRedirect(route('pengampu.assessments.index'));

        $this->actingAs($this->pengampu1)->delete(route('pengampu.assessments.destroy', $assessment))
            ->assertRedirect(route('pengampu.assessments.index'));

        $this->assertNotNull(RiskAssessment::where('student_id', $student->id)->first());
    }

    public function test_csv_import_processes_valid_rows_and_reports_invalid_rows(): void
    {
        $csvContent = implode("\n", [
            'nim,meeting_number,meeting_date,status,notes',
            '2511362,10,2026-11-17,hadir,Hadir tepat waktu',
            '9999999,10,2026-11-17,hadir,NIM tidak ada',
        ]);

        $file = UploadedFile::fake()->createWithContent('presensi.csv', $csvContent);

        $response = $this->actingAs($this->pengampu1)->post(route('pengampu.import.process'), [
            'import_type' => 'attendance',
            'course_id' => $this->course1->id,
            'file' => $file,
        ]);

        $response->assertRedirect(route('pengampu.import.form'));
        $response->assertSessionHas('import_result', function ($result) {
            return $result['success_count'] === 1 && count($result['failed_rows']) === 1;
        });

        $tuska = User::where('nim_nidn', '2511362')->firstOrFail();
        $this->assertTrue(
            Attendance::where('course_id', $this->course1->id)
                ->where('student_id', $tuska->id)
                ->where('meeting_number', 10)
                ->exists()
        );
    }
}
