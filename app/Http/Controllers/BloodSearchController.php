<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\User;
use App\Services\DonorSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class BloodSearchController extends Controller
{
    protected DonorSearchService $searchService;

    public function __construct(DonorSearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Display the main search page.
     */
    public function index(): View
    {
        // Load divisions for the initial dropdown
        $divisions = Location::query()->where('type', 'division')->get();

        return view('search', compact('divisions'));
    }

    /**
     * Fetch paginated donors via AJAX and return Blade partial.
     */
    public function fetchDonors(Request $request)
    {
        if ($request->ajax()) {
            $donors = $this->searchService->searchDonors($request->all());

            return view('partials._donor_list', compact('donors'))->render();
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Mark a donor as assisted.
     */
    public function markAssisted(Request $request, User $user): JsonResponse
    {
        if ($request->ajax()) {
            // Update last_donated_at to current date to track assistance
            $user->update(['last_donated_at' => now()]);
            
            // Record in Donation History
            $user->donationHistories()->create([
                'donated_at' => now(),
                'location' => $user->location ? $user->location->name : 'Unknown'
            ]);

            // Clear cache and retrieve updated count
            Cache::forget('total_assisted');
            $newTotalAssisted = Cache::remember('total_assisted', 3600, function () {
                return User::query()->whereNotNull('last_donated_at')->count();
            });

            return response()->json([
                'success' => true,
                'message' => 'Donor marked as assisted successfully.',
                'new_total_assisted' => $newTotalAssisted,
            ]);
        }

        abort(403, 'Unauthorized action.');
    }

    /**
     * Log phone number view to prevent scraping and return the number.
     */
    public function logPhoneView(Request $request, User $user): JsonResponse
    {
        if ($request->ajax()) {
            // Here you could save to a 'phone_view_logs' table or similar for rate limiting
            return response()->json([
                'success' => true,
                'phone' => $user->phone,
            ]);
        }

        abort(403, 'Unauthorized action.');
    }
}
