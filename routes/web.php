<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LocationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\BloodSearchController;
use App\Http\Controllers\PaymentDonationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');

Route::get('/search', [BloodSearchController::class, 'index'])->name('search.index');
Route::post('/search/mark-assisted/{user}', [BloodSearchController::class, 'markAssisted'])->name('search.mark_assisted');
Route::post('/search/log-phone-view/{user}', [BloodSearchController::class, 'logPhoneView'])->name('search.log_phone_view');

// Web Route to fetch child locations by parent ID for AJAX requests
Route::get('/locations/{parentId}', [LocationController::class, 'getLocations'])->name('locations.get');

Route::get('/donation', [PaymentDonationController::class, 'create'])->name('donation.create');
Route::post('/donation', [PaymentDonationController::class, 'store'])->name('donation.store');
Route::get('/payment/success', [\App\Http\Controllers\PaymentCallbackController::class, 'success'])->name('payment.success');
Route::get('/payment/fail', [\App\Http\Controllers\PaymentCallbackController::class, 'fail'])->name('payment.fail');
Route::get('/payment/cancel', [\App\Http\Controllers\PaymentCallbackController::class, 'cancel'])->name('payment.cancel');
Route::get('/mock-pg', [\App\Http\Controllers\MockPaymentController::class, 'index'])->name('payment.mock');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/report', [ReportController::class, 'store'])->name('report.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/donor/toggle/{user}', [AdminController::class, 'toggleStatus'])->name('admin.donor.toggle');
    Route::delete('/donor/{user}', [AdminController::class, 'deleteDonor'])->name('admin.donor.delete');
    
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');
    Route::post('/payments/{payment}/verify', [AdminController::class, 'verifyPayment'])->name('admin.payment.verify');
});

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/api/stats', [\App\Http\Controllers\HomeController::class, 'getStats']);
    Route::get('/api/ready-donors', [\App\Http\Controllers\HomeController::class, 'getReadyDonors']);
    Route::get('/api/emergency-requests', function() { return response()->json([]); });
    Route::get('/search/fetch', [BloodSearchController::class, 'fetchDonors'])->name('search.fetch');
});

Route::get('/api/payment-methods', function() {
    try {
        return response()->json(\Illuminate\Support\Facades\DB::table('payment_configs')->where('status', true)->get());
    } catch(\Exception $e) {
        return response()->json([]);
    }
});

Route::view('/offline', 'offline')->name('offline');
