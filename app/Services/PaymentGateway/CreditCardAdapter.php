<?php

namespace App\Services\PaymentGateway;

class CreditCardAdapter implements PaymentGatewayInterface
{
    protected $gateway;

    public function __construct(CreditCard $gateway = null)
    {
        $this->gateway = $gateway ?? new CreditCard();
    }

    public function pay(array $data)
    {
        return $this->gateway->charge(
            $data['cardnumber'] ?? '',
            $data['expmonth'] ?? '',
            $data['expyear'] ?? '',
            $data['cvv'] ?? '',
            (float)($data['amount'] ?? 0)
        );
    }
}
