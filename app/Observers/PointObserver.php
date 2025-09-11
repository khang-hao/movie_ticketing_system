<?php

namespace App\Observers;

use App\Facades\PointFacade;
use App\Models\Point;

class PointObserver
{
    /**
     * Handle the Point "created" event.
     */
    public function created(Point $point): void
    {
        //
    }

    /**
     * Handle the Point "updated" event.
     */
    public function updated(Point $point): void
    {
        $reason = $point->log_reason ?? 'System auto log';

        if ($point->isDirty('points')) {
            $original = $point->getOriginal('points');
            $pointChange = $point->points - $original;

            if($pointChange != 0) {
                PointFacade::log(
                    $point->id,
                    $pointChange > 0 ? 'addition' : 'deduction',
                    abs($pointChange),
                    $reason,
                );
            }
        }
    }

    /**
     * Handle the Point "deleted" event.
     */
    public function deleted(Point $point): void
    {
        //
    }

    /**
     * Handle the Point "restored" event.
     */
    public function restored(Point $point): void
    {
        //
    }

    /**
     * Handle the Point "force deleted" event.
     */
    public function forceDeleted(Point $point): void
    {
        //
    }
}
