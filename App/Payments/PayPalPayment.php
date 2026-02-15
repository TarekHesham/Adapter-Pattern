<?php

namespace App\Payments;

use App\Contracts\PaymentProcessorInterface;

class PayPalPayment implements PaymentProcessorInterface
{
    public function processPayment(int $amount): void
    {
        echo "Processing payment of $amount using PayPal\n";
    }
}
