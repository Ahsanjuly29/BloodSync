<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmergencyRequest;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function getReadyDonors()
    {
        $donors = User::where('is_ready', true)
            ->with('location')
            ->latest()
            ->take(8)
            ->get();
        return response()->json($donors);
    }

    public function getEmergencyRequests()
    {
        $requests = EmergencyRequest::where('status', 'active')->latest()->take(6)->get();
        return response()->json($requests);
    }
}
