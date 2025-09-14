<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hall extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'total_seats',
    ];

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function shows()
    {
        return $this->hasMany(Show::class);
    }

    public function getRowsCountAttribute()
    {
        return $this->seats->pluck('seat_row')->unique()->count();
    }

    public function getSeatsPerRowAttribute()
    {
        return $this->seats
            ->groupBy('seat_row')
            ->first()
            ?->count() ?? 0;
    }
}
