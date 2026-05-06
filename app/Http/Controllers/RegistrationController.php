<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\DonorRegistrationRequest;
use App\Models\User;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        // Load divisions (top-level for this example based on seeder)
        // If we seeded countries, we would load countries here.
        $divisions = Location::where('type', 'division')->get();
        return view('register', compact('divisions'));
    }

    /**
     * Store a new donor.
     */
    public function store(DonorRegistrationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $validated['password'] = Hash::make($validated['password']);
        
        User::create($validated);
        
        return redirect()->route('home')->with('success', 'Registration successful! Thank you for becoming a donor.');
    }
}
