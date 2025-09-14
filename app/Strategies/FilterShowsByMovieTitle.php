<?php

namespace App\Strategies;

class FilterShowsByMovieTitle implements QueryFilterStrategy
{
    public function applyTo($query, array $filters): void
    {
        $title = trim($filters['search'] ?? '');

        if ($title !== '') {
            $query->whereHas('movie', function ($q) use ($title) {
                $q->where('title', 'like', "%{$title}%");
            });
        }
    }
}
