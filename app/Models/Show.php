<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    protected $fillable = [
        'movie_id',
        'hall_id',
        'show_time',
        'show_end',
        'price'
    ];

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
        return $this->belongsTo(Hall::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
