<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonorController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\PaymentConfigController;

Route::get('/test', function() {
    return "API is working!";
});

// Fixed routes based on Network Tab 404 analysis
Route::get('/payment-methods', [PaymentConfigController::class, 'getActiveMethods']);
Route::get('/divisions', [LocationController::class, 'getDivisions']);
Route::get('/emergency-requests', [DonorController::class, 'getEmergencyRequests']);
Route::get('/ready', [DonorController::class, 'getReadyDonors']);
Route::get('/locations/districts/{divisionId}', [LocationController::class, 'getDistricts']);
