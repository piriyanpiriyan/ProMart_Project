@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-bell me-2"></i>Notifications</h4>
            <div class="text-muted small">{{ $unreadCount }} unread of {{ $notifications->total() }} total</div>
        </div>
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-check2-all me-1"></i>Mark all as read
                </button>
            </form>
        @endif
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = $notification->read_at === null;
                    $icon = match ($data['category'] ?? '') {
                        'inquiry' => 'envelope',
                        'company' => 'patch-check',
                        'listing' => 'wrench-adjustable',
                        default => 'bell',
                    };
                @endphp
                <div class="list-group-item py-3 {{ $isUnread ? 'bg-light' : '' }}">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="fs-5 text-primary"><i class="bi bi-{{ $icon }}"></i></div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="fw-semibold">
                                    @if ($isUnread)
                                        <span class="badge rounded-pill bg-primary me-1">New</span>
                                    @endif
                                    {{ $data['title'] ?? 'Notification' }}
                                </div>
                                <div class="small text-muted text-nowrap">{{ $notification->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="small text-muted">{{ $data['message'] ?? '' }}</div>
                            @if (!empty($data['reply']))
                                <div class="small fst-italic mt-1">&ldquo;{{ $data['reply'] }}&rdquo;</div>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Open</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center text-muted py-5">
                    <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
                    No notifications yet.
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection
