<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalDuration extends Model
{
    protected $fillable = [
        'label',
        'package_code',
        'multiplier',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
