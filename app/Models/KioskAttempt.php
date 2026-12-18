<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KioskAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'attempt_token',
        'participant_name',
        'participant_phone',
        'participant_place',
        'status',
        'started_at',
        'submitted_at',
        'started_at_ms',
        'submitted_at_ms',
        'duration_ms',
        'score',
        'correct_count',
        'question_ids',
        'answers',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'started_at_ms' => 'integer',
        'submitted_at_ms' => 'integer',
        'duration_ms' => 'integer',
        'score' => 'integer',
        'correct_count' => 'integer',
        'question_ids' => 'array',
        'answers' => 'array',
    ];

    public function getFormattedDurationAttribute(): string
    {
        if ($this->duration_ms === null) {
            return '—';
        }

        $totalSeconds = $this->duration_ms / 1000;
        if ($totalSeconds < 60) {
            return number_format($totalSeconds, 2) . 's';
        }

        $mins = floor($totalSeconds / 60);
        $secs = $totalSeconds - ($mins * 60);

        return sprintf('%dm %05.2fs', $mins, $secs);
    }
}
