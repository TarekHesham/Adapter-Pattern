<?php

namespace App\Services;

use App\Contracts\PaymentProcessorInterface;

class PaymentGatewayService
{
    public function __construct(private PaymentProcessorInterface $processor) {}

    public function pay(int $amount): void
    {
        $this->processor->processPayment($amount);
    }
}
