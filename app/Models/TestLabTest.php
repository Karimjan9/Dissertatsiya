<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestLabTest extends Model
{
    use HasFactory;

    protected $table = 'tests';

    protected $fillable = [
        'course_id',
        'lesson_id',
        'title',
        'source',
        'level',
        'status',
        'description',
        'topic',
        'duration_minutes',
        'duration',
        'total_score',
        'retry_allowed',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'retry_allowed' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'test_id')->orderBy('position');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(StudentTestAttempt::class, 'test_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
