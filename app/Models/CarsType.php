<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarsType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
    ];

    /**
     * Relasi: satu jenis mobil bisa punya banyak mobil
     */
    public function cars()
    {
        return $this->hasMany(Cars::class);
    }
}
