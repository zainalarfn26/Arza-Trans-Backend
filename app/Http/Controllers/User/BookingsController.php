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
use App\Models\Notification;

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
            'nama' => 'required|string|max:255',
            'no_telpon' => 'required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'car_id' => 'required|exists:cars,id',
        ], [
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh di masa lalu.',
            'no_telpon.regex' => 'Format nomor telepon tidak valid.',
            'no_telpon.min' => 'Nomor telepon minimal 10 digit.',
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

        $booking = Bookings::create([
            'nama' => $request->nama,
            'no_telpon' => $request->no_telpon,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'car_id' => $request->car_id,
            'user_id' => auth()->id(),
        ]);

        // Create notification for admin
        $car = Cars::find($request->car_id);
        Notification::createNotification(
            'new_booking',
            'Booking Baru',
            'Booking baru dari ' . $request->nama . ' untuk mobil ' . $car->name,
            [
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'url' => route('admin.bookings.show', $booking->id),
            ]
        );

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

    public function cancel($id)
    {
        $booking = Bookings::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Validasi: cek apakah booking bisa dibatalkan
        if (!$booking->canBeCancelled()) {
            return redirect()->back()->with('error', 'Booking tidak dapat dibatalkan. Booking sudah selesai atau tanggal rental sudah lewat.');
        }

        // Validasi: tidak bisa cancel booking yang sudah completed atau cancelled
        if (in_array($booking->status, [Bookings::STATUS_COMPLETED, Bookings::STATUS_CANCELLED])) {
            return redirect()->back()->with('error', 'Booking dengan status ' . $booking->getStatusLabel() . ' tidak dapat dibatalkan.');
        }

        // Update status ke cancelled
        $booking->update([
            'status' => Bookings::STATUS_CANCELLED,
            'cancelled_by' => 'user',
            'cancelled_at' => now(),
        ]);

        // Create notification for admin
        $booking->load('car');
        Notification::createNotification(
            'booking_cancelled',
            'Booking Dibatalkan',
            'Booking #' . $booking->id . ' untuk mobil ' . $booking->car->name . ' dibatalkan oleh pelanggan',
            [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'url' => route('admin.bookings.show', $booking->id),
            ]
        );

        return redirect()->route('user.bookings.index')->with('success', 'Booking berhasil dibatalkan.');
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
                
                // Update booking status to confirmed when payment is successful
                $booking->update(['status' => Bookings::STATUS_CONFIRMED]);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch status from Midtrans: ' . $e->getMessage());
        }
    }
}
}
