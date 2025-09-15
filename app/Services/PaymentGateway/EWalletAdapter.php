<?php

namespace App\Services\PaymentGateway;

class EWalletAdapter implements PaymentGatewayInterface
{
    protected $gateway;

    public function __construct(EWallet $gateway = null)
    {
        $this->gateway = $gateway ?? new EWallet();
    }

    public function pay(array $data)
    {
        return $this->gateway->transfer(
            $data['provider'] ?? '',
            $data['phone'] ?? '',
            (float)($data['amount'] ?? 0)
        );
    }
}
