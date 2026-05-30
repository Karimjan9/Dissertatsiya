<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'status',
        'score',
        'max_score',
        'passed_tests',
        'total_tests',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}
