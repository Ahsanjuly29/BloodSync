<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentDonation;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function success(Request $request)
    {
        $transactionId = $request->get('transaction_id') ?? $request->get('trxID');
        $payment = PaymentDonation::where('transaction_id', $transactionId)->first();

        if ($payment) {
            $payment->update(['status' => 'success']);
            return redirect()->route('donation.create')->with('success', 'আপনার অনুদান সফলভাবে সম্পন্ন হয়েছে। ধন্যবাদ!');
        }

        return redirect()->route('donation.create')->with('error', 'পেমেন্ট ভেরিফিকেশন ফেইল করেছে।');
    }

    public function fail(Request $request)
    {
        Log::error('Payment failed', $request->all());
        return redirect()->route('donation.create')->with('error', 'পেমেন্ট ব্যর্থ হয়েছে। আবার চেষ্টা করুন।');
    }

    public function cancel()
    {
        return redirect()->route('donation.create')->with('info', 'পেমেন্ট বাতিল করা হয়েছে।');
    }
}
