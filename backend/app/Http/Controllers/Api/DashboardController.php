<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bidding;
use App\Models\Tender;
use App\Models\TenderParticipant;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);

        $stats = [
            'total_vendors' => User::where('role', 'vendor')->count(),
            'approved_vendors' => User::where('role', 'vendor')->where('status', 'approved')->count(),
            'active_tenders' => Tender::whereIn('status', ['open', 'aanwijzing', 'bidding'])->count(),
            'finished_tenders' => Tender::where('status', 'finished')->count(),
            'total_participants' => TenderParticipant::count(),
            'total_biddings' => Bidding::count(),
        ];

        return response()->json($stats);
    }
}
