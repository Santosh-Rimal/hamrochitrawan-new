<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'organization',
        'slogan',
        'established',
        'address',
        'phone',
        'email',
        'website',
        'chairman',
        'manager',
        'mission',
        'images',
        'vision',
        'objectives',
        'description',
    ];

    protected $casts = [
    'objectives' => 'array',
    'images' => 'array',
];
}
