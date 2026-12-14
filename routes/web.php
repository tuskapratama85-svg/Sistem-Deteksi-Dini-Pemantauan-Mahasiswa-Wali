<?php

use App\Http\Controllers\Admin\AdvisorshipController as AdminAdvisorshipController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RiskThresholdController as AdminRiskThresholdController;
use App\Http\Controllers\Admin\SemesterController as AdminSemesterController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DosenPengampu\AssessmentController as PengampuAssessmentController;
use App\Http\Controllers\DosenPengampu\AttendanceController as PengampuAttendanceController;
use App\Http\Controllers\DosenPengampu\DashboardController as PengampuDashboardController;
use App\Http\Controllers\DosenPengampu\ImportController as PengampuImportController;
use App\Http\Controllers\DosenWali\AdviseeController as WaliAdviseeController;
use App\Http\Controllers\DosenWali\ConsultationController as WaliConsultationController;
use App\Http\Controllers\DosenWali\DashboardController as WaliDashboardController;
use App\Http\Controllers\DosenWali\GuidanceLogController as WaliGuidanceLogController;
use App\Http\Controllers\DosenWali\ReportController as WaliReportController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Mahasiswa\ConsultationController as MahasiswaConsultationController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\ReportController as MahasiswaReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| A. Guest & Autentikasi
|--------------------------------------------------------------------------
*/
Route::get('/', [GuestController::class, 'index'])->name('guest.home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| B. Admin Prodi (/admin/*)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin_prodi'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class);
        Route::resource('semesters', AdminSemesterController::class);
        Route::patch('/semesters/{semester}/activate', [AdminSemesterController::class, 'activate'])->name('semesters.activate');

        Route::resource('courses', AdminCourseController::class);
        Route::post('/courses/{course}/enrollments', [AdminCourseController::class, 'syncEnrollments'])->name('courses.enroll');

        Route::resource('advisorships', AdminAdvisorshipController::class);
        Route::resource('thresholds', AdminRiskThresholdController::class);
        Route::post('/thresholds/{threshold}/recalculate', [AdminRiskThresholdController::class, 'recalculate'])->name('thresholds.recalculate');
    });

/*
|--------------------------------------------------------------------------
| C. Dosen Pengampu (/dosen-pengampu/*)
|--------------------------------------------------------------------------
*/
Route::prefix('dosen-pengampu')
    ->name('pengampu.')
    ->middleware(['auth', 'role:dosen_pengampu'])
    ->group(function () {
        Route::get('/dashboard', [PengampuDashboardController::class, 'index'])->name('dashboard');
        Route::resource('attendances', PengampuAttendanceController::class);
        Route::get('/courses/{course}/batch-attendance', [PengampuAttendanceController::class, 'batchForm'])->name('attendances.batch');
        Route::post('/courses/{course}/batch-attendance', [PengampuAttendanceController::class, 'batchStore'])->name('attendances.batch.store');

        Route::resource('assessments', PengampuAssessmentController::class);

        Route::get('/import', [PengampuImportController::class, 'showForm'])->name('import.form');
        Route::post('/import', [PengampuImportController::class, 'import'])->name('import.process');
        Route::get('/import/template/{type}', [PengampuImportController::class, 'downloadTemplate'])->name('import.template');
    });

/*
|--------------------------------------------------------------------------
| D. Dosen Wali (/dosen-wali/*)
|--------------------------------------------------------------------------
*/
Route::prefix('dosen-wali')
    ->name('wali.')
    ->middleware(['auth', 'role:dosen_wali'])
    ->group(function () {
        Route::get('/dashboard', [WaliDashboardController::class, 'index'])->name('dashboard');
        Route::get('/advisees', [WaliAdviseeController::class, 'index'])->name('advisees.index');
        Route::get('/advisees/{student}', [WaliAdviseeController::class, 'show'])->name('advisees.show');
        Route::post('/advisees/{student}/ai-analyze', [WaliAdviseeController::class, 'analyzeWithAi'])->name('advisees.ai');
        Route::patch('/warnings/{warning}/read', [WaliDashboardController::class, 'markWarningRead'])->name('warnings.read');

        Route::get('/consultations', [WaliConsultationController::class, 'index'])->name('consultations.index');
        Route::patch('/consultations/{consultation}', [WaliConsultationController::class, 'updateStatus'])->name('consultations.update');

        Route::resource('guidance-logs', WaliGuidanceLogController::class)->names('logs');
        Route::get('/reports/pdf', [WaliReportController::class, 'exportPdf'])->name('reports.pdf');
    });

/*
|--------------------------------------------------------------------------
| E. Mahasiswa (/mahasiswa/*)
|--------------------------------------------------------------------------
*/
Route::prefix('mahasiswa')
    ->name('mahasiswa.')
    ->middleware(['auth', 'role:mahasiswa'])
    ->group(function () {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/warnings/{warning}/read', [MahasiswaDashboardController::class, 'markWarningRead'])->name('warnings.read');
        Route::resource('consultations', MahasiswaConsultationController::class);
        Route::get('/guidance-logs', [MahasiswaDashboardController::class, 'guidanceLogs'])->name('logs.index');
        Route::get('/reports/pdf', [MahasiswaReportController::class, 'exportPdf'])->name('reports.pdf');
    });
