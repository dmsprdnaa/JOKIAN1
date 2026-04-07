<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Procurement') }} - @yield('title', 'Admin Panel')</title>

    <!-- Fonts & Icons & AlpineJS -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Flatpickr (Premium Date/Time Picker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#2563eb', // blue-600
                        secondary: '#1e293b', // slate-800
                    }
                }
            }
        }
    </script>
    <style>
        /* Premium Flatpickr Theme Customization */
        .flatpickr-calendar {
            @apply rounded-2xl border-none shadow-2xl p-2 !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
        }
        .flatpickr-day.selected {
            @apply bg-blue-600 border-blue-600 rounded-xl !important;
        }
        .flatpickr-day:hover {
            @apply bg-blue-50 border-blue-50 text-blue-600 rounded-xl !important;
        }
        .flatpickr-months .flatpickr-month {
            @apply h-[50px] !important;
        }
        .flatpickr-current-month {
            @apply font-bold text-slate-800 !important;
        }
        .flatpickr-weekday {
            @apply font-bold text-slate-400 text-[10px] uppercase tracking-widest !important;
        }
        .flatpickr-time input:hover, .flatpickr-time input:focus {
            @apply bg-slate-50 !important;
        }
        .flatpickr-calendar.hasTime .flatpickr-time {
            @apply border-t border-slate-100 mt-2 !important;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-slate-50 flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-72 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col shadow-2xl z-20 transition-all duration-300 relative">
        <!-- Logo -->
        <div class="h-20 flex items-center justify-center border-b border-blue-800/50 px-6">
            <div class="flex items-center gap-3 w-full">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg border border-white/20">
                    <i class="ph ph-buildings text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white leading-tight">E-PROC</h1>
                    <p class="text-[10px] text-blue-200 uppercase tracking-widest font-semibold">Tender System</p>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <p class="px-4 text-xs font-bold text-blue-300/70 uppercase tracking-wider mb-2">Main Menu</p>
            
            <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white shadow-inner font-bold' : 'hover:bg-white/10 text-blue-100 hover:text-white' }} rounded-xl transition-all duration-200 cursor-pointer">
                <i class="ph {{ request()->routeIs('admin.dashboard') ? 'ph-squares-four text-white' : 'ph-squares-four group-hover:text-white' }} text-xl transition-colors"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <a href="{{ route('admin.vendors') ?? '#' }}" class="group flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.vendors') ? 'bg-white/20 text-white shadow-inner font-bold' : 'hover:bg-white/10 text-blue-100 hover:text-white' }} rounded-xl transition-all duration-200 cursor-pointer">
                <i class="ph {{ request()->routeIs('admin.vendors') ? 'ph-users text-white' : 'ph-users group-hover:text-white' }} text-xl transition-colors"></i>
                <span class="font-medium text-sm">Vendor Management</span>
            </a>

            <a href="{{ route('admin.tenders') ?? '#' }}" class="group flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.tenders.*') || request()->routeIs('admin.tenders') ? 'bg-white/20 text-white shadow-inner font-bold' : 'hover:bg-white/10 text-blue-100 hover:text-white' }} rounded-xl transition-all duration-200 cursor-pointer">
                <i class="ph {{ request()->routeIs('admin.tenders.*') || request()->routeIs('admin.tenders') ? 'ph-file-text text-white' : 'ph-file-text group-hover:text-white' }} text-xl transition-colors"></i>
                <span class="font-medium text-sm">Tender Events</span>
            </a>
            
            <a href="{{ route('admin.bidding.monitor') }}" class="group flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.bidding.monitor') ? 'bg-white/20 text-white shadow-inner font-bold' : 'hover:bg-white/10 text-blue-100 hover:text-white' }} rounded-xl transition-all duration-200 cursor-pointer">
                <i class="ph {{ request()->routeIs('admin.bidding.monitor') ? 'ph-chart-line-up text-white' : 'ph-chart-line-up group-hover:text-white' }} text-xl transition-colors"></i>
                <span class="font-medium text-sm">Bidding Monitor</span>
            </a>
        </nav>

        <!-- User Profile Footer -->
        <div class="p-5 border-t border-blue-800/50 bg-blue-950/30">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-blue-900/40 border border-blue-800/50">
                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-blue-700 font-bold shadow-inner">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <p class="text-xs text-blue-200 font-medium tracking-wide">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full text-center px-4 py-2 flex items-center justify-center gap-2 text-sm text-blue-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">
                    <i class="ph ph-sign-out text-lg"></i> Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50 relative">
        <!-- Top header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-200/80 flex items-center justify-between px-10 z-10 sticky top-0">
            <div class="flex flex-col">
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">
                    @yield('header', 'Dashboard')
                </h2>
                <p class="text-xs text-slate-500 font-medium">@yield('subheader', 'Overview & Statistics')</p>
            </div>
            
            <div class="flex items-center gap-5">
                <!-- Notifications Dropdown Modal -->
                <div x-data="{ open: false, hasUnread: true }" class="relative inline-block">
                    <button @click="open = !open; hasUnread = false" @click.away="open = false" class="relative focus:outline-none flex items-center justify-center">
                        <i class="ph ph-bell text-2xl text-slate-400 hover:text-blue-500 transition-colors cursor-pointer" :class="open ? 'text-blue-500' : ''"></i>
                        <span x-show="hasUnread" class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full animate-pulse shadow-sm shadow-red-500/50"></span>
                    </button>
                    
                    <!-- Dropdown Panel -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                         style="display: none;"
                         class="absolute right-0 mt-4 w-80 bg-white rounded-2xl shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden z-50 origin-top-right">
                        
                        <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                            <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5"><i class="ph ph-bell-ringing text-blue-500"></i> Notifications</h3>
                            <button class="text-[10px] font-bold text-blue-600 uppercase tracking-wider hover:text-blue-800 transition-colors">Mark read</button>
                        </div>
                        
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-50">
                            <!-- Notification Item -->
                            <div class="p-4 hover:bg-slate-50 transition-colors cursor-pointer flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="ph ph-info font-bold"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-xs">Welcome to Admin Dashboard</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Your panel is fully set up. Managing vendors and tenders is now easier than ever.</p>
                                    <p class="text-[10px] text-slate-400 mt-2 font-medium flex items-center gap-1"><i class="ph ph-clock"></i> Just now</p>
                                </div>
                            </div>
                            
                            <!-- Notification Item -->
                            <div class="p-4 hover:bg-slate-50 transition-colors cursor-pointer flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="ph ph-check-circle font-bold"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-xs">System Initialization Ready</h4>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Database has been reset. Zero active bids right now.</p>
                                    <p class="text-[10px] text-slate-400 mt-2 font-medium flex items-center gap-1"><i class="ph ph-clock"></i> 2 mins ago</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 border-t border-slate-100 text-center bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors">
                            <span class="text-xs font-bold text-slate-600">View All History</span>
                        </div>
                    </div>
                </div>
                
                <div class="h-8 w-px bg-gray-200"></div>
                <span class="text-sm font-medium text-slate-500 flex items-center gap-2">
                    <i class="ph ph-calendar-blank text-lg"></i>
                    {{ now()->format('l, d F Y') }}
                </span>
            </div>
        </header>
        
        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-10 relative">
            <!-- decorative background elements -->
            <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-blue-50/50 to-transparent -z-10 pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto space-y-8">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- SweetAlert2 UI for Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Bagus!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#2563eb', /* blue-600 */
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-100 shadow-2xl',
                        title: 'text-slate-800 font-bold',
                        confirmButton: 'rounded-xl font-semibold px-6 py-2.5 transition-colors duration-200'
                    }
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Ups!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#ef4444', /* red-500 */
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-100 shadow-2xl',
                        title: 'text-slate-800 font-bold',
                        confirmButton: 'rounded-xl font-semibold px-6 py-2.5 transition-colors duration-200'
                    }
                });
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
