<?php

namespace App\Adapters;

use App\Contracts\PaymentProcessorInterface;
use App\Payments\StripePayment;

class StripeAdapter implements PaymentProcessorInterface
{
    public function __construct(private StripePayment $stripe) {}

    public function processPayment(int $amount): void
    {
        // Convert dollars to cents
        $cents = $amount * 100;
        $this->stripe->makeCharge($cents);
    }
}
