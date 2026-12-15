<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'brand',
        'category',
        'category_label',
        'year',
        'seats',
        'transmission',
        'transmission_short',
        'fuel',
        'engine',
        'luggage',
        'badge',
        'badge_color',
        'status',
        'self_drive',
        'with_driver',
        'image',
        'gallery',
        'description',
        'features',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'self_drive' => 'boolean',
        'with_driver' => 'boolean',
        'is_active' => 'boolean',
        'gallery' => 'array',
        'features' => 'array',
    ];

    public function pricings(): HasMany
    {
        return $this->hasMany(VehiclePricing::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }
}
