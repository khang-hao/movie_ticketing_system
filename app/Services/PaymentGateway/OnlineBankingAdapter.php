<?php

namespace App\Services\PaymentGateway;

class OnlineBankingAdapter implements PaymentGatewayInterface
{
    protected $gateway;

    public function __construct(OnlineBanking $gateway = null)
    {
        $this->gateway = $gateway ?? new OnlineBanking();
    }

    public function pay(array $data)
    {
        return $this->gateway->payWithBank(
            $data['bankName'] ?? '',
            $data['accountNumber'] ?? '',
            (float)($data['amount'] ?? 0)
        );
    }
}
