<?php

namespace App\Services\Payments;

use App\Interfaces\PaymentGatewayInterface;

class ShurjoPayService implements PaymentGatewayInterface {
    public function initiate($amount, $transactionId) {
        return route('payment.mock', ['provider' => 'shurjopay', 'amount' => $amount, 'trxID' => $transactionId]);
    }
    public function execute($request) { return true; }
    public function queryTransaction($transactionId) { return ['status' => 'completed']; }
    public function makePayment($amount, $transactionId) { return $this->initiate($amount, $transactionId); }
    public function verifyPayment($request) { return $this->execute($request); }
}
