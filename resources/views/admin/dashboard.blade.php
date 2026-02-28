@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card">
                <div class="welcome-content">
                    <h2 class="welcome-title">Selamat Datang, {{ $user->name }}! 👋</h2>
                    <p class="welcome-subtitle">Berikut ringkasan sistem rental mobil ARZA Trans hari ini</p>
                </div>
                <div class="welcome-decoration"></div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Card: Jumlah Tipe Mobil -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-purple">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">category</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Tipe Mobil</h6>
                    <h2 class="stats-value">{{ $totalTypes }}</h2>
                    <p class="stats-description">Total kategori</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Jumlah Mobil -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-blue">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">directions_car</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Total Mobil</h6>
                    <h2 class="stats-value">{{ $totalCars }}</h2>
                    <p class="stats-description">Armada tersedia</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Total Booking -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-orange">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">receipt_long</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Total Booking</h6>
                    <h2 class="stats-value">{{ $totalBookings }}</h2>
                    <p class="stats-description">Semua pesanan</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Sudah Dibayar -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-green">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">check_circle</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Sudah Dibayar</h6>
                    <h2 class="stats-value">{{ $paidBookings }}</h2>
                    <p class="stats-description">Pembayaran lunas</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Belum Dibayar -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-red">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">pending</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Belum Dibayar</h6>
                    <h2 class="stats-value">{{ $unpaidBookings }}</h2>
                    <p class="stats-description">Menunggu pembayaran</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Total Users -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-teal">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">people</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Total User</h6>
                    <h2 class="stats-value">{{ \App\Models\User::count() }}</h2>
                    <p class="stats-description">Pengguna terdaftar</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="row g-4">
        <!-- Tabel: Tipe Mobil -->
        <div class="col-lg-6">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-purple">
                        <i class="material-symbols-rounded">category</i>
                    </div>
                    <div class="header-content">
                        <h5 class="header-title">Daftar Tipe Mobil</h5>
                        <p class="header-subtitle">Kategori kendaraan tersedia</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Tipe</th>
                                    <th width="120" class="text-center">Jumlah Mobil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($types as $index => $type)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="table-user">
                                                <div class="user-avatar bg-gradient-purple">
                                                    {{ strtoupper(substr($type->name, 0, 1)) }}
                                                </div>
                                                <span class="user-name">{{ $type->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-count">{{ $type->cars_count }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">
                                            <i class="material-symbols-rounded opacity-5" style="font-size: 48px;">folder_open</i>
                                            <p class="mb-0 mt-2">Tidak ada data tipe mobil</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel: Mobil -->
        <div class="col-lg-6">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-blue">
                        <i class="material-symbols-rounded">directions_car</i>
                    </div>
                    <div class="header-content">
                        <h5 class="header-title">Daftar Mobil</h5>
                        <p class="header-subtitle">Armada rental tersedia</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Mobil</th>
                                    <th>Merk</th>
                                    <th width="100">Tahun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cars as $index => $car)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="table-user">
                                                <div class="user-avatar bg-gradient-blue">
                                                    {{ strtoupper(substr($car->name, 0, 1)) }}
                                                </div>
                                                <div class="user-details">
                                                    <span class="user-name">{{ $car->name }}</span>
                                                    <span class="user-subtitle">{{ $car->type->name ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $car->brand }}</td>
                                        <td>
                                            <span class="badge-year">{{ $car->year }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="material-symbols-rounded opacity-5" style="font-size: 48px;">no_crash</i>
                                            <p class="mb-0 mt-2">Tidak ada data mobil</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel: Mobil Terbooking -->
        <div class="col-lg-12">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-orange">
                        <i class="material-symbols-rounded">event_busy</i>
                    </div>
                    <div class="header-content">
                        <h5 class="header-title">Mobil Sedang Terbooking</h5>
                        <p class="header-subtitle">Daftar mobil yang sedang disewa pelanggan</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Penyewa</th>
                                    <th>No. Telepon</th>
                                    <th>Mobil</th>
                                    <th>Merk & Tipe</th>
                                    <th width="220">Periode Sewa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $index = 1; @endphp
                                @foreach ($bookedCars as $car)
                                    @foreach ($car->bookings as $booking)
                                        <tr>
                                            <td>{{ $index++ }}</td>
                                            <td>
                                                <div class="table-user">
                                                    <div class="user-avatar bg-gradient-teal">
                                                        {{ strtoupper(substr($booking->nama, 0, 1)) }}
                                                    </div>
                                                    <span class="user-name">{{ $booking->nama }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="tel:{{ $booking->no_telpon }}" class="phone-link">
                                                    <i class="material-symbols-rounded">call</i>
                                                    {{ $booking->no_telpon }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="car-info">
                                                    <i class="material-symbols-rounded">directions_car</i>
                                                    {{ $car->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge-type">{{ $car->brand }} • {{ $car->type->name ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <div class="date-range">
                                                    <span class="date-item">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</span>
                                                    <i class="material-symbols-rounded date-arrow">arrow_forward</i>
                                                    <span class="date-item">{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                @if ($index === 1)
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="material-symbols-rounded opacity-5" style="font-size: 48px;">event_available</i>
                                            <p class="mb-0 mt-2">Belum ada mobil yang terbooking</p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Welcome Card */
.welcome-card {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 2rem 2.5rem;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
}

.welcome-decoration {
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.welcome-title {
    color: white;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
}

.welcome-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
    margin: 0;
}

/* Stats Cards */
.stats-card {
    position: relative;
    border-radius: 16px;
    padding: 1.75rem;
    overflow: hidden;
    border: none;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
    height: 100%;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.card-gradient-purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.card-gradient-blue { background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); }
.card-gradient-orange { background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%); }
.card-gradient-green { background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%); }
.card-gradient-red { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.card-gradient-teal { background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%); }

.stats-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}

.stats-icon i {
    font-size: 32px;
    color: white;
}

.stats-content {
    color: white;
}

.stats-label {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stats-value {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0.25rem 0;
}

.stats-description {
    font-size: 0.9rem;
    opacity: 0.85;
    margin: 0;
}

.stats-decoration {
    position: absolute;
    bottom: -30px;
    right: -30px;
    width: 120px;
    height: 120px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

/* Modern Card */
.modern-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.modern-card:hover {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.card-header-modern {
    padding: 1.5rem;
    background: linear-gradient(to right, #f8f9fa 0%, #ffffff 100%);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.header-icon i {
    font-size: 24px;
    color: white;
}

.bg-gradient-purple { background: linear-gradient(135deg, #667eea, #764ba2); }
.bg-gradient-blue { background: linear-gradient(135deg, #2196F3, #1976D2); }
.bg-gradient-orange { background: linear-gradient(135deg, #FF9800, #F57C00); }
.bg-gradient-green { background: linear-gradient(135deg, #4CAF50, #388E3C); }
.bg-gradient-teal { background: linear-gradient(135deg, #00bcd4, #0097a7); }

.header-content {
    flex: 1;
}

.header-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.header-subtitle {
    font-size: 0.85rem;
    color: #7f8c8d;
    margin: 0.25rem 0 0 0;
}

/* Modern Table */
.modern-table {
    margin: 0;
}

.modern-table thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #dee2e6;
    padding: 1rem;
}

.modern-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

.modern-table tbody tr:hover {
    background: #f8f9fa;
}

.table-user {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.95rem;
}

.user-subtitle {
    font-size: 0.8rem;
    color: #7f8c8d;
}

.badge-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.95rem;
}

.badge-year {
    display: inline-block;
    padding: 0.4rem 0.75rem;
    background: #e3f2fd;
    color: #1976d2;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
}

.badge-type {
    display: inline-block;
    padding: 0.4rem 0.75rem;
    background: #fff3e0;
    color: #f57c00;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
}

.phone-link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: #2196F3;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.phone-link:hover {
    color: #1976D2;
}

.phone-link i {
    font-size: 18px;
}

.car-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #2c3e50;
    font-weight: 600;
}

.car-info i {
    font-size: 20px;
    color: #667eea;
}

.date-range {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.date-item {
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
}

.date-arrow {
    font-size: 16px;
    color: #7f8c8d;
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .stats-value {
        font-size: 2rem;
    }
    
    .card-header-modern {
        flex-direction: column;
        text-align: center;
    }
}
</style>
@endsection
