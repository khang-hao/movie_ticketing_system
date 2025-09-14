<?php
namespace App\Strategies;

interface QuerySortStrategy
{
    public function applyOrder($query, string $column, string $direction): void;
}
