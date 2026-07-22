<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Share extends Model
{
   protected $fillable = [
        'member_id',
        'share_no',
        'quantity',
        'share_rate',
        'total_amount',
        'purchase_date',
        'status',
        'remarks',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
