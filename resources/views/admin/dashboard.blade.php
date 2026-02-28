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

        <!-- Card: Total Revenue -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-indigo">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">payments</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Total Revenue</h6>
                    <h2 class="stats-value">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                    <p class="stats-description">Pendapatan keseluruhan</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>

        <!-- Card: Monthly Revenue -->
        <div class="col-md-6 col-lg-4">
            <div class="stats-card card-gradient-pink">
                <div class="stats-icon">
                    <i class="material-symbols-rounded">trending_up</i>
                </div>
                <div class="stats-content">
                    <h6 class="stats-label">Revenue Bulan Ini</h6>
                    <h2 class="stats-value">Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}</h2>
                    <p class="stats-description">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                </div>
                <div class="stats-decoration"></div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-6">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-blue">
                        <i class="material-symbols-rounded">show_chart</i>
                    </div>
                    <div>
                        <h6 class="header-title">Grafik Revenue</h6>
                        <p class="header-subtitle">6 Bulan Terakhir</p>
                    </div>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Booking Trends Chart -->
        <div class="col-lg-6">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-orange">
                        <i class="material-symbols-rounded">insights</i>
                    </div>
                    <div>
                        <h6 class="header-title">Tren Booking</h6>
                        <p class="header-subtitle">6 Bulan Terakhir</p>
                    </div>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <canvas id="bookingChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Cars Section -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon bg-gradient-green">
                        <i class="material-symbols-rounded">star</i>
                    </div>
                    <div>
                        <h6 class="header-title">Mobil Paling Populer</h6>
                        <p class="header-subtitle">Berdasarkan jumlah booking</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">RANK</th>
                                    <th>MOBIL</th>
                                    <th>TIPE</th>
                                    <th style="text-align: center;">JUMLAH BOOKING</th>
                                    <th style="text-align: right;">HARGA/HARI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($popularCars as $index => $car)
                                    <tr>
                                        <td>
                                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.1rem;">
                                                {{ $index + 1 }}
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: #2d3748;">{{ $car->brand }} {{ $car->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $car->type->name ?? '-' }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge bg-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                                {{ $car->bookings_count }} booking
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <strong style="color: #667eea; font-size: 1.05rem;">Rp{{ number_format($car->price, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="material-symbols-rounded" style="font-size: 3rem; color: #cbd5e0;">search_off</i>
                                            <p class="text-muted mt-2">Belum ada data</p>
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

/* Additional gradient colors */
.card-gradient-indigo {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card-gradient-pink {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.bg-gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const months = [];
        for (let i = 5; i >= 0; i--) {
            const date = new Date();
            date.setMonth(date.getMonth() - i);
            months.push(date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' }));
        }

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: @json($monthlyRevenueData),
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000).toFixed(0) + 'jt';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Booking Trends Chart
    const bookingCtx = document.getElementById('bookingChart');
    if (bookingCtx) {
        const months = [];
        for (let i = 5; i >= 0; i--) {
            const date = new Date();
            date.setMonth(date.getMonth() - i);
            months.push(date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' }));
        }

        new Chart(bookingCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: @json($monthlyBookingsData),
                    backgroundColor: 'rgba(251, 146, 60, 0.8)',
                    borderColor: '#f97316',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
