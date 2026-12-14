<?php

namespace Tests\Feature;

use App\Models\Advisorship;
use App\Models\Course;
use App\Models\RiskThreshold;
use App\Models\Semester;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@upi.edu')->firstOrFail();
    }

    public function test_admin_can_crud_users_and_cannot_delete_self(): void
    {
        $this->actingAs($this->admin)->get(route('admin.users.index'))->assertStatus(200);

        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'nim_nidn' => '2511999',
            'name' => 'Mahasiswa Baru',
            'email' => 'mhsbaru@upi.edu',
            'phone' => '081211112222',
            'role' => 'mahasiswa',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'mhsbaru@upi.edu')->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.users.update', $created), [
            'nim_nidn' => '2511999',
            'name' => 'Mahasiswa Diubah',
            'email' => 'mhsbaru@upi.edu',
            'role' => 'mahasiswa',
            'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['id' => $created->id, 'name' => 'Mahasiswa Diubah']);

        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);

        // Tidak bisa hapus akun sendiri
        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_crud_and_activate_single_semester(): void
    {
        $this->actingAs($this->admin)->post(route('admin.semesters.store'), [
            'code' => '20262',
            'name' => 'Genap 2026/2027',
            'start_date' => '2027-02-01',
            'end_date' => '2027-06-30',
            'is_active' => 0,
        ])->assertRedirect(route('admin.semesters.index'));

        $newSem = Semester::where('code', '20262')->firstOrFail();

        $this->actingAs($this->admin)->patch(route('admin.semesters.activate', $newSem))
            ->assertRedirect(route('admin.semesters.index'));

        $this->assertEquals(1, Semester::where('is_active', true)->count());
        $this->assertTrue($newSem->fresh()->is_active);
    }

    public function test_admin_can_crud_courses_and_sync_enrollments(): void
    {
        $semester = Semester::active();
        $lecturer = User::where('email', 'pengampu1@upi.edu')->firstOrFail();
        $student = User::where('email', 'tuska@upi.edu')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.courses.store'), [
            'code' => 'IK409',
            'name' => 'Kecerdasan Buatan',
            'sks' => 3,
            'type' => 'teori_praktikum',
            'semester_id' => $semester->id,
            'lecturer_id' => $lecturer->id,
        ])->assertRedirect();

        $course = Course::where('code', 'IK409')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.courses.enroll', $course), [
            'student_ids' => [$student->id],
        ])->assertRedirect(route('admin.courses.show', $course));

        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_admin_can_crud_advisorships_and_thresholds(): void
    {
        $semester = Semester::where('code', '20252')->firstOrFail();
        $advisor = User::where('email', 'dosenwali1@upi.edu')->firstOrFail();
        $student = User::where('email', 'tuska@upi.edu')->firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.advisorships.store'), [
            'advisor_id' => $advisor->id,
            'student_id' => $student->id,
            'semester_id' => $semester->id,
            'status' => 'aktif',
        ])->assertRedirect(route('admin.advisorships.index'));

        $adv = Advisorship::where('semester_id', $semester->id)->where('student_id', $student->id)->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.advisorships.destroy', $adv))
            ->assertRedirect(route('admin.advisorships.index'));

        // Threshold weight sum validation (!== 100)
        $activeThreshold = RiskThreshold::firstOrFail();
        $this->actingAs($this->admin)->put(route('admin.thresholds.update', $activeThreshold), [
            'semester_id' => $activeThreshold->semester_id,
            'min_attendance_safe' => 80,
            'min_attendance_warning' => 65,
            'min_score_safe' => 70,
            'min_score_warning' => 55,
            'attendance_weight' => 50,
            'score_weight' => 60,
        ])->assertSessionHasErrors('score_weight');

        // Recalculate trigger
        $this->actingAs($this->admin)->post(route('admin.thresholds.recalculate', $activeThreshold))
            ->assertRedirect(route('admin.thresholds.index'));
    }
}
