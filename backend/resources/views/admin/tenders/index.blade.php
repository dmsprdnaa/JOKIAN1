@extends('layouts.admin')

@section('title', 'Tender Management')
@section('header', 'Tender Events')
@section('subheader', 'Manage tender timelines, aanwijzing, and bidding progress')

@section('content')

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3 text-emerald-700 animate-[fadeIn_0.5s_ease-out]">
    <i class="ph ph-check-circle text-xl"></i>
    <p class="font-medium">{{ session('success') }}</p>
</div>
@endif

<div class="flex justify-end mb-6">
    <a href="{{ route('admin.tenders.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 hover:-translate-y-0.5">
        <i class="ph ph-plus-bold"></i> Create New Tender
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
        <h3 class="text-lg font-bold text-slate-800">All Tenders & Timelines</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                    <th scope="col" class="px-6 py-4">Tender Details</th>
                    <th scope="col" class="px-6 py-4">Overall Timeline</th>
                    <th scope="col" class="px-6 py-4">Bidding Window</th>
                    <th scope="col" class="px-6 py-4">Status</th>
                    <th scope="col" class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($tenders as $tender)
                <tr class="hover:bg-blue-50/30 transition-all duration-300 group">
                    <td class="px-6 py-6 max-w-md">
                        <div class="flex flex-col gap-1.5">
                            <h4 class="font-extrabold text-slate-800 text-lg group-hover:text-blue-600 transition-colors tracking-tight">{{ $tender->title }}</h4>
                            <p class="text-[13px] text-slate-500 line-clamp-1 italic">{{ $tender->description }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[10px] uppercase font-black text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">#{{ str_pad($tender->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $tender->creator->name ?? 'Admin' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-6">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100"><i class="ph ph-calendar-plus"></i></div>
                                <span>{{ \Carbon\Carbon::parse($tender->start_date)->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100"><i class="ph ph-calendar-check"></i></div>
                                <span>{{ \Carbon\Carbon::parse($tender->end_date)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-6">
                        <div class="inline-flex flex-col gap-1 bg-slate-50 p-3 rounded-2xl border border-slate-100 group-hover:bg-white transition-colors">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Starts</span>
                                <span class="font-mono text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($tender->bidding_start)->format('d M, H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Ends</span>
                                <span class="font-mono text-xs font-bold text-rose-600">{{ \Carbon\Carbon::parse($tender->bidding_end)->format('d M, H:i') }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-6">
                        <div x-data="{ open: false }" class="relative inline-block text-left">
                            <button @click="open = !open" 
                                    class="text-[10px] font-extrabold uppercase tracking-widest rounded-full border-none py-2 px-4 shadow-sm transition-all flex items-center gap-2 hover:scale-105 active:scale-95
                                @if($tender->status === 'draft') bg-slate-100 text-slate-600
                                @elseif($tender->status === 'open') bg-emerald-100 text-emerald-700
                                @elseif($tender->status === 'aanwijzing') bg-indigo-100 text-indigo-700
                                @elseif($tender->status === 'bidding') bg-amber-100 text-amber-700 ring-2 ring-amber-500/10
                                @elseif($tender->status === 'closed') bg-rose-100 text-rose-700
                                @elseif($tender->status === 'finished') bg-blue-100 text-blue-700
                                @else bg-slate-50 text-slate-700 @endif
                            ">
                                <span class="w-2 h-2 rounded-full animate-pulse
                                    @if($tender->status === 'draft') bg-slate-400
                                    @elseif($tender->status === 'open') bg-emerald-500
                                    @elseif($tender->status === 'aanwijzing') bg-indigo-500
                                    @elseif($tender->status === 'bidding') bg-amber-500
                                    @elseif($tender->status === 'closed') bg-rose-500
                                    @elseif($tender->status === 'finished') bg-blue-500
                                    @endif
                                "></span>
                                {{ $tender->status }}
                                <i class="ph ph-caret-down-bold"></i>
                            </button>

                            <!-- Dropdown Menu (Floating Card Design) -->
                            <div x-show="open" 
                                 @click.away="open = false" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 class="absolute left-0 mt-3 w-52 bg-white/90 backdrop-blur-xl rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.2)] border border-white/20 overflow-hidden z-30 origin-top-left"
                                 style="display: none;">
                                
                                <!-- Pointer Arrow -->
                                <div class="absolute -top-1.5 left-6 w-3 h-3 bg-white rotate-45 border-l border-t border-gray-100"></div>

                                <div class="p-2 space-y-1 relative bg-white">
                                    @foreach(['draft', 'open', 'aanwijzing', 'bidding', 'closed', 'finished'] as $status)
                                        <form method="POST" action="{{ route('admin.tenders.status', $tender->id) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" 
                                                    class="w-full text-left px-4 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center justify-between transition-all duration-300 group
                                                {{ $tender->status === $status ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                                                <span class="flex items-center gap-3">
                                                    <div class="w-2 h-2 rounded-full {{ $tender->status === $status ? 'bg-white' : 'bg-slate-300 group-hover:bg-blue-500 transition-colors' }}"></div>
                                                    {{ $status }}
                                                </span>
                                                @if($tender->status === $status)
                                                    <i class="ph ph-check-bold text-white"></i>
                                                @endif
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-6 text-right">
                        <a href="{{ route('admin.tenders.show', $tender->id) }}" 
                           class="w-10 h-10 inline-flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-blue-600 hover:text-white hover:rotate-90 transition-all duration-500 shadow-sm border border-slate-100" 
                           title="Manage Details">
                            <i class="ph ph-gear-six text-xl"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-24 text-center">
                        <div class="flex flex-col items-center justify-center gap-4">
                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-200">
                                <i class="ph ph-file-text text-4xl"></i>
                            </div>
                            <div>
                                <h5 class="text-slate-800 font-bold">No tenders available</h5>
                                <p class="text-slate-400 text-sm">Start by creating your first procurement event.</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($tenders->hasPages())
    <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        {{ $tenders->links() }}
    </div>
    @endif
</div>
@endsection
