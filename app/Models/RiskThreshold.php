<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskThreshold extends Model
{
    use HasFactory;

    protected $fillable = [
        'semester_id',
        'min_attendance_safe',
        'min_attendance_warning',
        'min_score_safe',
        'min_score_warning',
        'attendance_weight',
        'score_weight',
        'updated_by',
    ];

    protected $casts = [
        'min_attendance_safe' => 'decimal:2',
        'min_attendance_warning' => 'decimal:2',
        'min_score_safe' => 'decimal:2',
        'min_score_warning' => 'decimal:2',
        'attendance_weight' => 'integer',
        'score_weight' => 'integer',
    ];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
