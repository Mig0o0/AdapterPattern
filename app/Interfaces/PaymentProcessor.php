<?php

namespace App\Interfaces;

interface PaymentProcessor{
    public function processPayment($amount);
}