<?php

namespace App\Contracts;

interface PaymentProcessorInterface
{
    public function processPayment(int $amount): void;
}
