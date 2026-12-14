<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuidanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'advisorship_id',
        'consultation_id',
        'advisor_id',
        'student_id',
        'guidance_date',
        'problem_summary',
        'solution_notes',
        'follow_up_plan',
        'risk_level_snapshot',
    ];

    protected $casts = [
        'guidance_date' => 'date',
    ];

    public function advisorship(): BelongsTo
    {
        return $this->belongsTo(Advisorship::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
