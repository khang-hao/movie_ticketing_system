<?php
namespace App\Strategies;

interface QueryFilterStrategy
{
    public function applyTo($query, array $filters): void;
}
