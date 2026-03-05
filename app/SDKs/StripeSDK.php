<?php 

namespace App\SDKs;

use Illuminate\Support\Facades\Log;

class StripeSDK{
    private float $amount;

    public function createIntent($amount){
        $this->amount = $amount;
        Log::info('StripeSDK: createIntent');
    }

    public function pay(){
        Log::info('StripeSDK: Amount Paid ( ' . $this->amount . ' )');
    }
}