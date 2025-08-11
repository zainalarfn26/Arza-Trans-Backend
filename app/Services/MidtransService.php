<?php

namespace App\Services;

use Midtrans\Snap;
use Midtrans\Config;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken($booking)
    {
        $params = [
            'transaction_details' => [
                'order_id' => 'BOOK-' . $booking->id . '-' . time(),
                'gross_amount' => $booking->car->price * $booking->duration_days,
            ],
            'customer_details' => [
                'first_name' => $booking->nama,
                'phone' => $booking->no_telpon,
            ],
            'item_details' => [
                [
                    'id' => $booking->car->id,
                    'price' => $booking->car->price,
                    'quantity' => $booking->duration_days,
                    'name' => $booking->car->brand . ' - ' . $booking->car->name,
                ]
            ]
        ];

        return Snap::getSnapToken($params);
    }
}
