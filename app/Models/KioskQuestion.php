<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KioskQuestion extends Model
{
    protected $fillable = [
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getCorrectOptionTextAttribute(): string
    {
        return match (strtoupper((string) $this->correct_option)) {
            'A' => (string) $this->option_a,
            'B' => (string) $this->option_b,
            'C' => (string) $this->option_c,
            'D' => (string) $this->option_d,
            default => '',
        };
    }

    public function getOptionsArrayAttribute(): array
    {
        return [
            $this->option_a,
            $this->option_b,
            $this->option_c,
            $this->option_d,
        ];
    }
}
