<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRiskScore extends Model
{
    protected $fillable = [
        'user_id',
        'score',
        'level',
        'reasons',
        'recommendation',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'reasons' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
