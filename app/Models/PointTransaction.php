<?php
//Author: Ng Khang Hao
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointTransaction extends Model
{
    protected $table = 'point_transactions';

    protected $fillable = [
        'point_id',
        'points_changed',
        'from_type',
        'from_id',
        'reason',
    ];

    public function point()
    {
        return $this->belongsTo(Point::class);
    }

    public function scopeAddedLast30Days($query)
    {
        return $query->where('points_changed', '>', 0)
                    ->where('created_at', '>=', now()->subDays(30));
    }

    public function scopeDeductedLast30Days($query)
    {
        return $query->where('points_changed', '<', 0)
                    ->where('created_at', '>=', now()->subDays(30));
    }
}
