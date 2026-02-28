@extends('layouts.dashboard')

@section('title', 'Riwayat Booking')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 1.5rem;
    color: white;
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
.modern-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    background: white;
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
.badge-status {
    padding: 0.4rem 0.75rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
}
</style>

<div class="container-fluid py-4">
    <div class="page-header">
        <span class="material-symbols-rounded" style="font-size: 1.75rem;">receipt_long</span>
        <h4>Riwayat Booking Semua User</h4>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #10b981;">
            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">check_circle</span> Berhasil!</strong> 
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="modern-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table modern-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">NO</th>
                            <th>CUSTOMER</th>
                            <th>MOBIL</th>
                            <th style="width: 220px;">PERIODE RENTAL</th>
                            <th style="width: 100px; text-align: center;">DURASI</th>
                            <th style="width: 150px;">TOTAL HARGA</th>
                            <th style="width: 150px; text-align: center;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $index => $booking)
                            @php
                                $start = \Carbon\Carbon::parse($booking->start_date);
                                $end = \Carbon\Carbon::parse($booking->end_date);
                                $days = $start->diffInDays($end) + 1;
                                $total = $booking->car->price * $days;
                            @endphp
                            <tr>
                                <td><strong>#{{ $index + 1 }}</strong></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span class="material-symbols-rounded" style="font-size: 1.5rem; color: #667eea;">account_circle</span>
                                        <div>
                                            <strong style="color: #2d3748;">{{ $booking->nama }}</strong>
                                            <div style="color: #718096; font-size: 0.85rem;">{{ $booking->no_telpon }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong style="color: #2d3748;">{{ $booking->car->brand }} {{ $booking->car->name }}</strong>
                                    <div style="color: #718096; font-size: 0.85rem;">
                                        <span class="badge bg-info" style="font-size: 0.75rem;">{{ $booking->car->type->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td style="font-size: 0.9rem; color: #4a5568;">
                                    <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">calendar_today</span>
                                    {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $days }} hari</span>
                                </td>
                                <td>
                                    <strong style="color: #667eea; font-size: 1.05rem;">Rp{{ number_format($total, 0, ',', '.') }}</strong>
                                </td>
                                <td class="text-center">
                                    @if ($booking->payment)
                                        <span class="badge badge-status bg-success">
                                            <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">check_circle</span>
                                            Lunas
                                        </span>
                                    @else
                                        <span class="badge badge-status bg-warning text-dark">
                                            <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">schedule</span>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <span class="material-symbols-rounded" style="font-size: 3rem; color: #cbd5e0;">event_busy</span>
                                    <p class="text-muted mt-3 mb-0">Belum ada data booking.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
