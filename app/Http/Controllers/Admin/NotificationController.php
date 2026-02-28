<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Get all notifications with pagination
    public function index()
    {
        $notifications = Notification::with(['booking.car', 'user'])
            ->latest()
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    // Get unread notifications count (for badge)
    public function unreadCount()
    {
        $count = Notification::unread()->count();
        return response()->json(['count' => $count]);
    }

    // Get recent unread notifications (for dropdown)
    public function recent()
    {
        $notifications = Notification::unread()
            ->latest()
            ->take(5)
            ->get();

        return response()->json($notifications);
    }

    // Mark single notification as read
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification marked as read');
    }

    // Mark all notifications as read
    public function markAllAsRead()
    {
        Notification::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    // Delete a notification
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Notification deleted successfully');
    }
}
