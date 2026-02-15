<?php

/**
 * This file covers the Adapter pattern, based on Refactoring.Guru
 * https://refactoring.guru/design-patterns/adapter/php/example#example-1
 */
interface PaymentProcessorInterface
{
    public function processPayment(int $amount): void;
}

// Current Api
class PayPalPayment implements PaymentProcessorInterface
{
    public function processPayment(int $amount): void
    {
        echo "Processing payment of $amount using PayPal\n";
    }
}

// New Api
class StripePayment
{
    public function makeCharge(int $cents): void
    {
        echo "Processing payment of $cents cents using Stripe\n";
    }
}

// Adapter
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

// Client code same as service !
class PaymentGateway
{
    public function __construct(private PaymentProcessorInterface $processor) {}

    public function pay(int $amount): void
    {
        $this->processor->processPayment($amount);
    }
}

echo "Testing Payment Gateway:\n";
$gateway = new PaymentGateway(new StripeAdapter(new StripePayment()));
$gateway->pay(100);

$gateway = new PaymentGateway(new PayPalPayment());
$gateway->pay(200);
