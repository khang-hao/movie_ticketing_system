<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserVoucher extends Model
{
    protected $fillable = [
        'user_id',
        'discount_id',
        'claimed_at',
        'status',
        'used_at',
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function discount()
    {
        return $this->belongsTo(\App\Models\DiscountCode::class, 'discount_id');
    }
}
