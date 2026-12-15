<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_role',
        'photo',
        'rating',
        'content',
        'source',
        'reviewed_at',
        'is_featured',
    ];

    protected $casts = [
        'reviewed_at' => 'date',
        'is_featured' => 'boolean',
    ];
}
