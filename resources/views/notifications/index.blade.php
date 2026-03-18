@extends('layouts.app')

@section('title', 'All Notifications')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-bell"></i> All Notifications</h2>
        @if($notifications->where('is_read', false)->count() > 0)
        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-all"></i> Mark All as Read
            </button>
        </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @forelse($notifications as $notification)
            <div class="p-3 border-bottom {{ $notification->is_read ? '' : 'bg-light' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                @php
                                    $iconClass = match($notification->type ?? 'info') {
                                        'approval'  => 'bi-check-circle text-success',
                                        'success'   => 'bi-check2-all text-success',
                                        'warning'   => 'bi-arrow-clockwise text-warning',
                                        'danger'    => 'bi-x-circle text-danger',
                                        'reminder'  => 'bi-clock text-info',
                                        default     => 'bi-info-circle text-primary'
                                    };
                                @endphp
                                <i class="bi {{ $iconClass }} fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $notification->title ?? 'Notifikasi' }}</h6>
                                <p class="mb-2 text-muted">{{ $notification->message ?? '' }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> {{ $notification->created_at->format('d M Y H:i') }}
                                    ({{ $notification->created_at->diffForHumans() }})
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="ms-3">
                        @if($notification->link)
                        <a href="{{ $notification->link }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                        @endif
                        @if(!$notification->is_read)
                        <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success me-1" title="Mark as Read">
                                <i class="bi bi-check"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this notification?')" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bell-slash fs-1"></i>
                <p class="mt-3">No notifications yet</p>
            </div>
            @endforelse
        </div>
    </div>

    @if($notifications->hasPages())
    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
