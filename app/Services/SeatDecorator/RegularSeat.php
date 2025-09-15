<?php

namespace App\Services\SeatDecorator;

class RegularSeat implements SeatInterface
{
    private $row;
    private $number;

    public function __construct($row, $number)
    {
        $this->row = $row;
        $this->number = $number;
    }

    public function getDescription()
    {
        return "Seat {$this->row}{$this->number} (Regular)";
    }

    public function getType()
    {
        return 'regular';
    }
}
