{{-- Notification Dropdown in Header --}}
<details class="relative" id="notificationDropdownWrap">
    <summary class="relative inline-flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700">
        <i class="bi bi-bell text-lg"></i>
        @if($unreadCount > 0)
        <span class="absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            <span class="sr-only">unread notifications</span>
        </span>
        @endif
    </summary>
    <div class="notification-dropdown absolute right-0 z-50 mt-2 w-[350px] max-h-[500px] overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <strong>Notifications</strong>
            @if($unreadCount > 0)
            <button class="text-sm font-medium text-blue-600 hover:text-blue-700" onclick="markAllAsRead()" type="button">
                Mark all as read
            </button>
            @endif
        </div>
        
        @forelse($notifications as $notification)
        <a class="block border-b border-slate-100 px-4 py-3 hover:bg-slate-50 {{ $notification->is_read ? '' : 'bg-blue-50/60' }}" href="{{ $notification->link ?? '#' }}" onclick="markAsRead({{ $notification->id }})">
                <div class="flex">
                    <div class="shrink-0">
                        @php
                            $iconClass = match($notification->type ?? 'info') {
                                'approval'  => 'bi-check-circle text-emerald-600',
                                'success'   => 'bi-check2-all text-emerald-600',
                                'warning'   => 'bi-arrow-clockwise text-amber-500',
                                'danger'    => 'bi-x-circle text-red-600',
                                'reminder'  => 'bi-clock text-cyan-500',
                                default     => 'bi-info-circle text-blue-600'
                            };
                        @endphp
                        <i class="bi {{ $iconClass }} text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="text-sm"><strong>{{ $notification->title ?? 'Notifikasi' }}</strong></div>
                        <div class="text-sm text-slate-500">{{ $notification->message ?? '' }}</div>
                        <div class="text-xs text-slate-400">
                            {{ $notification->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </a>
        @empty
        <div class="py-5 text-center text-slate-500">
            <i class="bi bi-bell-slash"></i><br>
            No notifications
        </div>
        @endforelse
        
        @if($notifications->count() > 0)
        <a class="block px-4 py-3 text-center text-sm font-medium text-blue-600 hover:bg-blue-50" href="{{ route('notifications.index') }}">
                View all notifications
            </a>
        @endif
    </div>
</details>

<style>
.notification-dropdown .dropdown-item {
    white-space: normal;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f0f0f0;
}

.notification-dropdown .dropdown-item:hover {
    background-color: #f8f9fa;
}
</style>

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    });
}

function markAllAsRead() {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    }).then(() => {
        location.reload();
    });
}

// Auto-refresh notifications every 60 seconds
setInterval(() => {
    fetch('/notifications/count')
        .then(response => response.json())
        .then(data => {
            const badge = document.querySelector('#notificationDropdownWrap .rounded-full');
            if (data.count > 0) {
                if (badge) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                } else {
                    // Create badge if it doesn't exist
                    const newBadge = document.createElement('span');
                    newBadge.className = 'absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white';
                    newBadge.textContent = data.count > 99 ? '99+' : data.count;
                    document.querySelector('#notificationDropdownWrap summary').appendChild(newBadge);
                }
            } else if (badge) {
                badge.remove();
            }
        });
}, 60000);
</script>
