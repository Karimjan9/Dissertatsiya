<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'lesson_id',
        'title',
        'slug',
        'description',
        'statement',
        'input_format',
        'output_format',
        'sample_input',
        'sample_output',
        'constraints',
        'difficulty',
        'topic',
        'time_limit',
        'memory_limit',
        'time_limit_ms',
        'memory_limit_kb',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function testCases(): HasMany
    {
        return $this->hasMany(TaskTestCase::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function acceptedSubmissions(): HasMany
    {
        return $this->hasMany(Submission::class)->where('status', 'Accepted');
    }
}
