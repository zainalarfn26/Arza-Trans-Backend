<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookings extends Model
{
     use HasFactory;

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'no_telpon',
        'start_date',
        'end_date',
        'car_id',
        'user_id',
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
}
