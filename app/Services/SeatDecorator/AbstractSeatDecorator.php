<?php

namespace App\Services\SeatDecorator;

abstract class AbstractSeatDecorator implements SeatInterface
{
    protected SeatInterface $seat;

    public function __construct(SeatInterface $seat)
    {
        $this->seat = $seat;
    }

    abstract public function getDescription();
}
