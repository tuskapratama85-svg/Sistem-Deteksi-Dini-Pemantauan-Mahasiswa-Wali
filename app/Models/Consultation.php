<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'advisorship_id',
        'student_id',
        'advisor_id',
        'requested_date',
        'requested_time',
        'topic',
        'description',
        'status',
        'advisor_notes',
    ];

    protected $casts = [
        'requested_date' => 'date',
    ];

    public function advisorship(): BelongsTo
    {
        return $this->belongsTo(Advisorship::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }

    public function guidanceLog(): HasOne
    {
        return $this->hasOne(GuidanceLog::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            default => ucfirst($this->status),
        };
    }
}
