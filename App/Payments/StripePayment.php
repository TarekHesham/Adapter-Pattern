<?php

namespace App\Payments;

class StripePayment
{
    public function makeCharge(int $cents): void
    {
        echo "Processing payment of $cents cents using Stripe\n";
    }
}
