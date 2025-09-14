<?php
namespace App\Strategies;

class OrderByColumn implements QuerySortStrategy
{
    public function applyOrder($query, string $column, string $direction): void
    {
        $query->orderBy($column, $direction);
    }
}
