<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehiclePricing extends Model
{
    protected $fillable = [
        'vehicle_id',
        'service_type',
        'package_code',
        'package_label',
        'price',
        'included',
        'excluded',
        'is_active',
    ];

    protected $casts = [
        'included' => 'array',
        'excluded' => 'array',
        'is_active' => 'boolean',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
