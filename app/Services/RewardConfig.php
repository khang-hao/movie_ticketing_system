<?php

namespace App\Services;

class RewardConfig
{
    // Hold the single instance
    private static ?RewardConfig $instance = null;

    // Example config values
    private string $currency = 'points';
    private int $defaultCost = 100;

    // Private constructor so nobody can "new RewardConfig()"
    private function __construct() {}

    // Get the only instance
    public static function getInstance(): RewardConfig
    {
        if (static::$instance === null) {
            static::$instance = new RewardConfig();
        }
        return static::$instance;
    }

    // Example getters/setters
    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }

    public function getDefaultCost(): int
    {
        return $this->defaultCost;
    }

    public function setDefaultCost(int $cost): void
    {
        $this->defaultCost = $cost;
    }
}
