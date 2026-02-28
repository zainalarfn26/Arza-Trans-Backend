<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bookings;
use App\Models\Cars;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Notification;

class BookingsController extends Controller
{
    public function index(Request $request)
    {
        $query = Bookings::with(['car', 'car.type', 'payment', 'user']);

        // Apply filters from request
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('start_date', '<=', $request->end_date);
        }

        if ($request->filled('payment_status')) {
            if ($request->payment_status === 'paid') {
                $query->whereHas('payment');
            } elseif ($request->payment_status === 'unpaid') {
                $query->whereDoesntHave('payment');
            }
        }

        $bookings = $query->latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Bookings::with(['car', 'car.type', 'payment', 'user', 'review'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $booking = Bookings::findOrFail($id);
        
        // Validasi: tidak bisa mengubah status booking yang sudah completed
        if ($booking->status === Bookings::STATUS_COMPLETED) {
            return redirect()->back()->with('error', 'Tidak dapat mengubah status booking yang sudah selesai.');
        }

        // Jika mengkonfirmasi booking, pastikan sudah ada payment
        if ($request->status === Bookings::STATUS_CONFIRMED && !$booking->payment) {
            return redirect()->back()->with('error', 'Tidak dapat mengkonfirmasi booking yang belum dibayar.');
        }

        // Prepare update data
        $updateData = ['status' => $request->status];
        
        // If admin provides notes, add them
        if ($request->filled('admin_notes')) {
            $updateData['admin_notes'] = $request->admin_notes;
        }
        
        // If cancelling, track who cancelled and when
        if ($request->status === Bookings::STATUS_CANCELLED) {
            $updateData['cancelled_by'] = 'admin';
            $updateData['cancelled_at'] = now();
        }

        $booking->update($updateData);

        // Create notification for completed bookings
        if ($request->status === Bookings::STATUS_COMPLETED) {
            $booking->load('car');
            Notification::createNotification(
                'booking_completed',
                'Booking Selesai',
                'Booking #' . $booking->id . ' untuk mobil ' . $booking->car->name . ' telah selesai',
                [
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'url' => route('admin.bookings.show', $booking->id),
                ]
            );
        }

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function autoUpdateStatuses()
    {
        $today = Carbon::today();

        // Auto-complete bookings yang sudah melewati end_date
        Bookings::where('status', Bookings::STATUS_CONFIRMED)
            ->where('end_date', '<', $today)
            ->update(['status' => Bookings::STATUS_COMPLETED]);

        // Auto-cancel unpaid bookings yang sudah lewat 24 jam
        Bookings::where('status', Bookings::STATUS_PENDING)
            ->whereDoesntHave('payment')
            ->where('created_at', '<', Carbon::now()->subHours(24))
            ->update(['status' => Bookings::STATUS_CANCELLED]);

        return response()->json(['message' => 'Statuses updated']);
    }

    public function export(Request $request)
    {
        $query = Bookings::with(['car', 'car.type', 'payment', 'user']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('start_date', '<=', $request->end_date);
        }

        if ($request->filled('payment_status')) {
            if ($request->payment_status === 'paid') {
                $query->whereHas('payment');
            } elseif ($request->payment_status === 'unpaid') {
                $query->whereDoesntHave('payment');
            }
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $filename = 'bookings_export_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, [
                'No',
                'Tanggal Booking',
                'Customer',
                'Email',
                'No. Telepon',
                'Mobil',
                'Tipe',
                'Tanggal Mulai',
                'Tanggal Selesai',
                'Durasi (Hari)',
                'Harga/Hari',
                'Total Pembayaran',
                'Status Booking',
                'Status Pembayaran',
                'Metode Pembayaran',
                'Dibatalkan Oleh',
                'Catatan Admin'
            ]);

            // Data rows
            $no = 1;
            foreach ($bookings as $booking) {
                $start = Carbon::parse($booking->start_date);
                $end = Carbon::parse($booking->end_date);
                $days = $start->diffInDays($end) + 1;
                $total = $booking->car->price * $days;

                fputcsv($file, [
                    $no++,
                    $booking->created_at->format('d/m/Y H:i'),
                    $booking->user->name ?? $booking->nama,
                    $booking->user->email ?? '-',
                    $booking->no_telpon,
                    $booking->car->brand . ' ' . $booking->car->name,
                    $booking->car->type->name ?? '-',
                    $start->format('d/m/Y'),
                    $end->format('d/m/Y'),
                    $days,
                    'Rp ' . number_format($booking->car->price, 0, ',', '.'),
                    'Rp ' . number_format($total, 0, ',', '.'),
                    $booking->getStatusLabel(),
                    $booking->payment ? 'Lunas' : 'Belum Bayar',
                    $booking->payment ? ucfirst($booking->payment->payment_type) : '-',
                    $booking->cancelled_by ? ucfirst($booking->cancelled_by) : '-',
                    $booking->admin_notes ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
