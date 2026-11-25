<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPayment extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'customer_id',
        'plan_id',
        'customer_plan_request_id',
        'payment',
        'payment_date',
        'payment_method',
        'transaction_reference',
    ];

    protected function casts(): array
    {
        return [
            'payment' => 'decimal:2',
            'payment_date' => 'date',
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

    public function planRequest(): BelongsTo
    {
        return $this->belongsTo(CustomerPlanRequest::class, 'customer_plan_request_id');
    }

    public function refund(): HasOne
    {
        return $this->hasOne(CustomerRefund::class, 'customer_payment_id');
    }
}
