<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function getDivisions()
    {
        return response()->json(Location::whereNull('parent_id')->get());
    }

    public function getDistricts($divisionId)
    {
        return response()->json(Location::where('parent_id', $divisionId)->get());
    }
}
