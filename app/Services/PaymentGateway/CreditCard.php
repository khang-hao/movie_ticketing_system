<?php

namespace App\Services\PaymentGateway;

class CreditCard
{
    public function charge(string $cardNumber, string $expMonth, string $expYear, string $cvv, float $amount)
    {
        if (empty($cardNumber) || empty($expMonth) || empty($expYear) || empty($cvv)) {
            throw new \InvalidArgumentException('Invalid card data');
        }
        
        return "Charged RM{$amount} to card ending " . substr($cardNumber, -4);
    }
}
