<?php

namespace App\Http\Controllers\WebAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\TenderActivity;
use App\Models\Notification;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;

class TenderController extends Controller
{
    protected $fcm;

    public function __construct(FcmService $fcm)
    {
        $this->fcm = $fcm;
    }

    /**
     * Helper to send notification to User (DB + Push)
     */
    private function notifyUser($userId, $title, $message, $type = 'general')
    {
        // 1. Save to Database (Inbox)
        Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);

        // 2. Send Push Notification if token exists
        $user = User::find($userId);
        if ($user && $user->fcm_token) {
            $this->fcm->sendPush($user->fcm_token, $title, $message, ['type' => $type]);
        }
    }
    public function index()
    {
        // Using participants and biddings relations which don't exist yet but we'll safely skip withCount if they throw errors, actually let's just use what we have
        $tenders = Tender::latest()->paginate(10);
        return view('admin.tenders.index', compact('tenders'));
    }

    public function create()
    {
        return view('admin.tenders.create');
    }

    public function store(Request $request)
    {
        // Merge empty strings to null for optional fields
        $request->merge([
            'budget' => $request->budget ?: null,
            'aanwijzing_start' => $request->aanwijzing_start ?: null,
            'aanwijzing_end' => $request->aanwijzing_end ?: null,
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'aanwijzing_start' => 'nullable|date',
            'aanwijzing_end' => 'nullable|date',
            'bidding_start_time' => 'required',
            'bidding_end_time' => 'required',
            'status' => 'required|in:draft,open,aanwijzing,bidding,closed,finished',
        ]);

        try {
            $specifications = null;
            if ($request->has('spec_items')) {
                $filtered = array_filter($request->spec_items);
                $specifications = !empty($filtered) ? json_encode(array_values($filtered)) : null;
            }

            $tender = Tender::create([
                'title' => $request->title,
                'description' => $request->description,
                'budget' => $request->budget,
                'specifications' => $specifications,
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'aanwijzing_start' => $request->aanwijzing_start,
                'aanwijzing_end' => $request->aanwijzing_end,
                'bidding_start' => $request->start_date . ' ' . $request->bidding_start_time . ':00',
                'bidding_end' => $request->end_date . ' ' . $request->bidding_end_time . ':00',
                'created_by' => auth()->id() ?? 1,
            ]);

            // Notify All Vendors if Published
            if ($request->status === 'open') {
                $vendors = User::where('role', 'vendor')->where('status', 'approved')->get();
                foreach ($vendors as $v) {
                    $this->notifyUser($v->id, 'Tender Baru Dibuka!', "Tender '{$request->title}' telah diterbitkan. Segera berikan penawaran Anda!", 'tender');
                }
            }

            return redirect()->route('admin.tenders')->with('success', 'Tender event created successfully!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Tender creation failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal membuat tender: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        $tender = Tender::findOrFail($id);
        if ($tender->status === 'finished') {
            return redirect()->route('admin.tenders.show', $id)->with('error', 'Tender yang sudah selesai tidak dapat diedit.');
        }
        return view('admin.tenders.edit', compact('tender'));
    }

    public function update(Request $request, $id)
    {
        $tender = Tender::findOrFail($id);
        if ($tender->status === 'finished') {
            return redirect()->route('admin.tenders.show', $id)->with('error', 'Tender yang sudah selesai tidak dapat diedit.');
        }

        $request->merge([
            'budget' => $request->budget ?: null,
            'aanwijzing_start' => $request->aanwijzing_start ?: null,
            'aanwijzing_end' => $request->aanwijzing_end ?: null,
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'nullable|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'aanwijzing_start' => 'nullable|date',
            'aanwijzing_end' => 'nullable|date',
            'bidding_start_time' => 'required',
            'bidding_end_time' => 'required',
            'status' => 'required|in:draft,open,aanwijzing,bidding,closed,finished',
        ]);

        try {
            $specifications = null;
            if ($request->has('spec_items')) {
                $filtered = array_filter($request->spec_items);
                $specifications = !empty($filtered) ? json_encode(array_values($filtered)) : null;
            }

            $tender->update([
                'title' => $request->title,
                'description' => $request->description,
                'budget' => $request->budget,
                'specifications' => $specifications,
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'aanwijzing_start' => $request->aanwijzing_start,
                'aanwijzing_end' => $request->aanwijzing_end,
                'bidding_start' => $request->start_date . ' ' . $request->bidding_start_time . ':00',
                'bidding_end' => $request->end_date . ' ' . $request->bidding_end_time . ':00',
            ]);

            return redirect()->route('admin.tenders.show', $tender->id)->with('success', 'Tender updated successfully!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Tender update failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal mengedit tender: ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:draft,open,aanwijzing,bidding,closed,finished']);
        $tender = Tender::findOrFail($id);

        if ($tender->status === 'finished') {
            return back()->with('error', 'Tender yang sudah selesai tidak dapat diubah statusnya.');
        }

        $tender->update(['status' => $request->status]);

        // Notify existing participants
        $participants = \App\Models\TenderParticipant::where('tender_id', $id)->get();
        foreach ($participants as $p) {
            $this->notifyUser($p->user_id, 'Status Tender Berubah', "Tender '{$tender->title}' kini berstatus: " . strtoupper($request->status), 'tender');
        }

        return back()->with('success', 'Tender status updated successfully.');
    }

    public function show($id)
    {
        $tender = Tender::with(['creator'])->findOrFail($id);
        $aanwijzings = \App\Models\Aanwijzing::where('tender_id', $id)->latest()->get();
        $biddings = \App\Models\Bidding::where('tender_id', $id)->with('vendor')->orderBy('bid_amount', 'asc')->orderBy('created_at', 'asc')->get();
        $winner = \App\Models\TenderWinner::where('tender_id', $id)->with('vendor')->first();
        $activities = $tender->activities()->with('user')->get();

        // Data for Chart.js (Bar Chart)
        $chartData = [
            'labels' => $biddings->pluck('vendor.name')->toArray(),
            'datasets' => [[
                'label' => 'Nilai Penawaran (IDR)',
                'data' => $biddings->pluck('bid_amount')->toArray(),
                'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                'borderColor' => 'rgb(59, 130, 246)',
                'borderWidth' => 2,
                'borderRadius' => 8,
            ]]
        ];
        
        return view('admin.tenders.show', compact('tender', 'aanwijzings', 'biddings', 'winner', 'activities', 'chartData'));
    }

    public function selectWinner(Request $request, $id)
    {
        $bidding = \App\Models\Bidding::with('vendor')->findOrFail($request->bidding_id);
        
        $winner = \App\Models\TenderWinner::create([
            'tender_id' => $id,
            'user_id' => $bidding->user_id,
            'bidding_id' => $bidding->id,
            'winning_amount' => $bidding->bid_amount,
            'decided_at' => now(),
        ]);

        // Update Tender Status to 'finished' automatically
        $bidding->tender->update(['status' => 'finished']);

        TenderActivity::create([
            'tender_id' => $id,
            'user_id' => auth()->id(),
            'action' => 'winner_selected',
            'description' => "Memilih " . $bidding->vendor->name . " sebagai pemenang tender dengan nilai penawaran Rp " . number_format($bidding->bid_amount, 0, ',', '.')
        ]);

        // NOTIFY THE WINNER
        $this->notifyUser($bidding->user_id, 'Selamat! Anda Menang Tender', "Selamat, Anda telah terpilih sebagai pemenang untuk tender '{$bidding->tender->title}'. Silakan cek dokumen PO Anda.", 'winner');

        // NOTIFY THE OTHERS (REGRET)
        $others = \App\Models\TenderParticipant::where('tender_id', $id)
            ->where('user_id', '!=', $bidding->user_id)
            ->get();
        foreach ($others as $o) {
            $this->notifyUser($o->user_id, 'Update Hasil Selection', "Hasil pemenang tender '{$bidding->tender->title}' telah ditentukan. Terima kasih atas partisipasi Anda.", 'tender');
        }

        return redirect()->back()->with('success', 'Winner selected successfully');
    }

    public function rateWinner(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string'
        ]);

        $winner = \App\Models\TenderWinner::where('tender_id', $id)->firstOrFail();
        $winner->update([
            'rating' => $request->rating,
            'review' => $request->review
        ]);

        TenderActivity::create([
            'tender_id' => $id,
            'user_id' => auth()->id(),
            'action' => 'rating_submitted',
            'description' => "Memberikan penilaian (Bintang " . $request->rating . ") untuk pemenang tender."
        ]);

        return redirect()->back()->with('success', 'Rating submitted successfully');
    }

    public function storeAanwijzing(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,zip|max:10240'
        ]);

        $path = $request->hasFile('file') ? $request->file('file')->store('aanwijzings', 'public') : null;

        \App\Models\Aanwijzing::create([
            'tender_id' => $id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path
        ]);

        return back()->with('success', 'Aanwijzing info added.');
    }

    public function printPo($id)
    {
        $tender = Tender::findOrFail($id);
        $winner = \App\Models\TenderWinner::where('tender_id', $id)->with('vendor', 'bidding')->firstOrFail();

        TenderActivity::create([
            'tender_id' => $id,
            'user_id' => auth()->id(),
            'action' => 'po_printed',
            'description' => "Admin mencetak dokumen PO untuk tender ini."
        ]);

        return view('admin.tenders.po', compact('tender', 'winner'));
    }

    public function vendorPublicPo(Request $request, $id)
    {
        $tender = Tender::findOrFail($id);
        $winner = \App\Models\TenderWinner::where('tender_id', $id)->with('vendor', 'bidding')->firstOrFail();

        // Ensure the accessing vendor is actually the winner
        if ($request->query('user_id') != $winner->user_id) {
            abort(403, 'Unauthorized. You are not the winner of this tender.');
        }

        TenderActivity::create([
            'tender_id' => $id,
            'user_id' => $winner->user_id,
            'action' => 'po_accessed',
            'description' => "Vendor (" . $winner->vendor->name . ") telah melihat/mengunduh dokumen PO."
        ]);

        return view('admin.tenders.po', compact('tender', 'winner'));
    }
}
