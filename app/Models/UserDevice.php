<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDevice extends Model
{
    protected $fillable = [
        'user_id',
        'device_name',
        'device_type',
        'browser',
        'platform',
        'ip_address',
        'fingerprint_hash',
        'last_used_at',
        'trusted',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
            'trusted' => 'boolean',
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
