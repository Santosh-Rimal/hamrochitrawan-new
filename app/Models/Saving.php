<?php

namespace App\Models;

use App\Models\Member;
use Illuminate\Database\Eloquent\Model;

class Saving extends Model
{
       protected $fillable = [
        'member_id',
        'amount',
        'transaction_date',
        'saving_type',
        'remarks'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
