<?php

namespace App\Services\PaymentGateway;

interface PaymentGatewayInterface
{
    public function pay(array $data);
}
