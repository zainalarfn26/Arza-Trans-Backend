<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'icon',
        'color',
        'url',
        'booking_id',
        'user_id',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Bookings::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->latest()->take($limit);
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getTimeAgo()
    {
        return $this->created_at->diffForHumans();
    }

    // Static method to create notification
    public static function createNotification($type, $title, $message, $data = [])
    {
        return self::create(array_merge([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => self::getIconForType($type),
            'color' => self::getColorForType($type),
        ], $data));
    }

    // Get icon based on notification type
    private static function getIconForType($type)
    {
        return match($type) {
            'new_booking' => 'event_available',
            'payment_received' => 'payments',
            'booking_cancelled' => 'event_busy',
            'booking_completed' => 'check_circle',
            'new_review' => 'star',
            default => 'notifications',
        };
    }

    // Get color based on notification type
    private static function getColorForType($type)
    {
        return match($type) {
            'new_booking' => 'blue',
            'payment_received' => 'green',
            'booking_cancelled' => 'red',
            'booking_completed' => 'purple',
            'new_review' => 'yellow',
            default => 'gray',
        };
    }
}
