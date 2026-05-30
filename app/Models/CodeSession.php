<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_key',
        'language',
        'source_code',
        'stdin',
        'stdout',
        'stderr',
        'compile_output',
        'status',
        'time',
        'memory',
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
}
