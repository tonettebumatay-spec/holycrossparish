<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto px-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">All Notifications</h1>

            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-blue-600 hover:underline font-semibold">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @forelse($notifications as $notification)
                <a href="{{ $notification->data['url'] ?? '#' }}" 
                   class="block p-4 border-b border-gray-50 hover:bg-gray-50 {{ $notification->read_at ? 'opacity-60' : 'bg-blue-50' }}">
                    <p class="font-bold text-gray-800">{{ $notification->data['title'] ?? 'Notification' }}</p>
                    <p class="text-sm text-gray-600">{{ $notification->data['message'] ?? '' }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <p class="p-8 text-center text-gray-500">No notifications yet.</p>
            @endforelse
        </div>
        
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>