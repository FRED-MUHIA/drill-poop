<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'location',
        'completed_at',
        'summary',
        'image_url',
        'budget',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'completed_at' => 'date',
        'is_featured' => 'boolean',
    ];
}
