@extends('layouts.dashboard')

@section('title', 'Booking Saya')

@section('content')
<div class="container-fluid py-1 pt-1">
    <h4 class="mb-4">Booking Saya</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>{{ $booking->car->brand }} - {{ $booking->car->name }}</h5>
                        <p>Tanggal: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }} ({{ $days }} hari)</p>
                        <p>Total Harga: <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></p>

                    @if ($booking->payment)
                        <span class="badge bg-success text-white mb-2 px-3 py-2" style="display: inline-block; font-weight: 600;">
                            SUDAH DIBAYAR
                        </span>
                        <p>Metode: {{ $booking->payment->payment_type }}</p>
                        @php
                            $status = strtolower($booking->payment->transaction_status);
                            $statusDisplay = $status === 'settlement' ? 'Lunas' : ucfirst($status);
                        @endphp
                        <p>Status: {{ $statusDisplay }}</p>
                        @else
                        <span class="badge bg-danger text-white mb-2 px-3 py-2" style="display: inline-block; font-weight: 600;">
                            Belum Bayar
                        </span>
                        <br>
                        <p>Segera lakukan pembayaran</p>
                        <a href="{{ route('user.bookings.pay', $booking->id) }}" class="btn fa-credit-card btn-success mb-2 px-4 py-2" style="display: inline-block; font-weight: 1000;">
                            Bayar Sekarang
                        </a>
                    @endif

                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada booking.</p>
        @endforelse
    </div>
</div>
@endsection
