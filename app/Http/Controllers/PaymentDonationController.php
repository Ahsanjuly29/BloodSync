<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentDonation;
use App\Factories\PaymentFactory;
use Illuminate\Support\Str;

class PaymentDonationController extends Controller
{
    public function create()
    {
        return view('donation.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|string|in:bkash,nagad,shurjopay,piprapay',
        ]);

        $transactionId = 'TXN-' . strtoupper(Str::random(10));

        // Create pending donation record
        $donation = PaymentDonation::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $transactionId,
            'status' => 'pending',
        ]);

        try {
            // Get gateway from factory
            $gateway = PaymentFactory::create($request->payment_method);
            
            // Initiate payment and get redirection URL
            // In a real scenario, this would return a URL from the PG API
            $paymentUrl = $gateway->initiate($request->amount, $transactionId);

            // Since we are in sandbox/demo, let's simulate the redirection
            // Normally: return redirect()->away($paymentUrl);
            
            // For demo purposes, we'll redirect to a mock success page if sandbox logic isn't fully set
            // but the request asks to redirect to Sandbox URL. 
            // My concrete services currently return strings. I will adjust them to return mock URLs.
            
            return redirect()->away($paymentUrl);

        } catch (\Exception $e) {
            $donation->update(['status' => 'failed']);
            return back()->with('error', 'পেমেন্ট গেটওয়েতে সমস্যা হচ্ছে। অনুগ্রহ করে পরে চেষ্টা করুন।');
        }
    }
}
