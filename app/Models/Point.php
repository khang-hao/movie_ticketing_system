<?php
//Author: Ng Khang Hao
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Point extends Model
{
    protected $table = 'points';

    protected $fillable = [
        'user_id',
        'points',
    ];
    
    // Temporary log fields for observer
    public $log_reason;
    public $log_from_type;
    public $log_from_id;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }
}
