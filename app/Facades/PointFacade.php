<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class PointFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'point';
    }
}
