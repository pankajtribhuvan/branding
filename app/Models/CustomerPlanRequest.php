<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomerPlanRequest extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'customer_id',
        'plan_id',
        'plan_price',
        'discount_amount',
        'discount_reason',
        'status',
        'admin_remarks',
        'request_type',
        'upgrade_from_subscription_id',
        'upgrade_credit',
    ];

    protected function casts(): array
    {
        return [
            'plan_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'upgrade_credit' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(CustomerPayment::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(CustomerSubscription::class);
    }

    public function upgradeFromSubscription(): BelongsTo
    {
        return $this->belongsTo(
            CustomerSubscription::class,
            'upgrade_from_subscription_id'
        );
    }
}
