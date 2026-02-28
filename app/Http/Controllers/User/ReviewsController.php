<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Bookings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class ReviewsController extends Controller
{
    public function store(Request $request, $bookingId)
    {
        $booking = Bookings::where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->with('car')
            ->firstOrFail();

        // Validate booking can be reviewed
        if (!$booking->canBeReviewed()) {
            return redirect()->back()->with('error', 'Booking ini tidak dapat direview. Pastikan booking sudah selesai dan belum pernah direview.');
        }

        // Validate input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Rating wajib diisi',
            'rating.min' => 'Rating minimal 1 bintang',
            'rating.max' => 'Rating maksimal 5 bintang',
            'comment.max' => 'Komentar maksimal 1000 karakter',
        ]);

        // Create review
        $review = Review::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'car_id' => $booking->car_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true, // Auto approved, can change later for moderation
        ]);

        // Create notification for admin
        Notification::createNotification(
            'new_review',
            'Review Baru',
            'Review baru ' . $request->rating . ' bintang untuk mobil ' . $booking->car->name,
            [
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'url' => route('admin.bookings.show', $booking->id),
            ]
        );

        return redirect()->back()->with('success', 'Terima kasih! Review Anda telah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $review->delete();

        return redirect()->back()->with('success', 'Review berhasil dihapus.');
    }
}
