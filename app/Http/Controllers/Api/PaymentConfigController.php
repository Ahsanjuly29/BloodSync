<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PaymentConfigController extends Controller
{
    public function getActiveMethods()
    {
        try {
            $methods = DB::table('payment_configs')->where('status', true)->get();
            return response()->json($methods);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
}
