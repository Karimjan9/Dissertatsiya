<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskTestCase extends Model
{
    use HasFactory;

    protected $table = 'test_cases';

    protected $fillable = [
        'task_id',
        'input_data',
        'expected_output',
        'is_hidden',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'is_hidden' => 'boolean',
            'score' => 'decimal:2',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(SubmissionTestResult::class, 'test_case_id');
    }
}
