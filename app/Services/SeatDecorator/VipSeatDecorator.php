<?php

namespace App\Services\SeatDecorator;

class VipSeatDecorator extends AbstractSeatDecorator
{
    public function getDescription()
    {
        return $this->seat->getDescription() . " [VIP]";
    }

    public function getType()
    {
        return 'vip';
    }
}
