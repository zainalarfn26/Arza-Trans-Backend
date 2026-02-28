<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'car_id',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'rating' => 'integer',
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

    public function car()
    {
        return $this->belongsTo(Cars::class);
    }

    // Helper method to get star display
    public function getStarsDisplay()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= '<span class="material-symbols-rounded" style="color: ' . ($i <= $this->rating ? '#fbbf24' : '#e5e7eb') . '; font-size: 1.2rem;">' . ($i <= $this->rating ? 'star' : 'star_outline') . '</span>';
        }
        return $stars;
    }
}
