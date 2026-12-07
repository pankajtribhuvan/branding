<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'plan',
        'price',
        'duration_months',
        'max_sms_devices',
        'photo_limit',
        'video_limit',
        'is_ads',
        'is_inquiry_form',
        'is_google_review',
        'is_wp_autoreply',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_months' => 'integer',
            'max_sms_devices' => 'integer',
            'photo_limit' => 'integer',
            'video_limit' => 'integer',
            'is_ads' => 'boolean',
            'is_inquiry_form' => 'boolean',
            'is_google_review' => 'boolean',
            'is_wp_autoreply' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function planRequests(): HasMany
    {
        return $this->hasMany(CustomerPlanRequest::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(CustomerSubscription::class);
    }
}
