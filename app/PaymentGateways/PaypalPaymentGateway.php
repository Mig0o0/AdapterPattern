<?php 

namespace App\PaymentGateways;

use App\Interfaces\PaymentProcessor;
use App\SDKs\PaypalSDK;

class PaypalPaymentGateway implements PaymentProcessor{
    public function __construct(
        private PaypalSDK $paypal
    ){}

    public function processPayment($amount)
    {
        $this->paypal->createSession($amount);

        $this->paypal->createOrder();

        $this->paypal->payOrder();

        return 'Payment processed successfully';
    }
}