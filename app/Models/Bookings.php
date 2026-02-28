<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Bookings extends Model
{
     use HasFactory;

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'no_telpon',
        'start_date',
        'end_date',
        'car_id',
        'user_id',
        'status',
        'admin_notes',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'cancelled_at' => 'datetime',
    ];

    // Relasi ke model Car
    public function car()
    {
        return $this->belongsTo(Cars::class);
    }
    
    public function payment()
    {
        return $this->hasOne(Payments::class, 'booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isConfirmed()
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]) 
               && Carbon::parse($this->start_date)->isFuture();
    }

    public function canBeReviewed()
    {
        // Can be reviewed if: completed, no existing review, and end date has passed
        return $this->status === self::STATUS_COMPLETED 
               && !$this->review 
               && Carbon::parse($this->end_date)->isPast();
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_CONFIRMED => 'bg-info text-white',
            self::STATUS_COMPLETED => 'bg-success text-white',
            self::STATUS_CANCELLED => 'bg-danger text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function getStatusIcon()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'schedule',
            self::STATUS_CONFIRMED => 'check_circle',
            self::STATUS_COMPLETED => 'verified',
            self::STATUS_CANCELLED => 'cancel',
            default => 'help',
        };
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_CONFIRMED => 'Dikonfirmasi',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => 'Unknown',
        };
    }
}
