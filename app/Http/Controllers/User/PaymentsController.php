<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payments;
use App\Models\Bookings;
use Illuminate\Http\Request;
use App\Models\Notification;

class PaymentsController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('PAYMENT RECEIVED', $request->all());

        try {
            $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'order_id' => 'required',
                'payment_type' => 'required',
                'transaction_status' => 'required',
                'gross_amount' => 'required|numeric',
            ]);

            Payments::updateOrCreate(
                ['booking_id' => $request->booking_id],
                [
                    'order_id' => $request->order_id,
                    'payment_method' => 'midtrans',
                    'payment_type' => $request->payment_type,
                    'transaction_status' => $request->transaction_status,
                    'amount' => $request->gross_amount,
                    'paid_at' => now()
                ]
            );

            // Update booking status to confirmed if payment is settlement
            if ($request->transaction_status === 'settlement') {
                $booking = Bookings::find($request->booking_id);
                if ($booking) {
                    $booking->update(['status' => Bookings::STATUS_CONFIRMED]);
                    
                    // Create notification for admin
                    $booking->load('car', 'user');
                    Notification::createNotification(
                        'payment_received',
                        'Pembayaran Diterima',
                        'Pembayaran untuk booking #' . $booking->id . ' sebesar Rp ' . number_format($request->gross_amount, 0, ',', '.') . ' telah diterima',
                        [
                            'booking_id' => $booking->id,
                            'user_id' => $booking->user_id,
                            'url' => route('admin.bookings.show', $booking->id),
                        ]
                    );
                }
            }

            return response()->json(['message' => 'Payment saved']);
        } catch (\Throwable $e) {
            \Log::error('PAYMENT SAVE ERROR: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return response()->json(['message' => 'Failed to save payment'], 500);
        }
    }
}
