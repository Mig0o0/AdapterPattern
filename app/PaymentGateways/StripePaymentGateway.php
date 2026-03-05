<?php 

namespace App\PaymentGateways;

use App\Interfaces\PaymentProcessor;
use App\SDKs\StripeSDK;

class StripePaymentGateway implements PaymentProcessor
{
    public function __construct(
        private StripeSDK $stripe
    ){}

    public function processPayment($amount)
    {
        $this->stripe->createIntent($amount);

        $this->stripe->pay();

        return 'Payment processed successfully';
    }
}