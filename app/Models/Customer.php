<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    public $incrementing = false;

protected $fillable = [
    'user_id',
    'business_name',
    'business_name2',
    'slug',
    'category',
    'taluka',
    'district',
    'owner_name',
    'designation',
    'tagline',
    'theme',
    'photo',
    'mobile2',
    'whatsapp',
    'website_url',
    'facebook_url',
    'slug_visit_count',
    'direction',
    'instagram_link',
    'youtube_link',
    'mail',
    'address',
    'is_active',
    'is_published',
];
    protected function casts(): array
    {
        return [
            'slug_visit_count' => 'integer',
            'is_active' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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

    public function aboutUs(): HasOne
    {
        return $this->hasOne(CustomerAboutUs::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(CustomerService::class);
    }

    public function photoGalleries(): HasMany
    {
        return $this->hasMany(CustomerPhotoGallery::class);
    }

    public function videoGalleries(): HasMany
    {
        return $this->hasMany(CustomerVideoGallery::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(CustomerInquiry::class);
    }
    public function devices(): HasMany
    {
        return $this->hasMany(CustomerDevice::class);
    }
}
