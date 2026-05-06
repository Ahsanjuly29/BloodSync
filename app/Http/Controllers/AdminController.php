<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalDonors = User::query()->count();
        $pendingVerifications = User::query()->where('status', false)->count(); 
        $totalAssisted = User::query()->whereNotNull('last_donated_at')->count();
        $newRegistrations = User::query()->whereMonth('created_at', now()->month)->count();

        // Admin Donor Search & List
        $query = User::with('location')->latest();
        
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('blood_group', 'like', "%{$search}%");
        }

        $donors = $query->paginate(15);
        
        return view('admin.dashboard', compact('totalDonors', 'pendingVerifications', 'totalAssisted', 'newRegistrations', 'donors'));
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => !$user->status]);
        return back()->with('success', 'Status toggled successfully.');
    }

    public function deleteDonor(User $user)
    {
        $user->delete();
        return back()->with('success', 'Donor deleted successfully.');
    }

    public function reports()
    {
        $reports = \App\Models\Report::query()->with(['reportedUser', 'reporter'])->latest()->paginate(15);
        return view('admin.reports', compact('reports'));
    }

    public function payments()
    {
        $payments = \App\Models\PaymentDonation::query()->latest()->paginate(15);
        return view('admin.payments', compact('payments'));
    }

    public function verifyPayment(\App\Models\PaymentDonation $payment)
    {
        $payment->update(['status' => 'verified']);
        return back()->with('success', 'Payment verified successfully.');
    }
}
