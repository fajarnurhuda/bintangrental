<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'title',
        'excerpt',
        'content',
        'image',
        'gallery',
        'read_time',
        'tags',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'tags' => 'array',
        'gallery' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
