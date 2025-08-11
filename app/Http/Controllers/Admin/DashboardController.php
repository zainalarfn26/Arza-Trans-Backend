<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cars;
use App\Models\CarsType;
use App\Models\Bookings;
use App\Models\Payments;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalTypes = CarsType::count();
        $totalCars = Cars::count();
        $totalBookings = Bookings::count();
        $paidBookings = Payments::where('transaction_status', 'settlement')->count();
        $unpaidBookings = Payments::where('transaction_status', 'pending')->count();

        $types = CarsType::withCount('cars')->latest()->take(5)->get();
        $cars = Cars::with('type')->latest()->take(5)->get();
        $bookedCars = Cars::with(['type', 'bookings' => function ($q) {
        $q->orderBy('start_date', 'desc');
        }])->whereHas('bookings')->latest()->take(5)->get();


        return view('admin.dashboard', compact(
            'user',
            'totalTypes',
            'totalCars',
            'totalBookings',
            'paidBookings',
            'unpaidBookings',
            'types',
            'cars',
            'bookedCars'

        ));
    }
}
