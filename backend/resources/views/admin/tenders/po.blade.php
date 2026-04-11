<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order #{{ $tender->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white !important; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-16 shadow-lg border border-gray-200">
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-8 mb-8">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight">PURCHASE ORDER</h1>
                <p class="text-slate-500 font-medium mt-2">PO-{{ date('Y') }}-{{ str_pad($tender->id, 4, '0', STR_PAD_LEFT) }}</p>
                <p class="text-slate-500 font-medium mt-1">Date: {{ now()->format('d F Y') }}</p>
            </div>
            <div class="text-right">
                <h2 class="font-extrabold text-2xl text-blue-700 tracking-wider">BIDLYTICS PRO</h2>
                <p class="text-sm font-semibold text-slate-600 mt-1">Gedung Pusat Pemerintahan Lt. 3</p>
                <p class="text-sm text-slate-500">Jakarta, Indonesia</p>
                <p class="text-sm text-slate-500">procurement@example.com</p>
            </div>
        </div>
        
        <div class="flex justify-between mb-16">
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-100 flex-1 mr-8">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Vendor / Supplier:</h3>
                <p class="font-extrabold text-xl text-slate-800">{{ $winner->vendor->name }}</p>
                <p class="text-slate-600 mt-1">{{ $winner->vendor->email }}</p>
                <p class="text-sm text-slate-500 mt-1">Vendor ID: VND-{{ str_pad($winner->vendor->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg border border-blue-100 flex-1">
                <h3 class="text-xs font-bold text-blue-400 uppercase tracking-widest mb-3">Tender Reference:</h3>
                <p class="font-bold text-blue-900 leading-tight">{{ $tender->title }}</p>
                <p class="text-sm text-blue-700 mt-2">Award Date: {{ $winner->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <table class="w-full text-left border-collapse mb-16">
            <thead>
                <tr class="bg-slate-800 text-white">
                    <th class="p-4 font-semibold uppercase tracking-wider text-xs w-16 text-center">No</th>
                    <th class="p-4 font-semibold uppercase tracking-wider text-xs">Description of Project / Goods</th>
                    <th class="p-4 font-semibold uppercase tracking-wider text-xs text-right w-48">Amount (IDR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="p-4 border-b border-gray-200 text-center font-bold text-slate-500">1</td>
                    <td class="p-4 border-b border-gray-200 py-6">
                        <p class="font-bold text-slate-800 text-lg mb-1">{{ $tender->title }}</p>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $tender->description }}</p>
                        @if($tender->specifications)
                        <div class="mt-4 p-3 bg-gray-50 rounded text-sm text-slate-600 font-mono">
                            <ul class="list-disc list-inside">
                                @foreach(json_decode($tender->specifications) as $spec)
                                    <li>{{ $spec }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </td>
                    <td class="p-4 border-b border-gray-200 text-right font-extrabold text-xl text-slate-800 align-top py-6">
                        {{ number_format($winner->winning_amount, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="p-4 text-right font-bold text-slate-500 uppercase tracking-widest">Total Value</td>
                    <td class="p-4 text-right font-black text-2xl text-blue-700 bg-blue-50 border-b-4 border-blue-700">
                        {{ number_format($winner->winning_amount, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="flex justify-between items-end pt-12">
            <div class="text-sm text-slate-500 w-1/2">
                <p class="font-bold mb-1 text-slate-700">Terms & Conditions:</p>
                <p>1. Delivery must match the stated specifications exactly.</p>
                <p>2. Payment processed 30 days after goods receipt.</p>
            </div>
            <div class="text-center w-64">
                <p class="mb-20 text-slate-500 font-medium">Authorized Signature</p>
                <div class="border-t-2 border-slate-800 pt-3">
                    <p class="font-bold text-slate-800">Procurement Manager</p>
                    <p class="text-xs text-slate-500">BidLytics Pro System</p>
                </div>
            </div>
        </div>

        <div class="no-print mt-10 text-center border-t border-gray-200 pt-6">
            <button onclick="window.print()" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition-colors inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                Print PO Document
            </button>
        </div>
    </div>
</body>
</html>
