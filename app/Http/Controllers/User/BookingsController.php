<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Bookings;
use App\Models\Cars;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MidtransService;
use App\Models\Payments;
use Midtrans\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookingsController extends Controller
{
public function index()
{
    $bookings = Bookings::with('car', 'car.type', 'payment')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    // Cek dan update status pembayaran untuk setiap booking
    foreach ($bookings as $booking) {
        $this->checkAndUpdatePaymentStatus($booking);
    }

    return view('user.bookings.index', compact('bookings'));
}

public function create($car_id = null)
    {
        $car = null;
        if ($car_id) {
            $car = Cars::with('type')->findOrFail($car_id); // Ambil data mobil
        }
        return view('user.bookings.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_telpon' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'car_id' => 'required|exists:cars,id',
        ]);

        // Cek apakah mobil sudah dibooking pada tanggal yang diminta
        $hasConflict = Bookings::where('car_id', $request->car_id)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($hasConflict) {
            return redirect()->back()->with('error', 'Maaf, mobil ini sudah dibooking pada tanggal yang Anda pilih. Silakan pilih tanggal lain.');
        }

        Bookings::create([
            'nama' => $request->nama,
            'no_telpon' => $request->no_telpon,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'car_id' => $request->car_id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('user.bookings.index')->with('success', 'Booking berhasil!');
    }

    public function pay($id, MidtransService $midtrans)
    {
        $booking = Bookings::with('car')->findOrFail($id);

        // Hitung durasi sewa
        $start = Carbon::parse($booking->start_date);
        $end = Carbon::parse($booking->end_date);
        $booking->duration_days = $start->diffInDays($end) + 1;

        $snapToken = $midtrans->createSnapToken($booking);

        return view('user.bookings.payment', compact('booking', 'snapToken'));
    }


private function checkAndUpdatePaymentStatus($booking)
{
    if (!$booking->payment) {
        try {
            $status = Transaction::status('ORDER-' . $booking->id);

            if ($status->transaction_status === 'settlement') {
                Payments::updateOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'order_id' => $status->order_id,
                        'payment_method' => $status->payment_type,
                        'payment_type' => $status->payment_type,
                        'transaction_status' => $status->transaction_status,
                        'amount' => $status->gross_amount,
                        'paid_at' => now()
                    ]
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch status from Midtrans: ' . $e->getMessage());
        }
    }
}
}
