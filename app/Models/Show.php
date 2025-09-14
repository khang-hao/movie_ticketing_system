<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Show extends Model
{
    use SoftDeletes;

    protected $fillable = ['movie_id', 'hall_id', 'show_time', 'show_end', 'price'];

    protected $casts = [
        'show_time' => 'datetime',
        'show_end' => 'datetime',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class)->withTrashed();
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingDetails()
    {
        return $this->hasManyThrough(BookingDetail::class, Booking::class);
    }
}
