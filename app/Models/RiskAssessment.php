<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiskAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester_id',
        'attendance_rate',
        'average_score',
        'risk_score',
        'risk_level',
        'ai_summary',
        'ai_recommendation',
        'ai_generated_at',
        'calculated_at',
    ];

    protected $casts = [
        'attendance_rate' => 'decimal:2',
        'average_score' => 'decimal:2',
        'risk_score' => 'decimal:2',
        'ai_generated_at' => 'datetime',
        'calculated_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function earlyWarnings(): HasMany
    {
        return $this->hasMany(EarlyWarning::class);
    }

    public function riskLevelLabel(): string
    {
        return match ($this->risk_level) {
            'aman' => 'Aman',
            'perlu_perhatian' => 'Perlu Perhatian',
            'kritis' => 'Kritis',
            default => ucfirst($this->risk_level),
        };
    }
}
