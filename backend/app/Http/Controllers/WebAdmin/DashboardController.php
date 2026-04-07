<?php

namespace App\Http\Controllers\WebAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\User;
use App\Models\Bidding;
use App\Models\TenderParticipant;

class DashboardController extends Controller
{
    public function index()
    {
        // Global Stats
        $total_vendors = User::where('role', 'vendor')->count();
        $approved_vendors = User::where('role', 'vendor')->where('status', 'approved')->count();
        $active_tenders_count = Tender::whereIn('status', ['open', 'aanwijzing', 'bidding'])->count();
        $finished_tenders_count = Tender::where('status', 'finished')->count();

        // Financial Analytics (Savings)
        $finished_tenders = Tender::where('status', 'finished')->with('winner')->get();
        $total_budget = $finished_tenders->sum('budget');
        $total_winning_bids = $finished_tenders->sum(function($t) {
            return $t->winner ? $t->winner->winning_amount : 0;
        });
        $total_savings = $total_budget - $total_winning_bids;
        $avg_bids_per_tender = \App\Models\Bidding::count() / max(Tender::count(), 1);

        // Status Distribution for Donut Chart
        $status_distribution = [
            'labels' => ['Draft', 'Active', 'Selection', 'Finished'],
            'data' => [
                Tender::where('status', 'draft')->count(),
                Tender::whereIn('status', ['open', 'aanwijzing', 'bidding'])->count(),
                Tender::where('status', 'closed')->count(),
                Tender::where('status', 'finished')->count(),
            ],
            'colors' => ['#94a3b8', '#3b82f6', '#f43f5e', '#10b981']
        ];

        $recent_tenders = Tender::latest()->take(5)->get();
        $recent_biddings = \App\Models\Bidding::with(['vendor', 'tender'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'total_vendors', 'approved_vendors', 'active_tenders_count', 
            'finished_tenders_count', 'total_savings', 'avg_bids_per_tender',
            'status_distribution', 'recent_tenders', 'recent_biddings'
        ));
    }
}
