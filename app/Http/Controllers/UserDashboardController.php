<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalDonated = $user->donationHistories()->count();
        $isReady = $user->last_donated_at === null || now()->diffInDays($user->last_donated_at) >= 120;
        $histories = $user->donationHistories()->latest()->get();

        return view('user.dashboard', compact('user', 'totalDonated', 'isReady', 'histories'));
    }
}
