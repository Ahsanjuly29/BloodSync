<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the application dashboard / landing page.
     */
    public function index(): View
    {
        $divisions = \App\Models\Location::query()->where('type', 'division')->get();
        return view('welcome', compact('divisions'));
    }

    public function getStats()
    {
        $totalDonors = \Illuminate\Support\Facades\Cache::remember('total_donors', 3600, function () {
            return User::query()->count();
        });

        $totalAssisted = \Illuminate\Support\Facades\Cache::remember('total_assisted', 3600, function () {
            return User::query()->whereNotNull('last_donated_at')->count();
        });

        return response()->json(['donors' => $totalDonors, 'assisted' => $totalAssisted]);
    }

    public function getReadyDonors()
    {
        $donors = User::query()->available()->with('location')->latest()->take(6)->get();
        return response()->json($donors);
    }
}
