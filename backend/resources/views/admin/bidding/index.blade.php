@extends('layouts.admin')

@section('title', 'Global Bidding Monitor')
@section('header', 'Bidding Monitor')
@section('subheader', 'Track all bidding activities across all active tenders')

@section('content')
<!-- Analytics Section (Line Chart) -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6 p-6">
    <div class="flex items-center justify-between mb-8">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2"><i class="ph ph-trend-up text-amber-500"></i> Trend Aktivitas Bidding Global</h3>
        <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest bg-slate-50 px-3 py-1 rounded-full border border-slate-100">Live Timeline (Last 30 Bids)</span>
    </div>
    <div class="h-64 relative">
        <canvas id="biddingLineChart"></canvas>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-wrap justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600">
                <i class="ph ph-chart-line-up text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Global Bids Stream</h3>
                <p class="text-xs text-slate-500">Live feed of all vendor price submissions.</p>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Tender Reference</th>
                    <th class="px-6 py-4">Vendor</th>
                    <th class="px-6 py-4">Bid Amount</th>
                    <th class="px-6 py-4">Submission Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($biddings as $bid)
                <tr class="hover:bg-amber-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.tenders.show', $bid->tender_id) }}" class="font-bold text-slate-800 hover:text-blue-600 transition-colors">
                            {{ Str::limit($bid->tender->title, 40) }}
                        </a>
                        <p class="text-xs text-slate-400 mt-1">ID: #{{ str_pad($bid->tender_id, 4, '0', STR_PAD_LEFT) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                                {{ substr($bid->vendor->name, 0, 1) }}
                            </div>
                            <span class="font-medium text-slate-700">{{ $bid->vendor->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-bold text-emerald-600">
                        Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-500">
                        <i class="ph ph-clock mr-1"></i> {{ \Carbon\Carbon::parse($bid->bidded_at)->format('d M Y, H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                        <i class="ph ph-tray text-4xl mb-3 opacity-50"></i>
                        <p>No bids have been recorded yet.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($biddings->hasPages())
    <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        {{ $biddings->links() }}
    </div>
    @endif
</div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctxLine = document.getElementById('biddingLineChart').getContext('2d');
        const lineChartData = @json($lineChartData);

        new Chart(ctxLine, {
            type: 'line',
            data: lineChartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top', labels: { font: { size: 10, weight: 'bold' } } },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 12,
                        titleFont: { size: 10, weight: 'bold' },
                        bodyFont: { size: 13, weight: '900' },
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 10, weight: 'bold' },
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + ' Jt';
                                return value;
                            }
                        },
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        ticks: { font: { size: 9, weight: 'bold' } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
