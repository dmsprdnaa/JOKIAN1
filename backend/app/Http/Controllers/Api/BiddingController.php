<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bidding;
use App\Models\Tender;
use App\Models\TenderParticipant;
use Illuminate\Http\Request;

class BiddingController extends Controller
{
    // VENDOR: Submit a bid
    public function submitBid(Request $request, $tenderId)
    {
        if ($request->user()->role !== 'vendor') return response()->json(['message' => 'Only vendors can bid.'], 403);
        if ($request->user()->status !== 'approved') return response()->json(['message' => 'Vendor not verified.'], 403);

        if ($request->user()->completeness < 100) {
            return response()->json([
                'message' => 'Profil Anda belum 100% lengkap. Silakan lengkapi profil dan unggah semua dokumen wajib sebelum mengikuti tender.'
            ], 403);
        }

        $request->validate([
            'bid_amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:1000'
        ]);

        $tender = Tender::findOrFail($tenderId);

        // Logic: Allow if status is 'bidding' AND not passed end time
        $now = now();
        if ($tender->status !== 'bidding') {
            return response()->json(['message' => 'Bidding is currently not active for this tender.'], 403);
        }

        if ($now > $tender->bidding_end) {
            return response()->json(['message' => 'Bidding window has closed.'], 403);
        }

        // Must be a participant
        $isParticipant = TenderParticipant::where('tender_id', $tenderId)->where('user_id', $request->user()->id)->exists();
        if (!$isParticipant) {
            return response()->json(['message' => 'You must join the tender first before bidding.'], 403);
        }

        // Create or Update Bid
        $bidding = Bidding::updateOrCreate(
            ['tender_id' => $tenderId, 'user_id' => $request->user()->id],
            [
                'bid_amount' => $request->bid_amount, 
                'description' => $request->description,
                'bidded_at' => $now
            ]
        );

        return response()->json(['message' => 'Bid submitted successfully', 'bidding' => $bidding]);
    }

    // ADMIN: View Bids
    public function getBids(Request $request, $tenderId)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);
        
        $bids = Bidding::where('tender_id', $tenderId)->with('vendor')->orderBy('bid_amount', 'asc')->get();
        return response()->json($bids);
    }
}
