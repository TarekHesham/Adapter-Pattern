<?php

require_once __DIR__ . '/autoload.php';

use App\Adapters\StripeAdapter;
use App\Payments\PayPalPayment;
use App\Payments\StripePayment;
use App\Services\PaymentGatewayService;

// Client code
echo "Testing Payment Gateway:\n";
$gateway = new PaymentGatewayService(new StripeAdapter(new StripePayment()));
$gateway->pay(100);

$gateway = new PaymentGatewayService(new PayPalPayment());
$gateway->pay(200);
