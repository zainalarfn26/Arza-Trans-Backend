@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.gradient-orange {
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
}
.gradient-green {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
.stats-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    color: white;
    padding: 1.5rem;
}
.stats-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}
.stats-card .stats-number {
    font-size: 2rem;
    font-weight: 700;
    margin: 0.75rem 0;
}
.stats-card .stats-label {
    font-size: 0.95rem;
    font-weight: 500;
    opacity: 0.95;
}
.stats-card .material-symbols-rounded {
    font-size: 2.5rem;
    opacity: 0.3;
    position: absolute;
    right: 1.5rem;
    top: 1.5rem;
}
.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    color: white;
    padding: 2rem;
}
.modern-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    overflow: hidden;
}
.modern-table {
    margin-bottom: 0;
}
.modern-table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 1rem;
    border: none;
}
.modern-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
}
.modern-table tbody tr:hover {
    background-color: #f8f9ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.modern-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border: none;
}
</style>

<div class="container-fluid py-4">
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card">
                <h4 class="mb-1" style="font-weight: 700; font-size: 1.5rem;">
                    <span class="material-symbols-rounded" style="vertical-align: middle; font-size: 1.75rem; margin-right: 0.5rem;">waving_hand</span>
                    Halo, {{ $user->name }}!
                </h4>
                <p class="mb-0" style="opacity: 0.9; font-size: 0.95rem;">Selamat datang di dashboard Anda</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Card: Total Booking -->
        <div class="col-md-6 mb-4">
            <div class="stats-card gradient-blue position-relative">
                <span class="material-symbols-rounded">event_available</span>
                <h6 class="stats-label mb-0">Total Booking</h6>
                <div class="stats-number">{{ $totalBookings }}</div>
                <p class="mb-0" style="opacity: 0.9; font-size: 0.9rem;">Jumlah booking Anda</p>
            </div>
        </div>

        <!-- Card: Belum Dibayar -->
        <div class="col-md-6 mb-4">
            <div class="stats-card gradient-orange position-relative">
                <span class="material-symbols-rounded">pending_actions</span>
                <h6 class="stats-label mb-0">Belum Dibayar</h6>
                <div class="stats-number">{{ $unpaidBookings }}</div>
                <p class="mb-0" style="opacity: 0.9; font-size: 0.9rem;">Tagihan pending</p>
            </div>
        </div>
    </div>

    <!-- Tabel Booking -->
    <div class="row">
        <div class="col-12">
            <div class="card modern-card">
                <div class="card-header bg-white" style="padding: 1.5rem; border-bottom: 2px solid rgba(0,0,0,0.05);">
                    <h5 class="mb-0" style="font-weight: 600; color: #1a202c;">
                        <span class="material-symbols-rounded" style="vertical-align: middle; color: #667eea; margin-right: 0.5rem;">receipt_long</span>
                        Daftar Booking Anda
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">NO</th>
                                    <th>MOBIL</th>
                                    <th style="width: 120px;">TIPE</th>
                                    <th style="width: 220px;">PERIODE SEWA</th>
                                    <th style="width: 130px; text-align: center;">STATUS BOOKING</th>
                                    <th style="width: 130px; text-align: center;">PEMBAYARAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bookings as $index => $booking)
                                    <tr>
                                        <td><strong>#{{ $index + 1 }}</strong></td>
                                        <td>
                                            <strong style="color: #2d3748;">{{ $booking->car->name ?? '-' }}</strong>
                                            <div style="color: #718096; font-size: 0.85rem;">{{ $booking->car->brand ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $booking->car->type->name ?? '-' }}</span>
                                        </td>
                                        <td style="font-size: 0.9rem; color: #4a5568;">
                                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">calendar_today</span>
                                            {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $booking->getStatusBadgeClass() }}" style="padding: 0.4rem 0.75rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                                <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">{{ $booking->getStatusIcon() }}</span>
                                                {{ $booking->getStatusLabel() }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($booking->payment)
                                                <span class="badge bg-success" style="padding: 0.4rem 0.75rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                                    <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">check_circle</span>
                                                    Lunas
                                                </span>
                                            @else
                                                <span class="badge bg-danger" style="padding: 0.4rem 0.75rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                                                    <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">cancel</span>
                                                    Belum Bayar
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <span class="material-symbols-rounded" style="font-size: 3rem; color: #cbd5e0;">event_busy</span>
                                            <p class="text-muted mt-3 mb-0">Belum ada booking.</p>
                                            <a href="{{ route('user.cars.index') }}" class="btn btn-primary mt-3" style="border-radius: 10px; font-size: 0.95rem; padding: 0.75rem 1.5rem;">
                                                <span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">directions_car</span>
                                                Lihat Mobil Tersedia
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
