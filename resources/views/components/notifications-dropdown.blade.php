@php
    $notifications = auth()->user()->notifications()->latest()->limit(10)->get();
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

<div class="relative" data-dropdown>
    <button type="button" data-dropdown-toggle class="relative rounded-md p-2 text-gray-500 hover:bg-gray-100">
        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a6 6 0 00-6 6c0 3.386-1.03 5.62-1.943 6.856A1 1 0 003 16.5h14a1 1 0 00.943-1.644C16.03 13.62 15 11.386 15 8a6 6 0 00-6-6zM8.5 17a1.5 1.5 0 003 0h-3z" /></svg>
        @if ($unreadCount > 0)
            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div data-dropdown-panel class="absolute right-0 z-20 mt-2 hidden w-80 rounded-md border border-gray-200 bg-white py-1 shadow-lg">
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-2">
            <p class="text-sm font-semibold text-gray-700">Notifications</p>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-brand-600 hover:text-brand-700">Mark all read</button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto">
            @forelse ($notifications as $notification)
                @php $data = $notification->data; @endphp
                <div class="flex items-start gap-2 px-4 py-3 text-sm {{ $notification->read_at ? '' : 'bg-brand-50/60' }}">
                    <div class="flex-1">
                        @if (! empty($data['url']))
                            <a href="{{ $data['url'] }}" class="font-medium text-gray-800 hover:text-brand-700">{{ $data['title'] ?? 'Notification' }}</a>
                        @else
                            <p class="font-medium text-gray-800">{{ $data['title'] ?? 'Notification' }}</p>
                        @endif
                        @if (! empty($data['body']))
                            <p class="mt-0.5 text-gray-500">{{ $data['body'] }}</p>
                        @endif
                        <p class="mt-1 text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if (! $notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-xs text-gray-400 hover:text-brand-600" title="Mark as read">&#10003;</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="px-4 py-6 text-center text-sm text-gray-400">No notifications yet.</p>
            @endforelse
        </div>
    </div>
</div>
