<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto px-6">
        <!-- Back to Dashboard Button -->
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-800 font-bold px-5 py-2.5 rounded-xl border border-gray-200 shadow-sm transition text-xs uppercase tracking-widest">
                <span>&larr;</span>
                <span>Back to Dashboard</span>
            </a>

            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-[#4A3728] hover:underline font-bold uppercase tracking-widest">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tighter mb-6">All Notifications</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-xl bg-green-100 border-l-4 border-green-500 text-green-800 text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @forelse($notifications as $notification)
                @php 
                    $data = is_array($notification->data) ? $notification->data : []; 
                    $isUnread = is_null($notification->read_at);
                @endphp
                
                <a href="{{ $data['url'] ?? '#' }}"
                   class="block p-5 border-b border-gray-50 hover:bg-gray-50 transition group {{ $isUnread ? 'bg-blue-50/40' : 'opacity-70' }}">
                    <div class="flex items-start gap-4">
                        <!-- Notification Icon -->
                        <div class="w-10 h-10 rounded-full flex-shrink-0 flex items-center justify-center {{ $isUnread ? 'bg-[#4A3728] text-white' : 'bg-gray-100 text-gray-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start gap-2 mb-1">
                                <h3 class="text-sm font-bold {{ $isUnread ? 'text-gray-900' : 'text-gray-600' }} truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </h3>
                                <span class="text-[10px] text-gray-400 whitespace-nowrap font-medium">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">
                                {{ $data['message'] ?? '' }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="py-16 flex flex-col items-center justify-center">
                    <div class="p-4 bg-gray-50 rounded-full mb-4">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700">No Notifications Yet</h3>
                    <p class="text-sm text-gray-500 mt-1">We'll let you know when something new comes in.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>