<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'location',
        'price',
        'bedrooms',
        'bathrooms',
        'sqft',
        'stories',
        'hero_image',
        'description',
        'build_progress',
        'tracker_title',
        'target_quarter',
    ];

    protected $casts = [
        'gallery' => 'array',
        'ai_curated' => 'boolean',
        'price' => 'decimal:2',
    ];
}
