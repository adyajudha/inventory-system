@php
    $notifications = auth()->user()->notifications()->latest()->limit(10)->get();
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

<div class="dropdown">
    <button type="button" class="btn btn-light notif-toggle position-relative" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications{{ $unreadCount > 0 ? ', '.$unreadCount.' unread' : '' }}">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2a6 6 0 00-6 6c0 3.386-1.03 5.62-1.943 6.856A1 1 0 003 16.5h14a1 1 0 00.943-1.644C16.03 13.62 15 11.386 15 8a6 6 0 00-6-6zM8.5 17a1.5 1.5 0 003 0h-3z" /></svg>
        @if ($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.625rem;">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end notif-menu p-0" style="width: 20rem;">
        <div class="d-flex align-items-center justify-content-between border-bottom px-3 py-2">
            <p class="small fw-semibold mb-0">Notifications</p>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                </form>
            @endif
        </div>

        <div>
            @forelse ($notifications as $notification)
                @php $data = $notification->data; @endphp
                <div class="d-flex align-items-start gap-2 px-3 py-2 small notif-item {{ $notification->read_at ? '' : 'unread' }}">
                    <div class="flex-grow-1">
                        @if (! empty($data['url']))
                            <a href="{{ $data['url'] }}" class="fw-medium text-body text-decoration-none">{{ $data['title'] ?? 'Notification' }}</a>
                        @else
                            <p class="fw-medium mb-0">{{ $data['title'] ?? 'Notification' }}</p>
                        @endif
                        @if (! empty($data['body']))
                            <p class="mt-1 mb-0 text-secondary">{{ $data['body'] }}</p>
                        @endif
                        <p class="mt-1 mb-0 text-secondary" style="font-size: 0.75rem;">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    @if (! $notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0 text-secondary" title="Mark as read" aria-label="Mark as read">&#10003;</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="px-3 py-4 text-center small text-secondary mb-0">No notifications yet.</p>
            @endforelse
        </div>
    </div>
</div>
