<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'selected_answer_ids',
        'answer_text',
        'is_correct',
        'points_awarded',
        'max_points',
    ];

    protected function casts(): array
    {
        return [
            'selected_answer_ids' => 'array',
            'is_correct' => 'boolean',
            'points_awarded' => 'decimal:2',
            'max_points' => 'decimal:2',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(StudentTestAttempt::class, 'attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
