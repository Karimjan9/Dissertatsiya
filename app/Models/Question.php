<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    public const SINGLE_CHOICE = 'single_choice';
    public const MULTIPLE_CHOICE = 'multiple_choice';
    public const TRUE_FALSE = 'true_false';
    public const FILL_BLANK = 'fill_blank';
    public const CODE_OUTPUT = 'code_output_prediction';
    public const CODE_ERROR = 'code_error_finding';

    protected $fillable = [
        'test_id',
        'type',
        'topic',
        'question_text',
        'code_snippet',
        'points',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'decimal:2',
        ];
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(TestLabTest::class, 'test_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class)->orderBy('position');
    }
}
