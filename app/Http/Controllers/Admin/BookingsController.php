<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bookings;
use App\Models\Cars;
use Illuminate\Http\Request;

class BookingsController extends Controller
{
    public function index()
    {
        $bookings = Bookings::with(['car', 'car.type', 'payment'])
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Bookings::with(['car', 'car.type', 'payment'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }
}
