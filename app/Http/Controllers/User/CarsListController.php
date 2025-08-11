<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cars;
use Illuminate\Http\Request;

class CarsListController extends Controller
{
    // Menampilkan daftar mobil yang tersedia
    public function index()
    {
        $cars = Cars::with('type')
            ->where('status', 'available')
            ->get();

        return view('user.cars.index', compact('cars'));
    }

    // Menampilkan detail mobil
   public function show($id)
{
    $car = Cars::with('type')->findOrFail($id);

    // Cek apakah user sudah pernah booking mobil ini
    $alreadyBooked = $car->bookings()
        ->where('user_id', auth()->id())
        ->exists();

    return view('user.cars.show', compact('car', 'alreadyBooked'));
}
}
