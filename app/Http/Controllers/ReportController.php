<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reported_user_id' => 'required|exists:users,id',
            'reason' => 'required|string',
            'details' => 'nullable|string'
        ]);

        Report::create([
            'reported_user_id' => $request->reported_user_id,
            'reporter_id' => Auth::check() ? Auth::id() : null,
            'reason' => $request->reason,
            'details' => $request->details
        ]);

        return response()->json(['success' => true, 'message' => 'Report submitted successfully.']);
    }
}
