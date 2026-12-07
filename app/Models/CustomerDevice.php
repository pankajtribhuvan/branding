<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\PersonalAccessToken;

class CustomerDevice extends Model
{
    use HasUuids;

    protected $fillable = [
        'customer_id',
        'device_id',
        'device_name',
        'device_model',
        'platform',
        'personal_access_token_id',
        'is_active',
        'last_seen_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_seen_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function accessToken(): BelongsTo
    {
        return $this->belongsTo(
            PersonalAccessToken::class,
            'personal_access_token_id'
        );
    }
}