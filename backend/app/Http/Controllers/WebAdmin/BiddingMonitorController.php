<?php

namespace App\Http\Controllers\WebAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bidding;

class BiddingMonitorController extends Controller
{
    public function index()
    {
        $biddings = Bidding::with(['vendor', 'tender'])->latest('bidded_at')->paginate(20);
        
        $bidsForLineChart = Bidding::with('tender')->latest('bidded_at')->take(30)->get()->reverse()->values();
        
        $labels = [];
        $sesuaiBudget = [];
        $overBudget = [];

        foreach ($bidsForLineChart as $bid) {
            $labels[] = \Carbon\Carbon::parse($bid->bidded_at)->format('H:i, d M');
            $budget = $bid->tender->budget;

            if ($budget && $bid->bid_amount > $budget) {
                $overBudget[] = $bid->bid_amount;
                $sesuaiBudget[] = null;
            } else {
                $sesuaiBudget[] = $bid->bid_amount;
                $overBudget[] = null;
            }
        }

        $lineChartData = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Sesuai Budget',
                    'data' => $sesuaiBudget,
                    'borderColor' => 'rgb(16, 185, 129)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0)',
                    'borderWidth' => 3,
                    'fill' => false,
                    'tension' => 0.4,
                    'spanGaps' => true,
                    'pointBackgroundColor' => 'rgb(16, 185, 129)'
                ],
                [
                    'label' => 'Over Budget',
                    'data' => $overBudget,
                    'borderColor' => 'rgb(225, 29, 72)',
                    'backgroundColor' => 'rgba(225, 29, 72, 0)',
                    'borderWidth' => 3,
                    'fill' => false,
                    'tension' => 0.4,
                    'spanGaps' => true,
                    'pointBackgroundColor' => 'rgb(225, 29, 72)'
                ]
            ]
        ];

        return view('admin.bidding.index', compact('biddings', 'lineChartData'));
    }
}
