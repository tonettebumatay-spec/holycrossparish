<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Holy Cross Parish Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js CDN (Essential for the button to work) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- ========================================== -->
    <!-- FLATPICKR CSS (Para sa Calendar Design)    -->
    <!-- ========================================== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">

    <style>
        .flatpickr-day.selected, 
        .flatpickr-day.startRange, 
        .flatpickr-day.endRange, 
        .flatpickr-day.selected.inRange, 
        .flatpickr-day.startRange.inRange, 
        .flatpickr-day.endRange.inRange, 
        .flatpickr-day.selected:focus, 
        .flatpickr-day.startRange:focus, 
        .flatpickr-day.endRange:focus, 
        .flatpickr-day.selected:hover, 
        .flatpickr-day.startRange:hover, 
        .flatpickr-day.endRange:hover {
            background: #4FD1C5 !important;
            border-color: #4FD1C5 !important;
            color: #1A202C !important;
            font-weight: bold;
        }

        .flatpickr-months .flatpickr-month {
            background: #2D3748 !important;
        }
        
        .flatpickr-months .flatpickr-prev-month, 
        .flatpickr-months .flatpickr-next-month,
        .flatpickr-current-month .flatpickr-monthDropdown-months,
        .flatpickr-current-month input.cur-year {
            color: #ffffff !important;
            fill: #ffffff !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-[#f3f4f6]">
    <div class="min-h-screen">
        <header class="bg-white pt-10 pb-6 px-10 border-b border-gray-100">
            <div class="max-w-7xl mx-auto flex justify-between items-start">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-[#4d290a] shadow-sm overflow-hidden">
                        <img src="{{ asset('images/parishlogo.png') }}" class="w-full h-full object-cover" alt="Parish Logo">
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Holy Cross Parish Portal</h1>
                        <p class="text-gray-500 text-lg mt-2 font-medium">Welcome back, {{ Auth::user()->name }}</p>
                    </div>
                </div>
                
                <!-- ✅ DINAGDAG: Notification Bell at Logout Button Container -->
                <div class="flex items-center gap-4">
                    <!-- Notification Bell -->
                    <div class="relative cursor-pointer">
                        <svg class="w-7 h-7 text-gray-600 hover:text-gray-900 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <!-- Red Dot Indicator (Lalabas kapag may notification) -->
                        <span id="notif-dot" class="hidden absolute top-0 right-0 block h-3 w-3 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-[#e11d48] hover:bg-[#be123c] text-white px-8 py-2 rounded-full font-semibold transition shadow-md uppercase text-sm tracking-wider">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main>
            @if(isset($header))
                <div class="max-w-7xl mx-auto px-6 pt-6">
                    {{ $header }}
                </div>
            @endif

            @if(session('success'))
                <div id="flash-success" class="max-w-7xl mx-auto px-6 mt-6 transition-opacity duration-500">
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg shadow-sm">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div id="flash-error" class="max-w-7xl mx-auto px-6 mt-6 transition-opacity duration-500">
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg shadow-sm">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <!-- ========================================== -->
    <!-- FLATPICKR JS (Para gumana ang Calendar)    -->
    <!-- ========================================== -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- ✅ DINAGDAG: SweetAlert at Vite (Para sa Notification) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/js/app.js'])

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // I-initialize ang Datepicker sa lahat ng input na may class na "flatpickr-date"
            flatpickr(".flatpickr-date", {
                dateFormat: "Y-m-d",
                defaultDate: "today",
                theme: "dark",
                allowInput: false,
            });

            // Optional: Para sa Time input
            flatpickr(".flatpickr-time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
                time_24hr: false,
                theme: "dark",
                allowInput: false,
            });

            // 👇 AUTO-DISMISS FLASH MESSAGES 👇
            const flashSuccess = document.getElementById('flash-success');
            if (flashSuccess) {
                setTimeout(() => {
                    flashSuccess.style.opacity = '0'; 
                    setTimeout(() => flashSuccess.remove(), 500); 
                }, 3000); 
            }

            const flashError = document.getElementById('flash-error');
            if (flashError) {
                setTimeout(() => {
                    flashError.style.opacity = '0';
                    setTimeout(() => flashError.remove(), 500);
                }, 3000);
            }

            // ==========================================
            // ✅ DINAGDAG: REAL-TIME NOTIFICATION LISTENER
            // ==========================================
            if (window.Echo) {
                window.Echo.channel('admin-notifications')
                    .listen('.NewAdminNotification', (e) => {
                        
                        // 1. Ipakita ang Red Dot sa Bell
                        const notifDot = document.getElementById('notif-dot');
                        if (notifDot) notifDot.classList.remove('hidden');

                        // 2. Ipakita ang SweetAlert Pop-up
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true,
                        });

                        Toast.fire({
                            icon: 'info',
                            title: e.title,
                            text: e.message,
                        });
                    });
            }
        });
    </script>
</body>
</html>