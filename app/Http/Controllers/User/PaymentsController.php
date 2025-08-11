<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payments;
use Illuminate\Http\Request;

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

            return response()->json(['message' => 'Payment saved']);
        } catch (\Throwable $e) {
            \Log::error('PAYMENT SAVE ERROR: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return response()->json(['message' => 'Failed to save payment'], 500);
        }
    }
}
