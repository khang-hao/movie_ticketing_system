<?php

namespace App\Strategies;

class FilterShowsByDateRange implements QueryFilterStrategy
{
    public function applyTo($query, array $filters): void
    {
        $from = $filters['date_from'] ?? null;
        $to   = $filters['date_to']   ?? null;

        if (!empty($from)) {
            $query->whereDate('show_time', '>=', $from);
        }
        if (!empty($to)) {
            $query->whereDate('show_time', '<=', $to);
        }
    }
}
