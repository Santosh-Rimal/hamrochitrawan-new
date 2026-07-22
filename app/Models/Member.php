<?php

namespace App\Models;

use App\Models\Loan;
use App\Models\Saving;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['name','address','phonenumber','email','image','is_employee','membership_no','citizenship_no','gender','occupation','joined_date','share_amount','status'];
    protected $casts = [ 'is_employee' => 'boolean', 'joined_date' => 'date', 'share_amount' => 'decimal:2', ];

    protected static function booted()
{
    static::created(function ($member) {
        $member->update([
            'membership_no' => 'MEM-' . str_pad($member->id, 5, '0', STR_PAD_LEFT),
        ]);
    });
}


  public function savings()
    {
        return $this->hasMany(Saving::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
