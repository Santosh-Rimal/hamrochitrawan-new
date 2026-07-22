<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Committy extends Model
{
 protected $fillable = [
        'committee_type',
        'name',
        'position',
        'image',
        'short_description',
        'facebook',
        'instagram',
        'twitter',
        'threads',
    ];
}
