<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'brand_name',
        'short_name',
        'tagline',
        'logo',
        'phone_display',
        'phone_intl',
        'whatsapp_number',
        'email',
        'address',
        'short_address',
        'operating_hours',
        'map_embed_url',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
