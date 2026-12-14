<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EarlyWarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'advisor_id',
        'risk_assessment_id',
        'title',
        'message',
        'severity',
        'is_read_by_advisor',
        'is_read_by_student',
    ];

    protected $casts = [
        'is_read_by_advisor' => 'boolean',
        'is_read_by_student' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function riskAssessment(): BelongsTo
    {
        return $this->belongsTo(RiskAssessment::class);
    }
}
