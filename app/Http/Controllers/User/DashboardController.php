<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bookings;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBookings = Bookings::where('user_id', $user->id)->count();
        $unpaidBookings = Bookings::where('user_id', $user->id)
            ->whereDoesntHave('payment')
            ->count();

        $bookings = Bookings::with('car.type', 'payment')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalBookings',
            'unpaidBookings',
            'bookings'
        ));
    }

}
