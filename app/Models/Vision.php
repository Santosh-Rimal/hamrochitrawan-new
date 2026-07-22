<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vision extends Model
{
    protected $fillable = [
    'vision',
];

protected $casts = [
    'vision' => 'array',
];
}
