<?php

namespace App\Services\SeatDecorator;

class WheelchairSeatDecorator extends AbstractSeatDecorator
{
    public function getDescription()
    {
        return $this->seat->getDescription() . " [Wheelchair Accessible]";
    }

    public function getType()
    {
        return 'oku';
    }
}
