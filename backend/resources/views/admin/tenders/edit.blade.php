@extends('layouts.admin')

@section('title', 'Edit Tender')
@section('header', 'Edit Tender')
@section('subheader', 'Update project specifications and bidding timelines')

@section('content')

<div class="max-w-4xl">
    <form action="{{ route('admin.tenders.update', $tender->id) }}" method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @csrf
        @method('PUT')

        {{-- Validation Error Display --}}
        @if($errors->any())
        <div class="mx-8 mt-6 p-4 bg-red-50 border border-red-200 rounded-xl">
            <div class="flex items-center gap-2 mb-2">
                <i class="ph ph-warning-circle text-red-500 text-xl"></i>
                <h4 class="font-bold text-red-700 text-sm">Terdapat kesalahan pada data yang diinput:</h4>
            </div>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <div class="p-8 space-y-8">
            <!-- Basic Info -->
            <section>
                <div class="flex items-center gap-2 border-b border-gray-100 pb-2 mb-6">
                    <i class="ph ph-file-text text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-slate-800">Basic Information</h3>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tender Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $tender->title) }}" required class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5 px-4 shadow-sm text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Description <span class="text-red-500">*</span></label>
                        <textarea name="description" required rows="3" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5 px-4 shadow-sm text-sm">{{ old('description', $tender->description) }}</textarea>
                    </div>

                    <div x-data="{ 
                        rawBudget: '{{ $tender->budget }}', 
                        formattedBudget: '{{ $tender->budget ? number_format($tender->budget, 0, ',', '.') : '' }}', 
                        formatBudget(val) {
                            let number = val.replace(/[^0-9]/g, '');
                            this.rawBudget = number;
                            return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        }
                    }">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Estimated Budget (Optional)</label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</div>
                            <input type="text" x-model="formattedBudget" @input="formattedBudget = formatBudget($event.target.value)" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2.5 pl-12 pr-4 shadow-sm text-sm font-bold text-emerald-600">
                            <input type="hidden" name="budget" :value="rawBudget">
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1 italic"><i class="ph ph-info"></i> Leave empty if you don't want to disclose the budget range.</p>
                    </div>

                    <div x-data='{ 
                        specs: {!! $tender->specifications ?: "[\"\"]" !!}, 
                        addSpec() { this.specs.push("") }, 
                        removeSpec(index) { if(this.specs.length > 1) this.specs.splice(index, 1) } 
                    }'>
                        <label class="block text-sm font-semibold text-slate-700 mb-2 flex justify-between items-center">
                            <span>Project Specifications</span>
                            <button type="button" @click="addSpec()" class="text-[10px] bg-blue-50 text-blue-600 px-2 py-1 rounded-md font-bold uppercase tracking-wider hover:bg-blue-600 hover:text-white transition-all flex items-center gap-1">
                                <i class="ph ph-plus-circle"></i> Add Item
                            </button>
                        </label>
                        
                        <div class="space-y-3">
                            <template x-for="(spec, index) in specs" :key="index">
                                <div class="flex gap-3 group items-center" 
                                     x-show="true"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 -translate-x-4"
                                     x-transition:enter-end="opacity-100 translate-x-0">
                                    <div class="relative flex-1">
                                        <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center justify-center">
                                            <div class="w-6 h-6 rounded-lg bg-slate-100 text-[10px] font-bold text-slate-400 flex items-center justify-center group-focus-within:bg-blue-600 group-focus-within:text-white transition-all duration-300" x-text="index + 1"></div>
                                        </div>
                                        <input type="text" name="spec_items[]" x-model="specs[index]" 
                                               class="w-full rounded-2xl border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 py-3 pl-12 pr-4 shadow-sm text-sm transition-all bg-slate-50/30 focus:bg-white">
                                    </div>
                                    <button type="button" @click="removeSpec(index)" 
                                            class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-300 hover:text-rose-500 hover:bg-rose-50 transition-all active:scale-90" 
                                            title="Remove Item">
                                        <i class="ph ph-trash text-xl"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2 italic font-medium"><i class="ph ph-info"></i> These requirements will be visible to all vendors as a checklist.</p>
                    </div>
                </div>
            </section>

            <!-- Timelines -->
            <section>
                <div class="flex items-center gap-2 border-b border-gray-100 pb-2 mb-6">
                    <i class="ph ph-calendar text-blue-500 text-xl"></i>
                    <h3 class="text-lg font-bold text-slate-800">Critical Timelines</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl border border-gray-100 bg-slate-50/50 space-y-5 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-gray-100/50 pb-2 mb-4">
                            <i class="ph ph-calendar-blank text-blue-500 text-xl"></i>
                            <h4 class="font-bold text-slate-800 text-sm tracking-tight">Project Duration</h4>
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Start Date <span class="text-red-500">*</span></label>
                                <div class="relative cursor-pointer group">
                                    <i class="ph ph-calendar absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 z-10 group-hover:text-blue-500 transition-colors"></i>
                                    <input type="text" name="start_date" id="start_date" value="{{ old('start_date', $tender->start_date) }}" required readonly class="datepicker w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all cursor-pointer">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">End Date <span class="text-red-500">*</span></label>
                                <div class="relative cursor-pointer group">
                                    <i class="ph ph-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 z-10 group-hover:text-blue-500 transition-colors"></i>
                                    <input type="text" name="end_date" id="end_date" value="{{ old('end_date', $tender->end_date) }}" required readonly class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl border border-amber-100 bg-amber-50/30 space-y-5 shadow-sm">
                        <div class="flex items-center gap-2 border-b border-amber-200/30 pb-2 mb-4">
                            <i class="ph ph-gavel text-amber-600 text-xl"></i>
                            <h4 class="font-bold text-amber-800 text-sm tracking-tight">Bidding Window</h4>
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-amber-900/40 uppercase tracking-wider mb-2">Bidding Open Time <span class="text-red-500">*</span></label>
                                <div class="relative cursor-pointer group">
                                    <i class="ph ph-clock absolute left-4 top-1/2 -translate-y-1/2 text-amber-400 z-10 group-hover:text-amber-600 transition-colors"></i>
                                    <input type="text" name="bidding_start_time" value="{{ old('bidding_start_time', \Carbon\Carbon::parse($tender->bidding_start)->format('H:i')) }}" required readonly class="timepicker w-full rounded-xl border-amber-100 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all text-amber-900 cursor-pointer">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-amber-900/40 uppercase tracking-wider mb-2">Bidding Close Time <span class="text-red-500">*</span></label>
                                <div class="relative cursor-pointer group">
                                    <i class="ph ph-clock-countdown absolute left-4 top-1/2 -translate-y-1/2 text-amber-400 z-10 group-hover:text-amber-600 transition-colors"></i>
                                    <input type="text" name="bidding_end_time" value="{{ old('bidding_end_time', \Carbon\Carbon::parse($tender->bidding_end)->format('H:i')) }}" required readonly class="timepicker w-full rounded-xl border-amber-100 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all text-amber-900 font-bold cursor-pointer">
                                </div>
                                <p class="text-[10px] text-amber-600 mt-2 flex items-center gap-1 font-medium"><i class="ph ph-warning-circle"></i> Bidding stops strictly at this time.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-6 rounded-2xl border border-indigo-100 bg-indigo-50/20 shadow-sm">
                    <div class="flex items-center gap-2 border-b border-indigo-200/30 pb-2 mb-6">
                        <i class="ph ph-chats-circle text-indigo-600 text-xl"></i>
                        <h4 class="font-bold text-indigo-800 text-sm tracking-tight">Aanwijzing Window (Optional)</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-bold text-indigo-900/40 uppercase tracking-wider mb-2">Aanwijzing Start</label>
                            <div class="relative cursor-pointer group">
                                <i class="ph ph-broadcast absolute left-4 top-1/2 -translate-y-1/2 text-indigo-400 z-10 group-hover:text-indigo-600 transition-colors"></i>
                                <input type="text" name="aanwijzing_start" value="{{ old('aanwijzing_start', $tender->aanwijzing_start ? \Carbon\Carbon::parse($tender->aanwijzing_start)->format('Y-m-d H:i') : '') }}" readonly class="datetimepicker w-full rounded-xl border-indigo-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all text-indigo-900 cursor-pointer">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-indigo-900/40 uppercase tracking-wider mb-2">Aanwijzing End</label>
                            <div class="relative cursor-pointer group">
                                <i class="ph ph-timer absolute left-4 top-1/2 -translate-y-1/2 text-indigo-400 z-10 group-hover:text-indigo-600 transition-colors"></i>
                                <input type="text" name="aanwijzing_end" value="{{ old('aanwijzing_end', $tender->aanwijzing_end ? \Carbon\Carbon::parse($tender->aanwijzing_end)->format('Y-m-d H:i') : '') }}" readonly class="datetimepicker w-full rounded-xl border-indigo-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 py-2.5 pl-12 pr-4 text-sm bg-white shadow-sm transition-all text-indigo-900 cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="pt-4 mt-8 border-t border-gray-100">
                <input type="hidden" name="status" value="{{ $tender->status }}">
            </section>

        </div>

        <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.tenders.show', $tender->id) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-gray-200 transition-colors">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md transition-colors flex items-center gap-2">
                <i class="ph ph-floppy-disk"></i> Save Tender
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        try {
            // 1. Start Date Picker
            const endPicker = flatpickr("#end_date", {
                disableMobile: true,
                animate: true,
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
            });

            flatpickr("#start_date", {
                disableMobile: true,
                animate: true,
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                onChange: function(selectedDates, dateStr) {
                    if (endPicker) {
                        endPicker.set('minDate', dateStr);
                    }
                }
            });

            // 2. Time Only Pickers
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                disableMobile: true,
                allowInput: false
            });

            // 3. DateTime Pickers (Aanwijzing)
            flatpickr(".datetimepicker", {
                enableTime: true,
                altInput: true,
                altFormat: "F j, Y - H:i",
                dateFormat: "Y-m-d H:i",
                time_24hr: true,
                disableMobile: true,
                allowInput: false
            });
        } catch (e) {
            console.error("Flatpickr initialization failed:", e);
        }
    });
</script>
@endpush
