<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\TenderParticipant;
use App\Models\Aanwijzing;
use Illuminate\Http\Request;

class TenderController extends Controller
{
    // ADMIN: Create Tender
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'bidding_start_time' => 'required',
            'bidding_end_time' => 'required',
        ]);

        $data = $request->all();
        $data['bidding_start'] = $request->start_date . ' ' . $request->bidding_start_time . ':00';
        $data['bidding_end'] = $request->end_date . ' ' . $request->bidding_end_time . ':00';

        $tender = Tender::create(array_merge($data, ['created_by' => $request->user()->id, 'status' => 'draft']));
        return response()->json(['message' => 'Tender created successfully', 'tender' => $tender], 201);
    }

    // ADMIN: Update Tender Status
    public function updateStatus(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);
        
        $request->validate(['status' => 'required|in:draft,open,aanwijzing,bidding,closed,finished']);
        $tender = Tender::findOrFail($id);
        $tender->update(['status' => $request->status]);
        
        return response()->json(['message' => 'Tender status updated', 'tender' => $tender]);
    }

    // ALL: List Tenders (Vendors see non-draft, Admin sees all)
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            return response()->json(Tender::withCount('biddings')->orderBy('created_at', 'desc')->get());
        }

        $userId = $request->user()->id;
        $tenders = Tender::withCount('biddings')
            ->where('status', '!=', 'draft')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $myWins = \App\Models\TenderWinner::where('user_id', $userId)->pluck('tender_id')->toArray();

        $tenders->transform(function ($tender) use ($myWins) {
            if (in_array($tender->id, $myWins)) {
                $tender->status = 'won'; // Temporarily override for vendor UI pill filter
            }
            return $tender;
        });

        return response()->json($tenders);
    }

    // ALL: View Tender Details
    public function show(Request $request, $id)
    {
        $tender = Tender::with('creator')->findOrFail($id);
        $data = $tender->toArray();

        // If vendor, check participation & existing bid
        if ($request->user() && $request->user()->role === 'vendor') {
            $data['joined'] = TenderParticipant::where('tender_id', $id)
                ->where('user_id', $request->user()->id)->exists();
            
            $bid = \App\Models\Bidding::where('tender_id', $id)
                ->where('user_id', $request->user()->id)->first();
            $data['my_bid'] = $bid ? $bid->bid_amount : null;

            // Check if won
            $isWinner = \App\Models\TenderWinner::where('tender_id', $id)
                ->where('user_id', $request->user()->id)->exists();
            if ($isWinner) {
                $data['status'] = 'won'; // Override status indicator to WON
                $data['po_url'] = \Illuminate\Support\Facades\URL::signedRoute('vendor.po.public', ['tender' => $id, 'user_id' => $request->user()->id]);
            }
        }

        return response()->json($data);
    }

    // VENDOR: Join Tender
    public function joinTender(Request $request, $id)
    {
        if ($request->user()->role !== 'vendor') return response()->json(['message' => 'Only vendors can join.'], 403);
        if ($request->user()->status !== 'approved') return response()->json(['message' => 'Vendor not approved.'], 403);
        
        if ($request->user()->completeness < 100) {
            return response()->json([
                'message' => 'Profil Anda belum 100% lengkap. Silakan lengkapi profil dan unggah semua dokumen wajib sebelum mengikuti tender.'
            ], 403);
        }

        $tender = Tender::findOrFail($id);
        if ($tender->status === 'draft' || $tender->status === 'closed' || $tender->status === 'finished') {
            return response()->json(['message' => 'Tender is not available for joining.'], 400);
        }

        $participant = TenderParticipant::firstOrCreate([
            'tender_id' => $tender->id,
            'user_id' => $request->user()->id
        ]);

        return response()->json(['message' => 'Successfully joined tender', 'participant' => $participant]);
    }

    // ADMIN: Create Aanwijzing
    public function storeAanwijzing(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') return response()->json(['message' => 'Unauthorized'], 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|max:5120'
        ]);

        $tender = Tender::findOrFail($id);
        $path = $request->hasFile('file') ? $request->file('file')->store('aanwijzings', 'public') : null;

        $aanwijzing = Aanwijzing::create([
            'tender_id' => $tender->id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path
        ]);

        return response()->json(['message' => 'Aanwijzing created', 'aanwijzing' => $aanwijzing]);
    }

    // ALL: Get Aanwijzings
    public function getAanwijzings($id)
    {
        $aanwijzings = Aanwijzing::where('tender_id', $id)->orderBy('created_at', 'desc')->get();
        return response()->json($aanwijzings);
    }
}
