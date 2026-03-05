<?php 

namespace App\SDKs;

use Illuminate\Support\Facades\Log;

class PaypalSDK{
    public float $amount;

    public function createSession($amount){
        $this->amount = $amount;
        Log::info('Paypal SDK: Creating session');
    }

    public function createOrder(){
        Log::info('Paypal SDK: Creating order');
    }

    public function payOrder(){
        Log::info('Paypal SDK: Paying order ( ' . $this->amount . ' )');
    }
}