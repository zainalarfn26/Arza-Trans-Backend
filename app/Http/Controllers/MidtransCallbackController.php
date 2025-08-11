<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookings;
use App\Models\Payments;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    public function receive(Request $request)
    {
        $payload = $request->all();

        $orderId = $payload['order_id'];
        $statusCode = $payload['status_code'];
        $transactionStatus = $payload['transaction_status'];

        [$prefix, $bookingId] = explode('-', $orderId);

        if ($transactionStatus === 'settlement') {
            Payments::updateOrCreate(
                ['booking_id' => $bookingId],
                [
                    'order_id' => $orderId,
                    'payment_method' => $payload['payment_type'],
                    'payment_type' => $payload['payment_type'],
                    'transaction_status' => $transactionStatus,
                    'amount' => $payload['gross_amount'],
                    'paid_at' => now()
                ]
            );
        }

        return response()->json(['message' => 'OK']);
    }
}
