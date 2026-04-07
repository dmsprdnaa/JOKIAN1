@extends('layouts.admin')

@section('title', 'Vendor Management')
@section('header', 'Vendor Management')
@section('subheader', 'Verify and manage registered vendors')

@section('content')

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3 text-emerald-700 animate-[fadeIn_0.5s_ease-out]">
    <i class="ph ph-check-circle text-xl"></i>
    <p class="font-medium">{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-center gap-3 text-red-700 animate-[fadeIn_0.5s_ease-out]">
    <i class="ph ph-warning-circle text-xl"></i>
    <p class="font-medium">{{ session('error') }}</p>
</div>
@endif

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-wrap justify-between items-center gap-4 bg-gray-50/50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                <i class="ph ph-users text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Registered Vendors</h3>
                <p class="text-xs text-slate-500">Review documents and approve vendor participation.</p>
            </div>
        </div>
        <div class="relative">
            <i class="ph ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" placeholder="Search vendors..." class="pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 w-64 transition-all">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                    <th scope="col" class="px-3 py-3">Vendor Info</th>
                    <th scope="col" class="px-3 py-3">Reg. Date</th>
                    <th scope="col" class="px-3 py-3">Documents</th>
                    <th scope="col" class="px-3 py-3 text-center">Reputation</th>
                    <th scope="col" class="px-3 py-3 text-center">Status</th>
                    <th scope="col" class="px-3 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($vendors as $vendor)
                <tr class="hover:bg-blue-50/30 transition-all duration-300 group">
                    <td class="px-3 py-4">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-black text-base shadow-lg shadow-blue-500/20 group-hover:scale-110 transition-transform duration-500">
                                    {{ substr($vendor->name, 0, 1) }}
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white 
                                    @if($vendor->status === 'approved') bg-emerald-500 
                                    @elseif($vendor->status === 'rejected') bg-rose-500 
                                    @else bg-amber-500 @endif
                                "></div>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-slate-800 group-hover:text-blue-600 transition-colors text-sm tracking-tight truncate">{{ $vendor->name }}</h4>
                                <p class="text-[10px] text-slate-400 font-medium truncate">{{ $vendor->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-4">
                        <div class="flex flex-col whitespace-nowrap">
                            <span class="text-slate-700 font-bold text-xs">{{ $vendor->created_at->format('d M Y') }}</span>
                            <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">{{ $vendor->created_at->format('H:i') }}</span>
                        </div>
                    </td>
                    <td class="px-3 py-4">
                        <div class="flex flex-wrap gap-1 max-w-[150px]">
                            @if($vendor->vendorDocuments->count() > 0)
                                @foreach($vendor->vendorDocuments as $doc)
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" 
                                       class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-50 text-slate-600 hover:bg-blue-600 hover:text-white transition-all border border-slate-100 text-[9px] font-black uppercase tracking-tight">
                                        <i class="ph ph-file-pdf"></i> PDF
                                    </a>
                                @endforeach
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-rose-50 text-rose-500 text-[9px] font-black uppercase border border-rose-100 italic">
                                    No Docs
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-3 py-4 text-center">
                        <div class="flex flex-col items-center gap-1">
                            @if($vendor->total_wins > 0)
                                <div class="flex text-amber-400 text-[10px]">
                                    @php $avg = round($vendor->avg_rating ?? 0); @endphp
                                    @for($i=1; $i<=5; $i++)
                                        <i class="ph ph-star{{ $i <= $avg ? '-fill' : '' }}"></i>
                                    @endfor
                                </div>
                                <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-tight px-1.5 py-0.5 rounded-full border border-emerald-100">
                                    {{ $vendor->total_wins }} Won
                                </span>
                            @else
                                <span class="text-[9px] text-slate-300 font-black uppercase tracking-tight italic">None</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-3 py-4 text-center">
                        @if($vendor->status === 'approved')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-tighter border border-emerald-100">
                                <i class="ph ph-seal-check-fill"></i> Approved
                            </span>
                        @elseif($vendor->status === 'rejected')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-tighter border border-rose-100">
                                <i class="ph ph-prohibit-inset-fill"></i> Rejected
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-tighter border border-amber-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                            </span>
                        @endif
                    </td>
                    <td class="px-2 py-4 text-right">
                        <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200">
                            <!-- Approve Action -->
                            <form method="POST" action="{{ route('admin.vendors.verify', $vendor->id) }}" class="m-0">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition-all font-black text-[9px] uppercase tracking-tighter {{ $vendor->status === 'approved' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-400 hover:text-emerald-600' }}">
                                    <i class="ph ph-check-circle-fill text-sm"></i>
                                    <span>Verify</span>
                                </button>
                            </form>
                            
                            <!-- Reject Action -->
                            <form method="POST" action="{{ route('admin.vendors.verify', $vendor->id) }}" class="m-0">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition-all font-black text-[9px] uppercase tracking-tighter {{ $vendor->status === 'rejected' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-400 hover:text-rose-600' }}">
                                    <i class="ph ph-x-circle-fill text-sm"></i>
                                    <span>Reject</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-24 text-center">
                        <div class="flex flex-col items-center justify-center gap-4">
                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-200 border-2 border-dashed border-slate-100">
                                <i class="ph ph-users-three text-4xl"></i>
                            </div>
                            <div>
                                <h5 class="text-slate-800 font-bold">No registered vendors</h5>
                                <p class="text-slate-400 text-sm">Vendor accounts will appear here for verification.</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($vendors->hasPages())
    <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        {{ $vendors->links() }}
    </div>
    @endif
</div>
@endsection
