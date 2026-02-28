<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cars;
use App\Models\CarsType;
use App\Models\Bookings;
use App\Models\Payments;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Basic Stats
        $totalTypes = CarsType::count();
        $totalCars = Cars::count();
        $totalBookings = Bookings::count();
        $paidBookings = Payments::where('transaction_status', 'settlement')->count();
        $unpaidBookings = Bookings::whereDoesntHave('payment')->where('status', '!=', 'cancelled')->count();

        // Revenue Statistics
        $totalRevenue = Payments::where('transaction_status', 'settlement')->sum('amount');
        $monthlyRevenue = Payments::where('transaction_status', 'settlement')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');
        
        // Monthly revenue for chart (last 6 months)
        $monthlyRevenueData = [];
        $monthlyBookingsData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyRevenueData[] = Payments::where('transaction_status', 'settlement')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('amount');
            $monthlyBookingsData[] = Bookings::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        // Most Popular Cars (by booking count)
        $popularCars = Cars::withCount('bookings')
            ->with('type')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Recent data
        $types = CarsType::withCount('cars')->latest()->take(5)->get();
        $cars = Cars::with('type')->latest()->take(5)->get();
        $recentBookings = Bookings::with(['car', 'user'])
            ->latest()
            ->take(10)
            ->get();
        
        // Currently booked cars (active bookings)
        $bookedCars = Cars::with(['type', 'bookings' => function ($q) {
            $q->whereIn('status', ['pending', 'confirmed'])
              ->orderBy('start_date', 'desc');
        }])
        ->whereHas('bookings', function($q) {
            $q->whereIn('status', ['pending', 'confirmed']);
        })
        ->latest()
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'user',
            'totalTypes',
            'totalCars',
            'totalBookings',
            'paidBookings',
            'unpaidBookings',
            'totalRevenue',
            'monthlyRevenue',
            'monthlyRevenueData',
            'monthlyBookingsData',
            'popularCars',
            'types',
            'cars',
            'recentBookings',
            'bookedCars'
        ));
    }
}
