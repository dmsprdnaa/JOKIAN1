@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('header', 'Overview')
@section('subheader', 'System Statistics & Recent Activities')

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Vendors -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all group relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Vendors</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $total_vendors }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shadow-inner">
                    <i class="ph ph-users-three text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-[10px] font-bold text-emerald-600 bg-emerald-50 w-fit px-2 py-1 rounded-lg">
                <i class="ph ph-check-circle mr-1"></i>
                <span>{{ $approved_vendors }} Approved</span>
            </div>
        </div>

        <!-- Active Tenders -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all group relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-50 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Active Tenders</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ $active_tenders_count }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shadow-inner">
                    <i class="ph ph-broadcast text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-[10px] font-bold text-slate-500 bg-slate-100 w-fit px-2 py-1 rounded-lg">
                <i class="ph ph-flag-checkered mr-1"></i>
                <span>{{ $finished_tenders_count }} Finished</span>
            </div>
        </div>

        <!-- Efficiency Card (Savings) -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all group relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-50 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Savings</p>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($total_savings / 1000000, 1, ',', '.') }}M</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-inner">
                    <i class="ph ph-piggy-bank text-xl"></i>
                </div>
            </div>
            <p class="text-[10px] text-slate-400 font-bold tracking-tight">Financial efficiency from finished tenders</p>
        </div>

        <!-- Competition Card -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all group relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-amber-50 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Avg. Bids</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-1">{{ number_format($avg_bids_per_tender, 1) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shadow-inner">
                    <i class="ph ph-chart-line-up text-xl"></i>
                </div>
            </div>
            <p class="text-[10px] text-slate-400 font-bold tracking-tight">Competitiveness per tender project</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
        
        <!-- Status Composition (Donut Chart) -->
        <div class="lg:col-span-1 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="ph ph-pie-chart text-blue-600"></i> Tender Composition
            </h3>
            <div class="flex-1 flex flex-col items-center justify-center relative">
                <canvas id="statusDonutChart" class="max-w-[220px]"></canvas>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 translate-y-[-10%] text-center pointer-events-none">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total</p>
                    <p class="text-2xl font-black text-slate-800">{{ array_sum($status_distribution['data']) }}</p>
                </div>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-4">
                @foreach($status_distribution['labels'] as $i => $label)
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $status_distribution['colors'][$i] }}"></div>
                        <span class="text-xs font-bold text-slate-600">{{ $label }}: {{ $status_distribution['data'][$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Bidding Activity -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm flex flex-col overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <i class="ph ph-activity text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Live Bidding Activity</h3>
                </div>
                <a href="{{ route('admin.bidding.monitor') }}" class="text-[10px] font-black uppercase tracking-widest text-blue-600 hover:text-blue-800 transition-colors">Monitor Real-time &rarr;</a>
            </div>
            <div class="p-0 flex-1 overflow-y-auto max-h-[400px]">
                @if($recent_biddings->count() > 0)
                    <ul class="divide-y divide-gray-100">
                        @foreach($recent_biddings as $bid)
                            <li class="p-5 hover:bg-slate-50/50 transition-colors flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 font-black shrink-0 border border-blue-200 shadow-sm group-hover:scale-110 transition-transform">
                                    {{ substr($bid->vendor->name, 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="font-bold text-slate-800 truncate">{{ $bid->vendor->name }}</h4>
                                        <span class="font-black text-emerald-600 text-sm whitespace-nowrap ml-2 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 truncate mt-0.5" title="{{ $bid->tender->title }}">
                                        Menawar pada <span class="font-bold text-slate-700">{{ $bid->tender->title }}</span>
                                    </p>
                                    <p class="text-[10px] text-slate-400 mt-2 font-bold flex items-center gap-1 uppercase tracking-tight">
                                        <i class="ph ph-clock-bold text-blue-500"></i> {{ $bid->bidded_at->diffForHumans() }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="h-full flex flex-col items-center justify-center p-12 text-slate-400">
                        <i class="ph ph-tray text-4xl mb-3 opacity-50"></i>
                        <p class="font-bold uppercase tracking-widest text-xs">Belum ada penawaran masuk.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- Second Row: Recent Tenders -->
    <div class="mt-8 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-12">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600">
                    <i class="ph ph-clock-counter-clockwise text-lg"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Recent Tender Events</h3>
            </div>
            <a href="{{ route('admin.tenders') }}" class="text-[10px] font-black uppercase tracking-widest text-blue-600 hover:text-blue-800 transition-colors">Manage All Events &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-gray-100">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tender Name</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Timeline</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recent_tenders as $tender)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <h4 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors tracking-tight">{{ $tender->title }}</h4>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight mt-0.5">Budget: Rp {{ number_format($tender->budget, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-500">
                                    <i class="ph ph-calendar-blank text-blue-500"></i>
                                    {{ $tender->start_date->format('d M') }} - {{ $tender->end_date->format('d M Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($tender->status === 'draft')
                                    <span class="px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-[9px] font-black uppercase tracking-widest">Draft</span>
                                @elseif($tender->status === 'open')
                                    <span class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-600 text-[9px] font-black uppercase tracking-widest">Open</span>
                                @elseif($tender->status === 'bidding')
                                    <span class="px-3 py-1 rounded-lg bg-amber-100 text-amber-600 text-[9px] font-black uppercase tracking-widest animate-pulse">Bidding</span>
                                @elseif($tender->status === 'finished')
                                    <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-600 text-[9px] font-black uppercase tracking-widest">Finished</span>
                                @else
                                    <span class="px-3 py-1 rounded-lg bg-indigo-100 text-indigo-600 text-[9px] font-black uppercase tracking-widest">{{ $tender->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.tenders.show', $tender->id) }}" class="group w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-50 text-slate-400 hover:bg-blue-600 hover:text-white transition-all duration-300 shadow-sm border border-slate-100 active:scale-95" title="Lihat Detail">
                                    <i class="ph ph-arrow-right font-bold text-lg transition-transform duration-300 group-hover:translate-x-1"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-bold uppercase tracking-widest text-xs">No tenders available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('statusDonutChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($status_distribution['labels']) !!},
                    datasets: [{
                        data: {!! json_encode($status_distribution['data']) !!},
                        backgroundColor: {!! json_encode($status_distribution['colors']) !!},
                        borderWidth: 0,
                        hoverOffset: 10,
                        spacing: 5
                    }]
                },
                options: {
                    cutout: '80%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.label}: ${context.raw} Tender`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        });
    </script>
    @endpush
@endsection
