<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_role',
        'message',
        'rating',
        'avatar_url',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];
}
