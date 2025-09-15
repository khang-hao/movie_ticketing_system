<?php

namespace App\Services\PaymentGateway;

class PaymentGatewayFactory
{
    public static function create(string $method): PaymentGatewayInterface
    {
        switch ($method) {
            case 'card':
                return new CreditCardAdapter();
            case 'ewallet':
                return new EWalletAdapter();
            case 'online_banking':
                return new OnlineBankingAdapter();
            default:
                throw new \InvalidArgumentException("Unsupported payment method: {$method}");
        }
    }
}
