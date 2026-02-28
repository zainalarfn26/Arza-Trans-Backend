@extends('layouts.dashboard')

@section('title', 'Detail Booking #' . $booking->id)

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
    justify-content: space-between;
}

.page-header h4 {
    margin: 0;
    font-weight: 700;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.modern-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
    background: white;
    margin-bottom: 1.5rem;
}

.card-header-custom {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.25rem 1.5rem;
    border-bottom: 2px solid #dee2e6;
}

.card-header-custom h5 {
    margin: 0;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-row {
    display: flex;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #4a5568;
    width: 180px;
    flex-shrink: 0;
}

.info-value {
    color: #2d3748;
    flex: 1;
}

.badge-status {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.status-pending { background: #fef3c7; color: #92400e; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-completed { background: #d1fae5; color: #065f46; }
.status-cancelled { background: #fee2e2; color: #991b1b; }

.car-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 12px;
}

.btn-action {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.payment-badge {
    padding: 0.4rem 0.75rem;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
}

.timeline-item {
    padding: 1rem;
    border-left: 3px solid #667eea;
    margin-left: 1rem;
    position: relative;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -8px;
    top: 1.25rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #667eea;
}

.review-stars {
    color: #fbbf24;
    font-size: 1.2rem;
}
</style>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header">
        <h4>
            <span class="material-symbols-rounded" style="font-size: 1.75rem;">description</span>
            Detail Booking #{{ $booking->id }}
        </h4>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">
            <span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">arrow_back</span>
            Kembali
        </a>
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
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Booking Information -->
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">event_note</span>
                        Informasi Booking
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="info-row">
                        <div class="info-label">ID Booking</div>
                        <div class="info-value"><strong>#{{ $booking->id }}</strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="badge-status status-{{ $booking->status }}">
                                <span class="material-symbols-rounded" style="font-size: 1rem;">
                                    @if($booking->status === 'pending') schedule
                                    @elseif($booking->status === 'confirmed') check_circle
                                    @elseif($booking->status === 'completed') task_alt
                                    @else cancel
                                    @endif
                                </span>
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tanggal Mulai</div>
                        <div class="info-value">{{ $booking->start_date->format('d F Y') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tanggal Selesai</div>
                        <div class="info-value">{{ $booking->end_date->format('d F Y') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Durasi</div>
                        <div class="info-value">{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} Hari</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Total Harga</div>
                        <div class="info-value">
                            <strong style="color: #667eea; font-size: 1.1rem;">
                                Rp {{ number_format($booking->car->price * ($booking->start_date->diffInDays($booking->end_date) + 1), 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Dibuat Pada</div>
                        <div class="info-value">{{ $booking->created_at->format('d F Y, H:i') }}</div>
                    </div>
                    @if($booking->cancelled_at)
                    <div class="info-row">
                        <div class="info-label">Dibatalkan Pada</div>
                        <div class="info-value">
                            {{ $booking->cancelled_at->format('d F Y, H:i') }}
                            <span class="badge bg-secondary ms-2">{{ ucfirst($booking->cancelled_by) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Customer Information -->
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">person</span>
                        Informasi Customer
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="info-row">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $booking->nama }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">No. Telepon</div>
                        <div class="info-value">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->no_telpon) }}" target="_blank" class="text-success" style="text-decoration: none;">
                                <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">call</span>
                                {{ $booking->no_telpon }}
                            </a>
                        </div>
                    </div>
                    @if($booking->user)
                    <div class="info-row">
                        <div class="info-label">Email User</div>
                        <div class="info-value">{{ $booking->user->email }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payment Information -->
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">payments</span>
                        Informasi Pembayaran
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    @if($booking->payment)
                        <div class="info-row">
                            <div class="info-label">Status Pembayaran</div>
                            <div class="info-value">
                                <span class="payment-badge bg-success text-white">
                                    <span class="material-symbols-rounded" style="font-size: 0.9rem; vertical-align: middle;">check_circle</span>
                                    Sudah Dibayar
                                </span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Order ID</div>
                            <div class="info-value"><code>{{ $booking->payment->order_id }}</code></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Metode Pembayaran</div>
                            <div class="info-value">{{ ucfirst($booking->payment->payment_type) }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Jumlah Dibayar</div>
                            <div class="info-value">
                                <strong>Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Tanggal Pembayaran</div>
                            <div class="info-value">
                                @if($booking->payment->paid_at)
                                    {{ \Carbon\Carbon::parse($booking->payment->paid_at)->format('d F Y, H:i') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <span class="material-symbols-rounded" style="font-size: 3rem; color: #cbd5e0;">payments</span>
                            <p class="text-muted mt-2 mb-0">Belum ada pembayaran</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Review Information -->
            @if($booking->review)
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">star</span>
                        Review Customer
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div class="info-row">
                        <div class="info-label">Rating</div>
                        <div class="info-value">
                            <div class="review-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="material-symbols-rounded" style="font-size: 1.5rem; color: {{ $i <= $booking->review->rating ? '#fbbf24' : '#e5e7eb' }};">
                                        {{ $i <= $booking->review->rating ? 'star' : 'star_outline' }}
                                    </span>
                                @endfor
                                <span class="ms-2" style="color: #4a5568; font-size: 1rem;">({{ $booking->review->rating }}/5)</span>
                            </div>
                        </div>
                    </div>
                    @if($booking->review->comment)
                    <div class="info-row">
                        <div class="info-label">Komentar</div>
                        <div class="info-value">
                            <div style="background: #f7fafc; padding: 1rem; border-radius: 8px; border-left: 3px solid #667eea;">
                                "{{ $booking->review->comment }}"
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Tanggal Review</div>
                        <div class="info-value">{{ $booking->review->created_at->format('d F Y, H:i') }}</div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Admin Notes -->
            @if($booking->admin_notes)
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">sticky_note_2</span>
                        Catatan Admin
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div style="background: #fef3c7; padding: 1rem; border-radius: 8px; border-left: 3px solid #f59e0b;">
                        {{ $booking->admin_notes }}
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Car Information -->
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">directions_car</span>
                        Informasi Mobil
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    @if($booking->car->image)
                        <img src="{{ asset('storage/' . $booking->car->image) }}" alt="{{ $booking->car->name }}" class="car-image mb-3">
                    @else
                        <div class="car-image mb-3 d-flex align-items-center justify-content-center" style="background: #f0f0f0;">
                            <span class="material-symbols-rounded" style="font-size: 4rem; color: #cbd5e0;">directions_car</span>
                        </div>
                    @endif
                    
                    <h5 style="color: #2d3748; font-weight: 700; margin-bottom: 0.5rem;">{{ $booking->car->name }}</h5>
                    <p class="text-muted mb-3">{{ $booking->car->type->name ?? 'N/A' }}</p>
                    
                    <div class="info-row">
                        <div class="info-label">Plat Nomor</div>
                        <div class="info-value"><strong>{{ $booking->car->license_plate }}</strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Harga/Hari</div>
                        <div class="info-value">
                            <strong style="color: #667eea;">Rp {{ number_format($booking->car->price, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Status Form -->
            @if($booking->status !== 'completed')
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">update</span>
                        Update Status
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600;">Status Baru</label>
                            <select name="status" class="form-select" required style="border-radius: 8px;">
                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600;">Catatan Admin (Opsional)</label>
                            <textarea name="admin_notes" class="form-control" rows="3" style="border-radius: 8px;" placeholder="Tambahkan catatan jika diperlukan...">{{ $booking->admin_notes }}</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 btn-action">
                            <span class="material-symbols-rounded" style="font-size: 1.2rem;">save</span>
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="modern-card">
                <div class="card-header-custom">
                    <h5>
                        <span class="material-symbols-rounded" style="color: #667eea;">bolt</span>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->no_telpon) }}" target="_blank" class="btn btn-success w-100 btn-action mb-2">
                        <span class="material-symbols-rounded" style="font-size: 1.2rem;">chat</span>
                        Hubungi via WhatsApp
                    </a>
                    
                    @if($booking->user)
                    <a href="mailto:{{ $booking->user->email }}" class="btn btn-info w-100 btn-action mb-2 text-white">
                        <span class="material-symbols-rounded" style="font-size: 1.2rem;">mail</span>
                        Kirim Email
                    </a>
                    @endif
                    
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary w-100 btn-action">
                        <span class="material-symbols-rounded" style="font-size: 1.2rem;">list</span>
                        Lihat Semua Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
