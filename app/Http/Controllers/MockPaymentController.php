<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MockPaymentController extends Controller
{
    public function index(Request $request)
    {
        return view('mock_payment', [
            'provider' => $request->get('provider', 'Gateway'),
            'amount' => $request->get('amount', 0),
            'trxID' => $request->get('trxID', 'TXN-UNKNOWN'),
        ]);
    }
}
