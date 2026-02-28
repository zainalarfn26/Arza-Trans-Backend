<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cars extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'cars_type_id',
        'year',
        'description',
        'price',
        'images',
        'status',
    ];

    protected $casts = [
        'images' => 'array', // Supaya otomatis jadi array saat diakses
        'price' => 'float',
        'year' => 'integer',
    ];

    /**
     * Relasi: satu mobil punya satu tipe
     */
    public function type()
    {
        return $this->belongsTo(CarsType::class, 'cars_type_id');
    }

    public function bookings()
    {
        return $this->hasMany(Bookings::class, 'car_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'car_id')->where('is_approved', true);
    }

    // Get average rating
    public function getAverageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Get total reviews count
    public function getReviewsCount()
    {
        return $this->reviews()->count();
    }

    // Get rating distribution
    public function getRatingDistribution()
    {
        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $distribution[$i] = $this->reviews()->where('rating', $i)->count();
        }
        return $distribution;
    }
}
