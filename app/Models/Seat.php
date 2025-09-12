<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = [
        'hall_id',
        'seat_row',
        'seat_number',
        'is_available',
    ];

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }
}
