<?php

namespace App\Models;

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
        'payment',
        'payment_date',
        'start_date',
        'end_date',
        'validity',
    ];

    protected function casts(): array
    {
        return [
            'payment' => 'decimal:2',
            'payment_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'validity' => 'boolean',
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
}
