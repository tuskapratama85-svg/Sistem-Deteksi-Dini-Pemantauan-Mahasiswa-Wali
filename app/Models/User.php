<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN_PRODI = 'admin_prodi';
    public const ROLE_DOSEN_WALI = 'dosen_wali';
    public const ROLE_DOSEN_PENGAMPU = 'dosen_pengampu';
    public const ROLE_MAHASISWA = 'mahasiswa';

    protected $fillable = [
        'nim_nidn',
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'lecturer_id');
    }

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_enrollments', 'student_id', 'course_id')
            ->withTimestamps();
    }

    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class, 'student_id');
    }

    public function adviseeRelations(): HasMany
    {
        return $this->hasMany(Advisorship::class, 'advisor_id');
    }

    public function advisorships(): HasMany
    {
        return $this->hasMany(Advisorship::class, 'student_id');
    }

    public function advisorship(): HasOne
    {
        return $this->hasOne(Advisorship::class, 'student_id')->where('status', 'aktif');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'student_id');
    }

    public function riskAssessments(): HasMany
    {
        return $this->hasMany(RiskAssessment::class, 'student_id');
    }

    public function consultationsAsStudent(): HasMany
    {
        return $this->hasMany(Consultation::class, 'student_id');
    }

    public function consultationsAsAdvisor(): HasMany
    {
        return $this->hasMany(Consultation::class, 'advisor_id');
    }

    public function guidanceLogsAsStudent(): HasMany
    {
        return $this->hasMany(GuidanceLog::class, 'student_id');
    }

    public function guidanceLogsAsAdvisor(): HasMany
    {
        return $this->hasMany(GuidanceLog::class, 'advisor_id');
    }

    public function earlyWarnings(): HasMany
    {
        return $this->hasMany(EarlyWarning::class, 'student_id');
    }

    public function advisorWarnings(): HasMany
    {
        return $this->hasMany(EarlyWarning::class, 'advisor_id');
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_PRODI => 'admin.dashboard',
            self::ROLE_DOSEN_WALI => 'wali.dashboard',
            self::ROLE_DOSEN_PENGAMPU => 'pengampu.dashboard',
            self::ROLE_MAHASISWA => 'mahasiswa.dashboard',
            default => 'guest.home',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_PRODI => 'Admin Prodi',
            self::ROLE_DOSEN_WALI => 'Dosen Wali',
            self::ROLE_DOSEN_PENGAMPU => 'Dosen Pengampu',
            self::ROLE_MAHASISWA => 'Mahasiswa',
            default => 'Pengguna',
        };
    }
}
