@extends('layouts.dashboard')

@section('title', 'Booking Saya')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.page-header h4 {
    margin: 0;
    font-weight: 700;
    font-size: 1.4rem;
}
.booking-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    background: white;
    margin-bottom: 1.5rem;
}
.booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}
.booking-card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem;
    border-bottom: 3px solid #667eea;
    position: relative;
}
.booking-card-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}
.car-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.car-title .material-symbols-rounded {
    color: #667eea;
    font-size: 2rem;
}
.booking-card-body {
    padding: 1.75rem;
}
.info-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 0.875rem;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
}
.info-row:hover {
    background: #e9ecef;
    transform: translateX(5px);
}
.info-row .material-symbols-rounded {
    color: #667eea;
    font-size: 1.5rem;
}
.info-label {
    font-weight: 600;
    color: #718096;
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
}
.info-value {
    font-weight: 700;
    color: #2d3748;
    font-size: 1.05rem;
}
.date-timeline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem;
    background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
    border-radius: 12px;
    margin-bottom: 1.25rem;
    position: relative;
}
.date-timeline::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 25%;
    right: 25%;
    height: 2px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    transform: translateY(-50%);
}
.date-box {
    background: white;
    padding: 0.875rem 1.25rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 1;
}
.date-box .label {
    font-size: 0.75rem;
    color: #718096;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 0.25rem;
}
.date-box .value {
    font-size: 1rem;
    font-weight: 700;
    color: #667eea;
}
.duration-badge {
    background: white;
    padding: 0.75rem 1.25rem;
    border-radius: 20px;
    font-weight: 700;
    color: #667eea;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 1;
}
.price-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.25rem;
    border-radius: 12px;
    margin-bottom: 1.25rem;
}
.price-box .label {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 0.5rem;
}
.price-box .amount {
    font-size: 1.5rem;
    font-weight: 700;
}
.status-badge-paid {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 1rem;
}
.status-badge-unpaid {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 1rem;
}
.payment-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 10px;
    border-left: 4px solid #10b981;
}
.payment-info p {
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #4a5568;
}
.btn-pay-now {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 1rem 2.5rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
}
.btn-pay-now:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    color: white;
}
.btn-pay-now .material-symbols-rounded {
    font-size: 1.5rem;
}
.btn-cancel-booking {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    margin-top: 1rem;
    width: 100%;
    justify-content: center;
}
.btn-cancel-booking:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
}
.btn-cancel-booking .material-symbols-rounded {
    font-size: 1.3rem;
}
.btn-review {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    margin-top: 1rem;
    width: 100%;
    justify-content: center;
}
.btn-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
}
.btn-review .material-symbols-rounded {
    font-size: 1.3rem;
}
.rating-stars {
    display: flex;
    gap: 0.25rem;
    font-size: 2rem;
    justify-content: center;
    margin: 1rem 0;
}
.rating-stars .star {
    cursor: pointer;
    color: #e5e7eb;
    transition: all 0.2s ease;
}
.rating-stars .star:hover,
.rating-stars .star.active {
    color: #fbbf24;
    transform: scale(1.1);
}
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}
.empty-state .material-symbols-rounded {
    font-size: 3.5rem;
    color: #cbd5e0;
    margin-bottom: 1rem;
}
.empty-state h5 {
    color: #4a5568;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}
.empty-state p {
    color: #718096;
    margin-bottom: 2rem;
}
.btn-browse-cars {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}
.btn-browse-cars:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    color: white;
}
</style>

<div class="container-fluid py-4">
    <div class="page-header">
        <span class="material-symbols-rounded" style="font-size: 1.75rem;">receipt_long</span>
        <h4>Daftar Booking Saya</h4>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #10b981;">
            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">check_circle</span> Berhasil!</strong> 
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444;">
            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">error</span> Gagal!</strong> 
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse ($bookings as $booking)
            @php
                $start = \Carbon\Carbon::parse($booking->start_date);
                $end = \Carbon\Carbon::parse($booking->end_date);
                $days = $start->diffInDays($end) + 1;
                $total = $booking->car->price * $days;
            @endphp

            <div class="col-md-6">
                <div class="booking-card">
                    <div class="booking-card-header">
                        <h5 class="car-title">
                            <span class="material-symbols-rounded">directions_car</span>
                            {{ $booking->car->brand }} - {{ $booking->car->name }}
                        </h5>
                    </div>
                    <div class="booking-card-body">
                        <!-- Timeline Tanggal -->
                        <div class="date-timeline">
                            <div class="date-box">
                                <div class="label">Mulai</div>
                                <div class="value">{{ $start->format('d M Y') }}</div>
                            </div>
                            <div class="duration-badge">
                                <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">schedule</span>
                                {{ $days }} hari
                            </div>
                            <div class="date-box">
                                <div class="label">Selesai</div>
                                <div class="value">{{ $end->format('d M Y') }}</div>
                            </div>
                        </div>

                        <!-- Booking Status Badge -->
                        <div class="mb-3">
                            <span class="badge {{ $booking->getStatusBadgeClass() }}" style="padding: 0.6rem 1rem; font-size: 0.95rem; border-radius: 10px; display: inline-flex; align-items: center; gap: 0.5rem;">
                                <span class="material-symbols-rounded" style="font-size: 1.1rem;">{{ $booking->getStatusIcon() }}</span>
                                <strong>Status: {{ $booking->getStatusLabel() }}</strong>
                            </span>
                        </div>

                        <!-- Admin Notes / Cancellation Reason -->
                        @if($booking->status === 'cancelled' && $booking->admin_notes)
                            <div class="alert" style="background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                                <div style="display: flex; align-items: start; gap: 0.5rem;">
                                    <span class="material-symbols-rounded" style="font-size: 1.3rem; color: #f59e0b;">info</span>
                                    <div>
                                        <strong style="color: #92400e; display: block; margin-bottom: 0.25rem;">Alasan Pembatalan:</strong>
                                        <p style="margin: 0; color: #92400e;">{{ $booking->admin_notes }}</p>
                                        @if($booking->cancelled_by === 'admin')
                                            <small style="color: #b45309; margin-top: 0.25rem; display: block;">Dibatalkan oleh admin pada {{ $booking->cancelled_at?->format('d M Y H:i') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Price Box -->
                        <div class="price-box">
                            <div class="label">
                                <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">payments</span>
                                Total Pembayaran
                            </div>
                            <div class="amount">Rp{{ number_format($total, 0, ',', '.') }}</div>
                        </div>

                        @if ($booking->payment)
                            <!-- Status Paid -->
                            <div class="status-badge-paid">
                                <span class="material-symbols-rounded">check_circle</span>
                                SUDAH DIBAYAR
                            </div>
                            
                            <div class="payment-info">
                                <p>
                                    <span class="material-symbols-rounded" style="font-size: 1.2rem;">credit_card</span>
                                    <strong>Metode:</strong> {{ ucfirst($booking->payment->payment_type) }}
                                </p>
                                @php
                                    $status = strtolower($booking->payment->transaction_status);
                                    $statusDisplay = $status === 'settlement' ? 'Lunas' : ucfirst($status);
                                @endphp
                                <p>
                                    <span class="material-symbols-rounded" style="font-size: 1.2rem;">verified</span>
                                    <strong>Status:</strong> {{ $statusDisplay }}
                                </p>
                            </div>
                        @else
                            <!-- Status Unpaid -->
                            <div class="status-badge-unpaid">
                                <span class="material-symbols-rounded">cancel</span>
                                BELUM DIBAYAR
                            </div>
                            
                            <div class="alert" style="background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                                <p style="margin: 0; color: #92400e; font-weight: 600;">
                                    <span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">warning</span>
                                    Segera lakukan pembayaran untuk mengkonfirmasi booking Anda
                                </p>
                            </div>
                            
                            <a href="{{ route('user.bookings.pay', $booking->id) }}" class="btn-pay-now">
                                <span class="material-symbols-rounded">credit_card</span>
                                Bayar Sekarang
                            </a>
                        @endif
                        
                        <!-- Cancel Booking Button -->
                        @if($booking->canBeCancelled())
                            <form action="{{ route('user.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?');">
                                @csrf
                                <button type="submit" class="btn-cancel-booking">
                                    <span class="material-symbols-rounded">cancel</span>
                                    Batalkan Booking
                                </button>
                            </form>
                        @endif

                        <!-- Review Button -->
                        @if($booking->canBeReviewed())
                            <button type="button" class="btn-review" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $booking->id }}">
                                <span class="material-symbols-rounded">star</span>
                                Beri Rating & Review
                            </button>
                        @elseif($booking->review)
                            <div class="review-submitted" style="background: #f0fdf4; border-left: 4px solid #10b981; padding: 1rem; border-radius: 10px; margin-top: 1rem;">
                                <div style="display: flex; align-items: start; gap: 0.75rem;">
                                    <span class="material-symbols-rounded" style="color: #10b981; font-size: 1.5rem;">check_circle</span>
                                    <div style="flex: 1;">
                                        <strong style="color: #065f46; display: block; margin-bottom: 0.5rem;">Review Anda:</strong>
                                        <div style="margin-bottom: 0.5rem;">
                                            {!! $booking->review->getStarsDisplay() !!}
                                        </div>
                                        @if($booking->review->comment)
                                            <p style="margin: 0; color: #047857; font-size: 0.9rem;">{{ $booking->review->comment }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <span class="material-symbols-rounded">event_busy</span>
                    <h5>Belum Ada Booking</h5>
                    <p>Anda belum memiliki riwayat booking. Mulai jelajahi mobil yang tersedia!</p>
                    <a href="{{ route('user.cars.index') }}" class="btn-browse-cars">
                        <span class="material-symbols-rounded">search</span>
                        Cari Mobil
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Review Modals -->
@foreach($bookings as $booking)
    @if($booking->canBeReviewed())
    <div class="modal fade" id="reviewModal{{ $booking->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 20px;">
                <form action="{{ route('user.reviews.store', $booking->id) }}" method="POST">
                    @csrf
                    <div class="modal-header" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border: none; border-radius: 20px 20px 0 0; padding: 1.5rem;">
                        <h5 class="modal-title" style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700;">
                            <span class="material-symbols-rounded">star</span>
                            Beri Rating & Review
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="mb-3 text-center">
                            <strong style="color: #2d3748; font-size: 1.1rem;">{{ $booking->car->brand }} {{ $booking->car->name }}</strong>
                            <p style="color: #718096; margin-top: 0.25rem;">Periode: {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-center d-block" style="font-weight: 600; color: #4a5568; margin-bottom: 1rem;">
                                Berikan Rating Anda
                            </label>
                            <div class="rating-stars" id="ratingStars{{ $booking->id }}">
                                <span class="material-symbols-rounded star" data-rating="1">star</span>
                                <span class="material-symbols-rounded star" data-rating="2">star</span>
                                <span class="material-symbols-rounded star" data-rating="3">star</span>
                                <span class="material-symbols-rounded star" data-rating="4">star</span>
                                <span class="material-symbols-rounded star" data-rating="5">star</span>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput{{ $booking->id }}" required>
                            <div class="text-center">
                                <small class="text-muted" id="ratingText{{ $booking->id }}">Klik bintang untuk memberi rating</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600; color: #4a5568;">
                                <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #fbbf24;">comment</span>
                                Tulis Review (Opsional)
                            </label>
                            <textarea class="form-control" name="comment" rows="4" placeholder="Bagikan pengalaman Anda menggunakan mobil ini..." style="border: 2px solid #e2e8f0; border-radius: 12px;"></textarea>
                            <small class="text-muted">Maksimal 1000 karakter</small>
                        </div>
                    </div>
                    
                    <div class="modal-footer" style="border: none; background: #f8f9fa; padding: 1rem 1.5rem; border-radius: 0 0 20px 20px;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 0.6rem 1.5rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border: none; border-radius: 10px; padding: 0.6rem 2rem; font-weight: 600;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">send</span>
                            Kirim Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach

<script>
// Rating star interaction
document.addEventListener('DOMContentLoaded', function() {
    const ratingLabels = ['Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'];
    
    @foreach($bookings as $booking)
        @if($booking->canBeReviewed())
        const stars{{ $booking->id }} = document.querySelectorAll('#ratingStars{{ $booking->id }} .star');
        const ratingInput{{ $booking->id }} = document.getElementById('ratingInput{{ $booking->id }}');
        const ratingText{{ $booking->id }} = document.getElementById('ratingText{{ $booking->id }}');
        
        stars{{ $booking->id }}.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                ratingInput{{ $booking->id }}.value = rating;
                ratingText{{ $booking->id }}.textContent = ratingLabels[rating - 1];
                ratingText{{ $booking->id }}.style.color = '#fbbf24';
                ratingText{{ $booking->id }}.style.fontWeight = '600';
                
                stars{{ $booking->id }}.forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
            
            star.addEventListener('mouseenter', function() {
                const rating = this.getAttribute('data-rating');
                stars{{ $booking->id }}.forEach((s, index) => {
                    if (index < rating) {
                        s.style.color = '#fbbf24';
                    } else {
                        s.style.color = '#e5e7eb';
                    }
                });
            });
        });
        
        document.getElementById('ratingStars{{ $booking->id }}').addEventListener('mouseleave', function() {
            const currentRating = ratingInput{{ $booking->id }}.value;
            stars{{ $booking->id }}.forEach((s, index) => {
                if (currentRating && index < currentRating) {
                    s.style.color = '#fbbf24';
                } else {
                    s.style.color = '#e5e7eb';
                }
            });
        });
        @endif
    @endforeach
});
</script>
@endsection
