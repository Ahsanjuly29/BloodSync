<?php

namespace App\Factories;

use App\Services\Payments\BkashService;
use App\Services\Payments\NagadService;
use App\Services\Payments\ShurjoPayService;
use App\Services\Payments\PipraPayService;

class PaymentFactory {
    public static function create($provider) {
        return match ($provider) {
            'bkash' => new BkashService(),
            'nagad' => new NagadService(),
            'shurjopay' => new ShurjoPayService(),
            'piprapay' => new PipraPayService(),
            default => throw new \Exception("Unsupported Payment Gateway"),
        };
    }
}
