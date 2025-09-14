<?php
namespace App\Strategies;

class FilterMoviesByTitle implements QueryFilterStrategy
{
    public function applyTo($query, array $filters): void
    {
        $title = trim($filters['search'] ?? '');
        if ($title !== '') {
            $query->where('title', 'like', "%{$title}%");
        }
    }
}
