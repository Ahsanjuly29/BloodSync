<?php

namespace App\Interfaces;

interface PaymentGatewayInterface {
    public function initiate($amount, $transactionId);
    public function execute($request);
    public function queryTransaction($transactionId);
    // Legacy support for previously defined methods
    public function makePayment($amount, $transactionId);
    public function verifyPayment($request);
}
