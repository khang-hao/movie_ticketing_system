<?php

namespace App\Services\PaymentGateway;

class EWallet
{
    public function transfer(string $provider, string $phone, float $amount)
    {
        if (empty($provider) || empty($phone)) {
            throw new \InvalidArgumentException('Invalid e-wallet data');
        }
        return "Transferred RM{$amount} via {$provider} ({$phone})";
    }
}
