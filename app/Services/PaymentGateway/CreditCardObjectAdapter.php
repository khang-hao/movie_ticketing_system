<?php

namespace App\Services\PaymentGateway;

class CreditCardObjectAdapter implements PaymentGatewayInterface
{
    private $creditCard;

    public function __construct(CreditCard $creditCard)
    {
        $this->creditCard = $creditCard;
    }

    public function pay(array $data)
    {
        return $this->creditCard->charge(
            $data['cardnumber'] ?? '',
            $data['expmonth'] ?? '',
            $data['expyear'] ?? '',
            $data['cvv'] ?? '',
            $data['amount'] ?? 0
        );
    }
}
