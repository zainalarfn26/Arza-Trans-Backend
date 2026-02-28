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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444;">
            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">error</span> Gagal!</strong> 
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter & Export Section -->
    <div class="modern-card mb-4">
        <div class="card-body" style="padding: 1.5rem;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0" style="font-weight: 600; color: #1a202c; display: flex; align-items: center; gap: 0.5rem;">
                    <span class="material-symbols-rounded" style="color: #667eea;">filter_alt</span>
                    Filter & Export
                </h5>
            </div>
            
            <form id="filterForm" method="GET" action="{{ route('admin.bookings.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem; color: #4a5568;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">event</span>
                            Tanggal Mulai
                        </label>
                        <input type="date" class="form-control" name="start_date" id="filter_start_date" value="{{ request('start_date') }}" style="border: 2px solid #e2e8f0; border-radius: 8px;">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem; color: #4a5568;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">event</span>
                            Tanggal Selesai
                        </label>
                        <input type="date" class="form-control" name="end_date" id="filter_end_date" value="{{ request('end_date') }}" style="border: 2px solid #e2e8f0; border-radius: 8px;">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem; color: #4a5568;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">info</span>
                            Status Booking
                        </label>
                        <select class="form-select" name="status" id="filter_status" style="border: 2px solid #e2e8f0; border-radius: 8px;">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem; color: #4a5568;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">payments</span>
                            Status Bayar
                        </label>
                        <select class="form-select" name="payment_status" id="filter_payment_status" style="border: 2px solid #e2e8f0; border-radius: 8px;">
                            <option value="">Semua</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" style="opacity: 0;">Action</label>
                        <div class="d-flex gap-2">
                            <button type="button" id="exportBtn" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; padding: 0.6rem 1rem; font-weight: 600; flex: 1; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                <span class="material-symbols-rounded" style="font-size: 1.1rem;">download</span>
                                Export
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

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
                            <th style="width: 130px; text-align: center;">STATUS BOOKING</th>
                            <th style="width: 130px; text-align: center;">PEMBAYARAN</th>
                            <th style="width: 120px; text-align: center;">AKSI</th>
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
                                    <span class="badge badge-status {{ $booking->getStatusBadgeClass() }}">
                                        <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">{{ $booking->getStatusIcon() }}</span>
                                        {{ $booking->getStatusLabel() }}
                                    </span>
                                    @if($booking->admin_notes)
                                        <span class="d-inline-block" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $booking->admin_notes }}">
                                            <span class="material-symbols-rounded" style="font-size: 1rem; color: #f59e0b; vertical-align: middle; cursor: help;">note</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($booking->payment)
                                        <span class="badge badge-status bg-success">
                                            <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">check_circle</span>
                                            Lunas
                                        </span>
                                    @else
                                        <span class="badge badge-status bg-danger">
                                            <span class="material-symbols-rounded" style="font-size: 0.95rem; vertical-align: middle;">cancel</span>
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="padding: 0.4rem 0.75rem; font-size: 0.85rem;">
                                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">settings</span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="dropdown-item">
                                                    <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">visibility</span>
                                                    Lihat Detail
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            @if($booking->status !== 'confirmed')
                                                <li>
                                                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" style="margin: 0;">
                                                        @csrf
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="dropdown-item" {{ !$booking->payment ? 'disabled' : '' }}>
                                                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #3b82f6;">check_circle</span>
                                                            Konfirmasi
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            @if($booking->status === 'confirmed')
                                                <li>
                                                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" style="margin: 0;">
                                                        @csrf
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="submit" class="dropdown-item">
                                                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #10b981;">verified</span>
                                                            Selesaikan
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            @if(in_array($booking->status, ['pending', 'confirmed']))
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $booking->id }}">
                                                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">cancel</span>
                                                        Batalkan
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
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

<!-- Cancellation Modals -->
@foreach($bookings as $booking)
    @if(in_array($booking->status, ['pending', 'confirmed']))
    <div class="modal fade" id="cancelModal{{ $booking->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 15px;">
                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="cancelled">
                    
                    <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; border-radius: 15px 15px 0 0;">
                        <h5 class="modal-title" style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="material-symbols-rounded">cancel</span>
                            Batalkan Booking
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <div class="modal-body" style="padding: 1.5rem;">
                        <div class="alert" style="background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                            <p style="margin: 0; color: #92400e; font-weight: 600; font-size: 0.9rem;">
                                <span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">warning</span>
                                Apakah Anda yakin ingin membatalkan booking ini?
                            </p>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Customer:</strong> {{ $booking->user->name ?? $booking->nama }}<br>
                            <strong>Mobil:</strong> {{ $booking->car->name }}<br>
                            <strong>Periode:</strong> {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600; color: #4a5568;">
                                <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle; color: #667eea;">note</span>
                                Alasan Pembatalan <span style="color: #ef4444;">*</span>
                            </label>
                            <textarea class="form-control" name="admin_notes" rows="4" required placeholder="Masukkan alasan pembatalan (akan ditampilkan ke customer)..." style="border: 2px solid #e2e8f0; border-radius: 10px;"></textarea>
                        </div>
                    </div>
                    
                    <div class="modal-footer" style="border: none; background: #f8f9fa; padding: 1rem 1.5rem; border-radius: 0 0 15px 15px;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.5rem 1.5rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger" style="border-radius: 8px; padding: 0.5rem 1.5rem; font-weight: 600;">
                            <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">cancel</span>
                            Batalkan Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach

<script>
// Initialize Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Export button handler
    document.getElementById('exportBtn').addEventListener('click', function() {
        const startDate = document.getElementById('filter_start_date').value;
        const endDate = document.getElementById('filter_end_date').value;
        const status = document.getElementById('filter_status').value;
        const paymentStatus = document.getElementById('filter_payment_status').value;

        // Build query string
        const params = new URLSearchParams();
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (status) params.append('status', status);
        if (paymentStatus) params.append('payment_status', paymentStatus);

        // Redirect to export route
        const exportUrl = '{{ route('admin.bookings.export') }}' + (params.toString() ? '?' + params.toString() : '');
        window.location.href = exportUrl;
    });
});
</script>

@endsection
