<?php

namespace App\Services;

use App\Models\PointTransaction;

class PointService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function log($pointId, $type, $amount, $reason)
    {
        // Logic to log point transaction
        PointTransaction::create([
            'point_id' => $pointId,
            'points_changed' => $amount,
            'reason' => $reason,
        ]);
    }
}
