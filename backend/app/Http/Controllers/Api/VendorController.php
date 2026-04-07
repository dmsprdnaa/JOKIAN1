<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    // For Vendor to upload documents
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,png,jpeg|max:5120',
        ]);

        $path = $request->file('file')->store('vendor_documents', 'public');

        $document = VendorDocument::create([
            'user_id' => $request->user()->id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'status' => 'pending'
        ]);

        // Auto-approve logic: check completion
        $user = $request->user();
        $requiredDocs = ['siup', 'npwp', 'company_profile'];
        $uploadedCount = VendorDocument::where('user_id', $user->id)
            ->whereIn('document_type', $requiredDocs)
            ->distinct('document_type')
            ->count('document_type');

        if ($uploadedCount >= count($requiredDocs)) {
            $user->status = 'approved';
            $user->save();
        }

        return response()->json([
            'message' => 'Document uploaded successfully.',
            'document' => $document,
            'user_status' => $user->status
        ], 201);
    }

    // For Vendor to view their own documents
    public function myDocuments(Request $request)
    {
        $documents = VendorDocument::where('user_id', $request->user()->id)->get();
        return response()->json($documents);
    }

    // For Admin to list all vendors
    public function index()
    {
        $vendors = User::where('role', 'vendor')->with('vendorDocuments')->get();
        return response()->json($vendors);
    }

    // For Admin to verify/approve/reject a vendor
    public function verifyVendor(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending'
        ]);

        $vendor = User::findOrFail($id);
        
        if ($vendor->role !== 'vendor') {
            return response()->json(['message' => 'User is not a vendor.'], 400);
        }

        $vendor->status = $request->status;
        $vendor->save();

        return response()->json([
            'message' => 'Vendor status updated successfully.',
            'vendor' => $vendor
        ]);
    }

    // VENDOR: Dynamic Notifications
    public function getNotifications(Request $request)
    {
        $userId = $request->user()->id;
        $notifications = [];

        // 1. Account Status
        if ($request->user()->status === 'pending') {
            $notifications[] = [
                'title' => 'Account Pending',
                'message' => 'Your vendor account is still awaiting administrator approval.',
                'time' => $request->user()->created_at->diffForHumans(),
                'icon' => 'time-outline'
            ];
        } else {
            $notifications[] = [
                'title' => 'Account Active',
                'message' => 'Your vendor account is fully approved. You can participate in biddings.',
                'time' => $request->user()->updated_at->diffForHumans(),
                'icon' => 'shield-checkmark-outline'
            ];
        }

        // 2. New Tenders (recent ones)
        $recentTenders = \App\Models\Tender::whereIn('status', ['open', 'bidding'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($recentTenders as $tender) {
            $notifications[] = [
                'title' => 'New Tender Events!',
                'message' => 'Tender "' . $tender->title . '" is currently active.',
                'time' => $tender->created_at->diffForHumans(),
                'icon' => 'megaphone-outline'
            ];
        }

        // 3. Bidding Results (Won or Lost)
        $myBiddings = \App\Models\Bidding::where('user_id', $userId)->pluck('tender_id')->toArray();
        if (count($myBiddings) > 0) {
            $finishedTenders = \App\Models\Tender::whereIn('id', $myBiddings)
                ->where('status', 'finished')
                ->get();

            foreach ($finishedTenders as $tender) {
                $isWinner = \App\Models\TenderWinner::where('tender_id', $tender->id)
                    ->where('user_id', $userId)
                    ->exists();

                if ($isWinner) {
                    $notifications[] = [
                        'title' => 'Congratulations! 🎉',
                        'message' => 'You have WON the tender: ' . $tender->title,
                        'time' => $tender->updated_at->diffForHumans(),
                        'icon' => 'trophy-outline'
                    ];
                } else {
                    $notifications[] = [
                        'title' => 'Bidding Result',
                        'message' => 'You did not win the tender: ' . $tender->title . '. Keep trying!',
                        'time' => $tender->updated_at->diffForHumans(),
                        'icon' => 'close-circle-outline'
                    ];
                }
            }
        }

        return response()->json($notifications);
    }
}
