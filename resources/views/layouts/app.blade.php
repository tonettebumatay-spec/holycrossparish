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

    <!-- Alpine.js CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- FLATPICKR CSS -->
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
    @php
        $authUser = Auth::user();
        $unreadCount = $authUser ? $authUser->unreadNotifications()->count() : 0;
        $recentNotifications = $authUser ? $authUser->notifications()->latest()->take(5)->get() : collect();
    @endphp

    <!-- TOP FLOATING NOTIFICATION POP-UP -->
    <div id="top-notif-banner"
         style="display: none; z-index: 99999;"
         class="fixed top-5 left-1/2 -translate-x-1/2 w-[92%] max-w-md transition-all duration-300 opacity-0 -translate-y-3">
        <a id="top-notif-link" href="{{ route('notifications.index') }}"
           class="flex items-center gap-4 bg-white text-gray-900 px-5 py-3.5 rounded-2xl shadow-2xl border border-gray-200 hover:bg-gray-50 transition">
            <div class="w-11 h-11 rounded-full bg-gray-200 flex-shrink-0 flex items-center justify-center text-gray-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p id="top-notif-title" class="text-sm font-bold text-gray-900 truncate">Notification</p>
                <p id="top-notif-message" class="text-xs text-gray-600 truncate mt-0.5">Here's notification text!</p>
            </div>
            <span class="text-xs font-medium text-gray-400 flex-shrink-0">now</span>
        </a>
    </div>

    <div class="min-h-screen">
        <header class="bg-white pt-10 pb-6 px-10 border-b border-gray-100">
            <div class="max-w-7xl mx-auto flex justify-between items-start">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center border-4 border-[#4d290a] shadow-sm overflow-hidden">
                        <img src="{{ asset('images/parishlogo.png') }}" class="w-full h-full object-cover" alt="Parish Logo">
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Holy Cross Parish Portal</h1>
                        <p class="text-gray-500 text-lg mt-2 font-medium">Welcome back, {{ $authUser->name ?? 'User' }}</p>
                    </div>
                </div>
                
                <!-- ✅ NOTIFICATION BELL + DROPDOWN + LOGOUT -->
                <div class="flex items-center gap-4">
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" class="relative p-2 text-gray-600 hover:text-gray-900 transition focus:outline-none" aria-label="Notifications">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>

                            <!-- Badge / Red Dot Indicator -->
                            <span id="notif-dot" class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold leading-none text-white bg-red-600 rounded-full ring-2 ring-white">
                                {{ $unreadCount > 99 ? '99+' : ($unreadCount > 0 ? $unreadCount : '') }}
                            </span>
                        </button>

                        <!-- Dropdown Listahan -->
                        <div x-show="open"
                             @click.away="open = false"
                             x-transition
                             style="display: none;"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl overflow-hidden z-50 border border-gray-100">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                                <h3 class="text-sm font-bold text-gray-700">Notifications</h3>

                                <form id="mark-all-read-form" method="POST" action="{{ route('notifications.markAllRead') }}" class="{{ $unreadCount > 0 ? '' : 'hidden' }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-blue-600 hover:underline font-medium">
                                        Mark all as read
                                    </button>
                                </form>
                            </div>

                            <div id="notif-dropdown-list" class="max-h-72 overflow-y-auto divide-y divide-gray-100">
                                @forelse($recentNotifications as $notification)
                                    @php
                                        $data = is_array($notification->data) ? $notification->data : [];
                                    @endphp
                                    <a href="{{ route('notifications.readAndGo', $notification->id) }}"
                                       data-notif-id="{{ $notification->id }}"
                                       class="block px-4 py-3 hover:bg-gray-50 transition {{ $notification->read_at ? 'opacity-70 bg-white' : 'bg-blue-50/70' }}">
                                        <p class="text-sm font-semibold text-gray-800">{{ $data['title'] ?? 'New Notification' }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ $data['message'] ?? '' }}</p>
                                        <p class="text-[10px] text-gray-400 mt-1.5">{{ $notification->created_at->diffForHumans() }}</p>
                                    </a>
                                @empty
                                    <p id="notif-empty-msg" class="px-4 py-6 text-center text-sm text-gray-500">No notifications yet.</p>
                                @endforelse
                            </div>

                            <a href="{{ route('notifications.index') }}" class="block px-4 py-3 text-center text-sm text-[#4d290a] font-bold bg-gray-50 hover:bg-gray-100 border-t border-gray-100">
                                View All Notifications
                            </a>
                        </div>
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

    <!-- FLATPICKR JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- SweetAlert2 at Vite -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/js/app.js'])

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".flatpickr-date", {
                dateFormat: "Y-m-d",
                defaultDate: "today",
                theme: "dark",
                allowInput: false,
            });

            flatpickr(".flatpickr-time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K",
                time_24hr: false,
                theme: "dark",
                allowInput: false,
            });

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

            const Toast = typeof Swal !== 'undefined' ? Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
            }) : null;

            @if(session('new_notification'))
                if (Toast) {
                    Toast.fire({
                        icon: 'info',
                        title: @json(session('new_notification.title')),
                        text: @json(session('new_notification.message')),
                    });
                }
            @endif

            if (window.Echo) {
                window.Echo.channel('admin-notifications')
                    .listen('.NewAdminNotification', (e) => {
                        const notifDot = document.getElementById('notif-dot');
                        if (notifDot) notifDot.classList.remove('hidden');

                        if (Toast) {
                            Toast.fire({
                                icon: 'info',
                                title: e.title,
                                text: e.message,
                            });
                        }
                    });
            }

            // AUTO-CHECK EVERY 5 SECONDS (NO REFRESH NEEDED)
            let lastSeenNotifId = null;
            let hideBannerTimeout = null;

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str || '';
                return div.innerHTML;
            }

            function buildReadUrl(notif) {
                if (notif && notif.id) {
                    return "{{ url('/notifications') }}/" + encodeURIComponent(notif.id) + "/read";
                }
                return (notif && notif.url) ? notif.url : "{{ route('notifications.index') }}";
            }

            function prependToDropdown(notif) {
                const list = document.getElementById('notif-dropdown-list');
                if (!list || !notif.id) return;

                if (list.querySelector(`[data-notif-id="${CSS.escape(String(notif.id))}"]`)) {
                    return;
                }

                const emptyMsg = document.getElementById('notif-empty-msg');
                if (emptyMsg) emptyMsg.remove();

                const item = document.createElement('a');
                item.href = buildReadUrl(notif);
                item.setAttribute('data-notif-id', notif.id);
                item.className = 'block px-4 py-3 hover:bg-gray-50 transition bg-blue-50/70';
                item.innerHTML = `
                    <p class="text-sm font-semibold text-gray-800">${escapeHtml(notif.title || 'New Notification')}</p>
                    <p class="text-xs text-gray-600 mt-1">${escapeHtml(notif.message || '')}</p>
                    <p class="text-[10px] text-blue-600 font-medium mt-1.5">Just now</p>
                `;

                list.prepend(item);

                const children = list.querySelectorAll('a[data-notif-id]');
                if (children.length > 5) {
                    children[children.length - 1].remove();
                }
            }

            function showTopPopUp(notif) {
                const banner = document.getElementById('top-notif-banner');
                const link = document.getElementById('top-notif-link');
                const titleEl = document.getElementById('top-notif-title');
                const msgEl = document.getElementById('top-notif-message');

                if (!banner || !titleEl || !msgEl) return;

                titleEl.textContent = notif.title || 'Notification';
                msgEl.textContent = notif.message || '';
                if (link) {
                    link.href = buildReadUrl(notif);
                }

                banner.style.display = 'block';
                banner.classList.remove('hidden');
                requestAnimationFrame(() => {
                    banner.classList.remove('opacity-0', '-translate-y-3');
                    banner.classList.add('opacity-100', 'translate-y-0');
                });

                if (hideBannerTimeout) clearTimeout(hideBannerTimeout);
                hideBannerTimeout = setTimeout(() => {
                    banner.classList.remove('opacity-100', 'translate-y-0');
                    banner.classList.add('opacity-0', '-translate-y-3');
                    setTimeout(() => {
                        banner.style.display = 'none';
                        banner.classList.add('hidden');
                    }, 300);
                }, 6000);
            }

            function updateBellBadge(count) {
                const dot = document.getElementById('notif-dot');
                const markAllForm = document.getElementById('mark-all-read-form');

                if (markAllForm) {
                    if (count > 0) {
                        markAllForm.classList.remove('hidden');
                    } else {
                        markAllForm.classList.add('hidden');
                    }
                }

                if (!dot) return;

                if (count > 0) {
                    dot.classList.remove('hidden');
                    dot.textContent = count > 99 ? '99+' : count;
                } else {
                    dot.classList.add('hidden');
                    dot.textContent = '';
                }
            }

            async function pollNotifications() {
                try {
                    const res = await fetch("{{ route('notifications.latestUnread') }}", {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        cache: 'no-store'
                    });
                    if (!res.ok) return;

                    const data = await res.json();
                    updateBellBadge(data.unread_count ?? 0);

                    if (data.notification && data.notification.id) {
                        if (lastSeenNotifId === null) {
                            lastSeenNotifId = data.notification.id;
                            prependToDropdown(data.notification);
                        } else if (data.notification.id !== lastSeenNotifId) {
                            lastSeenNotifId = data.notification.id;
                            prependToDropdown(data.notification);
                            showTopPopUp(data.notification);
                        }
                    }
                } catch (err) {
                    // Tahimik lang kung may pansamantalang network drop
                }
            }

            pollNotifications();
            setInterval(pollNotifications, 5000);
        });
    </script>
</body>
</html>