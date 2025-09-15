<?php

namespace App\Services\PaymentGateway;

class OnlineBanking
{
    public function payWithBank(string $bankName, string $accountNumber, float $amount)
    {
        if (empty($bankName) || empty($accountNumber)) {
            throw new \InvalidArgumentException('Invalid bank data');
        }
        return "Paid RM{$amount} via {$bankName} (Acc: {$accountNumber})";
    }
}
