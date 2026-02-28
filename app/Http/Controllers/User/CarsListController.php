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

    // API untuk check ketersediaan mobil
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $hasConflict = \App\Models\Bookings::where('car_id', $request->car_id)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        return response()->json([
            'available' => !$hasConflict,
            'message' => $hasConflict 
                ? 'Maaf, mobil ini sudah dibooking pada tanggal tersebut.' 
                : 'Mobil tersedia untuk tanggal yang dipilih.'
        ]);
    }

    // API untuk mendapatkan tanggal-tanggal yang sudah di-booking
    public function getBookedDates($carId)
    {
        $bookings = \App\Models\Bookings::where('car_id', $carId)
            ->select('start_date', 'end_date')
            ->get();

        $bookedDates = [];
        foreach ($bookings as $booking) {
            $start = new \DateTime($booking->start_date);
            $end = new \DateTime($booking->end_date);
            
            // Generate semua tanggal dari start sampai end
            while ($start <= $end) {
                $bookedDates[] = $start->format('Y-m-d');
                $start->modify('+1 day');
            }
        }

        return response()->json([
            'booked_dates' => array_unique($bookedDates)
        ]);
    }
}
