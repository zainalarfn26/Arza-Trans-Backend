@extends('layouts.dashboard')

@section('title', 'Notifications')

@section('content')
<style>
.notification-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.notification-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
}

.notification-card.unread {
    background: linear-gradient(to right, rgba(102, 126, 234, 0.05), white);
    border-left-color: #667eea;
}

.notification-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.notification-icon.blue { background: rgba(102, 126, 234, 0.1); color: #667eea; }
.notification-icon.green { background: rgba(72, 187, 120, 0.1); color: #48bb78; }
.notification-icon.red { background: rgba(245, 101, 101, 0.1); color: #f56565; }
.notification-icon.yellow { background: rgba(236, 201, 75, 0.1); color: #ecc94b; }
.notification-icon.purple { background: rgba(159, 122, 234, 0.1); color: #9f7aea; }
.notification-icon.gray { background: rgba(113, 128, 150, 0.1); color: #718096; }

.notification-title {
    font-weight: 600;
    font-size: 1rem;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.notification-message {
    color: #718096;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.notification-time {
    color: #a0aec0;
    font-size: 0.8rem;
}

.filter-tabs {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.filter-tab {
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    background: white;
    border: 2px solid #e2e8f0;
    color: #718096;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 600;
}

.filter-tab:hover {
    border-color: #667eea;
    color: #667eea;
}

.filter-tab.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-mark-read {
    padding: 0.25rem 0.75rem;
    border-radius: 8px;
    background: #667eea;
    color: white;
    border: none;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-mark-read:hover {
    background: #5568d3;
}

.btn-delete {
    padding: 0.25rem 0.75rem;
    border-radius: 8px;
    background: #f56565;
    color: white;
    border: none;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-delete:hover {
    background: #e53e3e;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
}

.empty-state-icon {
    font-size: 64px;
    color: #cbd5e0;
    margin-bottom: 1rem;
}

.empty-state-text {
    color: #718096;
    font-size: 1.1rem;
}
</style>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 style="color: #2d3748; font-weight: 700;">All Notifications</h4>
                <form action="{{ route('admin.notifications.markAllAsRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="border-radius: 10px;">
                        <span class="material-symbols-outlined" style="font-size: 18px; vertical-align: middle;">done_all</span>
                        Mark All as Read
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="row">
        <div class="col-12">
            @if($notifications->isEmpty())
                <div class="empty-state">
                    <span class="material-symbols-outlined empty-state-icon">
                        notifications_off
                    </span>
                    <p class="empty-state-text">No notifications yet</p>
                </div>
            @else
                @foreach($notifications as $notification)
                    <div class="notification-card {{ !$notification->is_read ? 'unread' : '' }}">
                        <div class="d-flex align-items-start">
                            <div class="notification-icon {{ $notification->color }} me-3">
                                <span class="material-symbols-outlined">
                                    {{ $notification->icon ?? 'notifications' }}
                                </span>
                            </div>
                            
                            <div style="flex: 1;">
                                <div class="notification-title">
                                    {{ $notification->title }}
                                    @if(!$notification->is_read)
                                        <span class="badge bg-primary ms-2" style="font-size: 0.7rem;">NEW</span>
                                    @endif
                                </div>
                                <div class="notification-message">{{ $notification->message }}</div>
                                <div class="notification-time">
                                    <span class="material-symbols-outlined" style="font-size: 14px; vertical-align: middle;">schedule</span>
                                    {{ $notification->getTimeAgo() }}
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                @if(!$notification->is_read)
                                    <form action="{{ route('admin.notifications.markAsRead', $notification->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-mark-read">
                                            <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">done</span>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($notification->url)
                                    <a href="{{ $notification->url }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                        <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">open_in_new</span>
                                    </a>
                                @endif
                                
                                <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this notification?')">
                                        <span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
