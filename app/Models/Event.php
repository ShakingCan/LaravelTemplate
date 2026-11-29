<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'code',
        'title',
        'description',
        'category',
        'status',
        'is_featured',
        'starts_at',
        'ends_at',
        'venue',
        'capacity',
        'registered_count',
        'organizer_name',
        'organizer_role',
        'cover_image',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'starts_at'   => 'datetime',
        'ends_at'     => 'datetime',
    ];
}