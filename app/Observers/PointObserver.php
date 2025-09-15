<?php
//Author: Ng Khang Hao
namespace App\Observers;

use App\Facades\PointFacade;
use App\Models\Point;
use App\Models\PointTransaction;

class PointObserver
{
    /**
     * Handle the Point "created" event.
     */
    public function created(Point $point): void
    {
        PointTransaction::create([
            'point_id' => $point->id,
            'points_changed' => 100,
            'from_id' => null,
            'from_type' => null,
            'reason' => 'Welcome!',
        ]);
    }

    /**
     * Handle the Point "updated" event.
     */
    public function updated(Point $point): void
    {
        $reason = $point->log_reason ?? 'System auto log';
        $from_id = $point->log_from_id ?? null;
        $from_type = $point->log_from_type ?? null;

        if ($point->isDirty('points')) {
            $original = $point->getOriginal('points');
            $pointChange = $point->points - $original;

            if ($pointChange != 0) {
                PointTransaction::create([
                    'point_id' => $point->id,
                    'points_changed' => $pointChange,
                    'from_id' => $from_id,
                    'from_type' => $from_type,
                    'reason' => $reason,
                ]);
            }
        }
    }
}
