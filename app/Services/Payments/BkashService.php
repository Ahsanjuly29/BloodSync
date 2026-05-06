<?php

namespace App\Services\Payments;

use App\Interfaces\PaymentGatewayInterface;

class BkashService implements PaymentGatewayInterface {
    public function initiate($amount, $transactionId) {
        return route('payment.mock', ['provider' => 'bkash', 'amount' => $amount, 'trxID' => $transactionId]);
    }
    public function execute($request) { return true; }
    public function queryTransaction($transactionId) { return ['status' => 'completed']; }
    public function makePayment($amount, $transactionId) { return $this->initiate($amount, $transactionId); }
    public function verifyPayment($request) { return $this->execute($request); }
}
