<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Location;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    /**
     * Fetch child locations for chained dropdowns using AJAX.
     *
     * @param int $parentId
     * @return JsonResponse
     */
    public function getLocations($parentId): JsonResponse
    {
        $locations = Location::where('parent_id', $parentId)
            ->select('id', 'name', 'type')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $locations
        ]);
    }
}
