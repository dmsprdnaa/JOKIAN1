<?php

namespace App\Http\Controllers\WebAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::where('role', 'vendor')
            ->withCount('winnerTenders as total_wins')
            ->withAvg('winnerTenders as avg_rating', 'rating')
            ->with('vendorDocuments')
            ->latest()
            ->paginate(10);
            
        return view('admin.vendors.index', compact('vendors'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $vendor = User::findOrFail($id);
        if ($vendor->role !== 'vendor') {
            return back()->with('error', 'User is not a vendor');
        }

        $vendor->status = $request->status;
        $vendor->save();

        return back()->with('success', "Vendor {$vendor->name} has been {$request->status}!");
    }
}
