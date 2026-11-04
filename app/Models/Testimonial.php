<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['visitor_name', 'content', 'rating', 'is_active'];

    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
    ];
}
