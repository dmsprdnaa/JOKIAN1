<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BidLytics Pro') }} - Admin Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 flex h-screen overflow-hidden">

        <!-- Left Side Premium Gradient -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-900 via-blue-700 to-blue-500 relative flex-col justify-between p-12 text-white">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span class="text-2xl font-extrabold tracking-wider">BIDLYTICS PRO</span>
                </div>
                
                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6">
                    Streamline your <br> vendor management <br> beautifully.
                </h1>
                <p class="text-blue-100 text-lg max-w-md">
                    Access the admin portal to review vendors, manage procurement events, and evaluate bids in real-time.
                </p>
            </div>

            <!-- Abstract Background Elements -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none opacity-20">
                <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white blur-3xl"></div>
                <div class="absolute top-1/2 right-12 w-64 h-64 rounded-full bg-blue-300 blur-3xl mix-blend-overlay"></div>
                <div class="absolute -bottom-24 left-1/3 w-80 h-80 rounded-full bg-blue-400 blur-3xl mb-12 mix-blend-overlay"></div>
            </div>

            <div class="relative z-10 text-sm font-medium text-blue-200">
                &copy; {{ date('Y') }} BIDLYTICS PRO. All rights reserved.
            </div>
        </div>

        <!-- Right Side Login Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 sm:p-12 lg:p-24 bg-white relative">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center justify-center gap-3 mb-10">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-900 tracking-wide">BidLytics</span>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold text-gray-900">Welcome Admin</h2>
                    <p class="text-gray-500 mt-2 font-medium">Please enter your credentials to access the admin panel.</p>
                </div>

                {{ $slot }}
            </div>
        </div>

    <!-- SweetAlert2 UI for Guest Validation/Status -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if(session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('status') }}",
                    confirmButtonColor: '#2563eb',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-100 shadow-2xl',
                        title: 'text-slate-800 font-bold',
                        confirmButton: 'rounded-xl font-semibold px-6 py-2.5 transition-colors duration-200'
                    }
                });
            @endif

            @if($errors->any())
                let errorMessages = '';
                @foreach ($errors->all() as $error)
                    errorMessages += "• {{ $error }}\n";
                @endforeach
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    text: errorMessages,
                    confirmButtonColor: '#ef4444',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-100 shadow-2xl',
                        title: 'text-slate-800 font-bold text-center',
                        confirmButton: 'rounded-xl font-semibold px-6 py-2.5 transition-colors duration-200'
                    }
                });
            @endif
        });
    </script>
    </body>
</html>
