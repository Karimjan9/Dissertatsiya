<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiTestGeneration extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'teacher_id',
        'test_id',
        'topic',
        'level',
        'language',
        'question_count',
        'question_type',
        'difficulty_balance',
        'status',
        'model',
        'response_id',
        'input_tokens',
        'output_tokens',
        'total_tokens',
        'cached_tokens',
        'moderation_status',
        'security_notes',
        'error_message',
        'prompt',
        'raw_response',
    ];

    protected function casts(): array
    {
        return [
            'raw_response' => 'array',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(TestLabTest::class, 'test_id');
    }
}
