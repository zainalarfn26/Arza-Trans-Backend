@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h4 class="mb-4 text-white">Halo, {{ $user->name }}! 👋</h4>
        </div>

        <!-- Card: Total Booking -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6 class="text-muted">Jumlah Booking Anda</h6>
                    <h3>{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        <!-- Card: Belum Dibayar -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6 class="text-muted">Tagihan Belum Bayar</h6>
                    <h3>{{ $unpaidBookings }}</h3>
                </div>
            </div>
        </div>

        <!-- Tabel Booking -->
        <div class="col-12 mt-4">
            <div class="card shadow border-0">
                <div class="card-header bg-info text-white fw-bold text-center">Daftar Booking Anda</div>
                <div class="card-body table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mobil</th>
                                <th>Tipe</th>
                                <th>Periode</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $index => $booking)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $booking->car->name ?? '-' }}</td>
                                    <td>{{ $booking->car->type->name ?? '-' }}</td>
                                    <td>{{ $booking->start_date }} s/d {{ $booking->end_date }}</td>
                                    <td>
                                        @if ($booking->payment)
                                            <span class="badge bg-success">Sudah Dibayar</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">Belum ada booking.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
