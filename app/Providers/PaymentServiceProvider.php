<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\PaymentGatewayInterface;
use App\Factories\PaymentFactory;
use Illuminate\Http\Request;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, function ($app) {
            $request = $app->make(Request::class);
            // Default to bkash or fallback, ideally injected via factory when making payment
            $provider = $request->provider ?? 'bkash'; 
            return PaymentFactory::create($provider);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
