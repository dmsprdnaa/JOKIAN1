@extends('layouts.admin')

@section('title', 'Manage Tender: ' . $tender->title)
@section('header', 'Tender Management')
@section('subheader', $tender->title)

@section('content')

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3 text-emerald-700">
    <i class="ph ph-check-circle text-xl"></i>
    <p class="font-medium">{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 flex items-center gap-3 text-red-700">
    <i class="ph ph-warning-circle text-xl"></i>
    <p class="font-medium">{{ session('error') }}</p>
</div>
@endif

@if(!$winner && $tender->status === 'closed')
<div class="mb-8 p-6 rounded-3xl bg-blue-600 shadow-xl shadow-blue-500/20 text-white flex flex-wrap items-center justify-between gap-6 animate-[fadeIn_0.5s_ease-out] relative overflow-hidden group">
    <i class="ph ph-target text-[200px] absolute -right-10 -bottom-10 opacity-10 rotate-12 transition-transform duration-700 group-hover:scale-125"></i>
    <div class="relative z-10 flex items-center gap-5">
        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-3xl">
            <i class="ph ph-crown-simple-fill"></i>
        </div>
        <div>
            <h3 class="text-xl font-black tracking-tight leading-tight uppercase">Seleksi Pemenang Dibutuhkan</h3>
            <p class="text-blue-100 text-sm font-medium mt-1">Masa penawaran telah berakhir. Silakan tinjau dan pilih vendor terbaik di bawah ini.</p>
        </div>
    </div>
    <div class="relative z-10">
        <a href="#bidding-monitor" class="px-6 py-3 bg-white text-blue-600 hover:bg-blue-50 font-black text-xs uppercase tracking-widest rounded-2xl transition-all shadow-lg active:scale-95 flex items-center gap-2">
            Lihat Penawaran <i class="ph ph-arrow-down-bold"></i>
        </a>
    </div>
</div>
@endif

<!-- Progress Stepper -->
<div class="mb-8 bg-white/50 backdrop-blur-sm rounded-3xl p-8 border border-white shadow-sm overflow-x-auto">
    <div class="flex items-center min-w-[800px]">
        @php
            $steps = [
                ['id' => 'draft', 'label' => 'Drafting', 'icon' => 'ph-pencil-line'],
                ['id' => 'open', 'label' => 'Published', 'icon' => 'ph-broadcast'],
                ['id' => 'aanwijzing', 'label' => 'Aanwijzing', 'icon' => 'ph-info'],
                ['id' => 'bidding', 'label' => 'Bidding', 'icon' => 'ph-chart-line-up'],
                ['id' => 'closed', 'label' => 'Selection', 'icon' => 'ph-lock-simple'],
                ['id' => 'finished', 'label' => 'Finished', 'icon' => 'ph-check-circle']
            ];
            $currentStatusIndex = array_search($tender->status, array_column($steps, 'id'));
        @endphp

        @foreach($steps as $index => $step)
            <div class="flex-1 relative flex flex-col items-center group">
                <!-- Connector Line -->
                @if(!$loop->last)
                    <div class="absolute top-5 left-1/2 w-full h-[2px] 
                        {{ $index < $currentStatusIndex ? 'bg-blue-600' : 'bg-slate-200' }} transition-colors duration-500">
                    </div>
                @endif

                <!-- Circle Icon -->
                <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 transition-all duration-500 {{ $index <= $currentStatusIndex ? ($index === $currentStatusIndex ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30 scale-125 ring-4 ring-blue-100' : 'bg-blue-100 text-blue-600') : 'bg-slate-100 text-slate-400' }}">
                    <i class="ph {{ $step['icon'] }} {{ $index === $currentStatusIndex ? 'animate-pulse' : '' }}"></i>
                </div>

                <!-- Label -->
                <div class="mt-4 text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest {{ $index <= $currentStatusIndex ? 'text-slate-800' : 'text-slate-400' }}">
                        {{ $step['label'] }}
                    </p>
                    @if($index === $currentStatusIndex)
                        <span class="text-[9px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold">Active Now</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left Column: Details -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Status Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Current Status</h3>
                @if($tender->status !== 'finished')
                    <a href="{{ route('admin.tenders.edit', $tender->id) }}" class="text-[10px] bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg border border-blue-100 font-bold uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all flex items-center gap-1.5 active:scale-95 shadow-sm">
                        <i class="ph ph-pencil-simple"></i> Edit
                    </a>
                @endif
            </div>
            <div class="mt-4">
                <div class="flex flex-wrap gap-2.5">
                    @foreach(['draft', 'open', 'aanwijzing', 'bidding', 'closed', 'finished'] as $status)
                        <form method="POST" action="{{ route('admin.tenders.status', $tender->id) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <button type="submit" 
                                    @if($tender->status === 'finished') disabled @endif
                                    class="px-5 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all duration-300 border flex items-center gap-3 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:border-gray-100 disabled:hover:text-slate-400 disabled:hover:bg-white
                                {{ $tender->status === $status 
                                    ? ($status === 'finished' ? 'bg-emerald-600 text-white border-emerald-600 shadow-lg shadow-emerald-500/30 !opacity-100' : 
                                      ($status === 'closed' ? 'bg-rose-600 text-white border-rose-600 shadow-lg shadow-rose-500/30' : 
                                      ($status === 'bidding' ? 'bg-amber-500 text-white border-amber-500 shadow-lg shadow-amber-500/30 ring-4 ring-amber-500/10' :
                                      'bg-blue-600 text-white border-blue-600 shadow-lg shadow-blue-500/30'))) 
                                    : 'bg-white text-slate-400 border-gray-100 hover:border-blue-300 hover:text-blue-600 hover:bg-blue-50/30 hover:translate-y-[-1px]' }}">
                                
                                <div class="w-2 h-2 rounded-full 
                                    {{ $tender->status === $status ? 'bg-white animate-pulse' : 'bg-slate-200' }}">
                                </div>

                                <span class="flex items-center gap-2">
                                    <i class="ph {{ 
                                        $status === 'draft' ? 'ph-pencil-line' : (
                                        $status === 'open' ? 'ph-broadcast' : (
                                        $status === 'aanwijzing' ? 'ph-info' : (
                                        $status === 'bidding' ? 'ph-chart-line-up' : (
                                        $status === 'closed' ? 'ph-lock-simple' : 'ph-check-circle'
                                        ))))
                                    }}"></i>
                                    {{ $status }}
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Aanwijzing Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 overflow-hidden">
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Aanwijzing Documents</h3>
            <div class="space-y-4 mb-6">
                @forelse($aanwijzings as $a)
                    <div class="p-3 bg-indigo-50 border border-indigo-100 rounded-xl flex flex-col items-start">
                        <h4 class="font-bold text-indigo-800 text-sm">{{ $a->title }}</h4>
                        <p class="text-xs text-indigo-600 mt-1 mb-2">{{ $a->description }}</p>
                        @if($a->file_path)
                            <a href="{{ route('admin.secure.download', ['path' => $a->file_path]) }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition-colors shadow">
                                <i class="ph ph-download-simple"></i> Attachment (Secure)
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-400 italic">No aanwijzing documents currently.</p>
                @endforelse
            </div>
            
            @if($tender->status !== 'finished')
            <form method="POST" action="{{ route('admin.tenders.aanwijzing', $tender->id) }}" enctype="multipart/form-data" class="border-t border-gray-100 pt-4 mt-2">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="title" required class="w-full text-sm rounded-lg border-gray-200">
                    <textarea name="description" required rows="2" class="w-full text-sm rounded-lg border-gray-200"></textarea>
                    
                    <label class="flex items-center justify-center gap-2 cursor-pointer bg-slate-50 border border-slate-200 border-dashed text-slate-500 rounded-lg px-3 py-2.5 text-xs font-semibold hover:bg-slate-100 hover:text-slate-700 transition-colors">
                        <i class="ph ph-paperclip text-lg"></i> Attach File (Optional)
                        <input type="file" name="file" class="hidden">
                    </label>

                    <button class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow">Publish Info & Document</button>
                </div>
            </form>
            @endif
        </div>
    </div>

    <!-- Right Column: Bidding & Winner Selection -->
    <div class="lg:col-span-2 space-y-6" x-data="{ showRatingModal: false, showDescModal: false, activeDesc: '' }">
        @if($winner)
            <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-8 shadow-lg shadow-emerald-500/20 text-white relative overflow-hidden">
                <i class="ph ph-trophy text-9xl absolute -right-6 -bottom-6 opacity-20 rotate-12"></i>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-2 text-emerald-100 font-semibold uppercase tracking-wider text-sm">
                        <i class="ph ph-check-circle"></i> Tender Concluded
                    </div>
                    <h3 class="text-3xl font-extrabold mb-1">{{ $winner->vendor->name }}</h3>
                    <p class="text-emerald-100 text-lg mb-6">Winning Bid: Rp {{ number_format($winner->winning_amount, 0, ',', '.') }}</p>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.tenders.po', $tender->id) }}" target="_blank" class="px-5 py-2.5 bg-white text-emerald-700 hover:bg-emerald-50 font-bold rounded-xl transition-colors shadow-sm inline-flex items-center gap-2">
                            <i class="ph ph-file-pdf"></i> Generate PO Document
                        </a>

                        @php
                            $vendorPoLink = URL::signedRoute('vendor.po.public', ['tender' => $tender->id, 'user_id' => $winner->user_id]);
                        @endphp
                        
                        <button onclick="navigator.clipboard.writeText('{{ $vendorPoLink }}'); Swal.fire({ icon: 'success', title: 'Link Disalin!', text: 'Link PO Vendor siap dikirim ke WhatsApp/Email.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });" 
                                class="px-5 py-2.5 bg-emerald-400/20 border border-emerald-400/30 text-white hover:bg-emerald-400/40 font-bold rounded-xl transition-colors inline-flex items-center gap-3 group">
                            <i class="ph ph-link text-lg group-hover:rotate-45 transition-transform"></i>
                            Copy Link Vendor
                        </button>

                        @if(!$winner->rating)
                            <button @click="showRatingModal = true" class="px-5 py-2.5 bg-emerald-700/30 border border-emerald-400/30 text-white hover:bg-emerald-700/50 font-bold rounded-xl transition-colors inline-flex items-center gap-2">
                                <i class="ph ph-star"></i> Beri Penilaian Vendor
                            </button>
                        @else
                            <div class="px-5 py-2.5 bg-emerald-700/30 border border-emerald-400/30 text-white font-bold rounded-xl inline-flex items-center gap-3">
                                <div class="flex text-amber-300">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="ph ph-star{{ $i <= $winner->rating ? '-fill' : '' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-xs">Rating Terkirim</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modal Rating -->
            <div x-show="showRatingModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                 style="display: none;">
                <div @click.away="showRatingModal = false" class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl animate-[zoomIn_0.3s_ease-out]">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Penilaian Internal Vendor</h3>
                        <button @click="showRatingModal = false" class="text-slate-400 hover:text-slate-600 text-2xl"><i class="ph ph-x-bold"></i></button>
                    </div>
                    
                    <form method="POST" action="{{ route('admin.tenders.rate', $tender->id) }}">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3 text-center">Berapa Bintang? (Internal Admin)</label>
                                <div class="flex justify-center gap-3 text-4xl" x-data="{ rating: 0 }">
                                    <template x-for="i in 5">
                                        <button type="button" @click="rating = i" class="transition-all hover:scale-110 active:scale-95">
                                            <i class="ph-star-fill text-slate-200" :class="rating >= i ? 'text-amber-400' : 'text-slate-200'"></i>
                                        </button>
                                    </template>
                                    <input type="hidden" name="rating" x-model="rating" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Review / Catatan Internal</label>
                                <textarea name="review" rows="4" class="w-full rounded-2xl border-gray-100 bg-slate-50 text-sm focus:ring-4 focus:ring-blue-500/10 placeholder:text-slate-300" placeholder="Berikan ulasan tentang kinerja vendor selama tender ini..."></textarea>
                            </div>

                            <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-emerald-500/20 active:scale-95 transition-all"> Simpan Penilaian </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Analytics Section (Bar Chart) -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden p-6">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2"><i class="ph ph-chart-bar-fill text-blue-500"></i> Analisa Persaingan Harga</h3>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest bg-slate-50 px-3 py-1 rounded-full border border-slate-100">Bidding Analytics</span>
            </div>
            <div class="h-64 relative">
                <canvas id="biddingChart"></canvas>
            </div>
        </div>

        <div id="bidding-monitor" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2"><i class="ph ph-chart-bar text-amber-500"></i> Pantau Penawaran (Bidding Monitor)</h3>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 min-w-max">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-wider">
                        <tr>
                            <th class="px-3 py-3">Vendor</th>
                            <th class="px-3 py-3 text-center">Bid Amount</th>
                            <th class="px-3 py-3 text-center">Submission</th>
                            <th class="px-3 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($biddings as $bid)
                        <tr class="hover:bg-blue-50/30 transition-all duration-300 group {{ $winner && $winner->bidding_id === $bid->id ? 'bg-emerald-50/30' : '' }}">
                            <td class="px-3 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                        <i class="ph ph-user text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-slate-800 text-xs tracking-tight">{{ $bid->vendor->name }}</h4>
                                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ $bid->vendor->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <div class="flex flex-col items-center">
                                    @php
                                        $isOverBudget = $tender->budget && $bid->bid_amount > $tender->budget;
                                    @endphp
                                    <div class="flex items-center gap-1.5">
                                        <span class="{{ $isOverBudget ? 'text-rose-600' : 'text-emerald-600' }} font-black text-base tracking-tighter">Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}</span>
                                        @if($isOverBudget)
                                            <span class="px-1.5 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[8px] font-black uppercase tracking-tighter shadow-sm" title="Melebihi budget"><i class="ph ph-warning-circle"></i> Over</span>
                                        @endif
                                        @if($loop->first && !$winner && !$isOverBudget)
                                            <span class="px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[8px] font-black uppercase tracking-tighter shadow-sm">REKOMENDASI</span>
                                        @endif
                                    </div>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase">Nilai Penawaran</span>

                                    @if($bid->description)
                                        <button @click="activeDesc = {{ json_encode($bid->description) }}; showDescModal = true" class="text-[8px] text-blue-600 font-bold uppercase tracking-widest mt-1 flex items-center gap-1 hover:bg-blue-100 transition-colors bg-blue-50/70 px-1.5 py-1 rounded text-left border border-blue-100 w-fit active:scale-95">
                                            <i class="ph ph-file-text text-xs"></i> Form Deskripsi
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-slate-600 font-bold text-[11px]">{{ $bid->bidded_at->format('d M Y') }}</span>
                                    <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest">{{ $bid->bidded_at->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-right">
                                @if(!$winner && ($tender->status === 'closed' || $tender->status === 'bidding'))
                                    <form method="POST" action="{{ route('admin.tenders.winner', $tender->id) }}">
                                        @csrf
                                        <input type="hidden" name="bidding_id" value="{{ $bid->id }}">
                                        <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[9px] font-black uppercase tracking-widest transition-all shadow-md shadow-blue-500/20 active:scale-95 whitespace-nowrap">
                                            Select Winner
                                        </button>
                                    </form>
                                @elseif($winner && $winner->bidding_id === $bid->id)
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase tracking-widest border border-emerald-200">
                                        <i class="ph ph-crown-simple-fill"></i> Selected
                                    </div>
                                @else
                                    <span class="text-[9px] font-black uppercase tracking-widest text-slate-300">Reviewed</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-3 py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-200 border-2 border-dashed border-slate-100">
                                        <i class="ph ph-chart-bar text-xl"></i>
                                    </div>
                                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">No bids submitted yet</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Description -->
        <div x-show="showDescModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
             style="display: none;">
            <div @click.away="showDescModal = false" class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl animate-[zoomIn_0.3s_ease-out]">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight flex items-center gap-2">
                        <i class="ph ph-file-text text-blue-500"></i> Deskripsi Penawaran
                    </h3>
                    <button @click="showDescModal = false" class="text-slate-400 hover:text-slate-600 text-2xl"><i class="ph ph-x-bold"></i></button>
                </div>
                
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 max-h-[60vh] overflow-y-auto w-full">
                    <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-wrap" x-text="activeDesc"></p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button @click="showDescModal = false" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all focus:ring-4 focus:ring-slate-100 active:scale-95"> Tutup </button>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bottom Section: Activity Logs (Audit Trail) -->
<div class="mt-8 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-12">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-slate-50/50">
        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <i class="ph ph-fingerprint text-blue-500 text-xl"></i> Riwayat Aktivitas & Audit Trail
        </h3>
        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase tracking-widest rounded-full">Protokol Keamanan Aktif</span>
    </div>
    <div class="p-0">
        <div class="grid grid-cols-1 divide-y divide-slate-50">
            @foreach($activities as $log)
                <div class="p-5 flex items-start gap-5 hover:bg-slate-50/50 transition-colors group">
                    <div class="w-12 h-12 flex-shrink-0 rounded-2xl flex items-center justify-center text-xl
                        {{ $log->action === 'status_change' ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600' }} shadow-sm">
                        <i class="ph {{ $log->action === 'status_change' ? 'ph-arrow-square-out' : ($log->action === 'winner_selected' ? 'ph-crown' : 'ph-shield-check') }}"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                            <h5 class="text-sm font-extrabold text-slate-800 tracking-tight">{{ $log->description }}</h5>
                            <span class="text-[11px] font-bold text-slate-400 italic">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] font-black uppercase text-slate-400 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">ID: #{{ $log->id }}</span>
                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest"><i class="ph ph-user-circle-fill"></i> Dioperasikan oleh {{ $log->user->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
            @if($activities->isEmpty())
                <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada aktivitas tercatat untuk tender ini.</div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('biddingChart').getContext('2d');
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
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
                        ticks: { font: { size: 10, weight: 'bold' } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush

@endsection
