<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_key',
        'task_id',
        'language',
        'source_code',
        'code',
        'stdin',
        'stdout',
        'stderr',
        'compile_output',
        'status',
        'time',
        'execution_time',
        'memory',
        'memory_used',
        'score',
        'max_score',
        'passed_tests',
        'total_tests',
        'attempt_number',
        'execution_driver',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'executed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function testResults(): HasMany
    {
        return $this->hasMany(SubmissionTestResult::class);
    }

    public function result(): HasMany
    {
        return $this->hasMany(SubmissionResult::class);
    }
}
