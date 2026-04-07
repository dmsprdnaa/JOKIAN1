<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bidding;
use App\Models\Tender;
use App\Models\TenderWinner;
use Illuminate\Http\Request;

class WinnerController extends Controller
{
    // ADMIN: Select Winner
    public function selectWinner(Request $request, $tenderId)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);
        
        $request->validate(['bidding_id' => 'required|exists:biddings,id']);

        $tender = Tender::findOrFail($tenderId);
        if ($tender->status === 'finished') {
            return response()->json(['message' => 'Winner is already selected for this tender'], 400);
        }

        $bidding = Bidding::findOrFail($request->bidding_id);
        if ($bidding->tender_id != $tenderId) {
            return response()->json(['message' => 'Bidding does not match tender'], 400);
        }

        $winner = TenderWinner::create([
            'tender_id' => $tenderId,
            'user_id' => $bidding->user_id,
            'bidding_id' => $bidding->id,
            'winning_amount' => $bidding->bid_amount,
            'po_document_path' => null
        ]);

        $tender->update(['status' => 'finished']);

        return response()->json(['message' => 'Winner selected successfully', 'winner' => $winner]);
    }

    // ALL: View Results
    public function getResult($tenderId)
    {
        $winner = TenderWinner::where('tender_id', $tenderId)->with(['vendor', 'bidding'])->first();
        if (!$winner) return response()->json(['message' => 'Result not available yet'], 404);
        
        return response()->json($winner);
    }
}
