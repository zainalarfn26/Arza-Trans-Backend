@extends('layouts.dashboard')

@section('title', 'Daftar Mobil Tersedia')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.car-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
    height: 100%;
}
.car-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.15);
}
.car-card .car-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.car-card:hover .car-image {
    transform: scale(1.05);
}
.car-card .image-wrapper {
    overflow: hidden;
    position: relative;
}
.car-card .status-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.75rem;
    backdrop-filter: blur(10px);
}
.car-card .card-body {
    padding: 1.5rem;
}
.car-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
}
.car-brand {
    color: #667eea;
    font-weight: 600;
    font-size: 0.9rem;
}
.car-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #718096;
    font-size: 0.9rem;
    margin: 0.5rem 0;
}
.car-info .material-symbols-rounded {
    font-size: 1.2rem;
    color: #667eea;
}
.car-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: #667eea;
    margin: 1rem 0;
}
.car-price small {
    font-size: 0.9rem;
    font-weight: 500;
    color: #718096;
}
.btn-detail {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.btn-detail:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
}
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 1.5rem;
    color: white;
    margin-bottom: 2rem;
}
</style>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header">
        <h4 class="mb-0" style="font-weight: 700; font-size: 1.4rem;">
            <span class="material-symbols-rounded" style="vertical-align: middle; font-size: 1.75rem; margin-right: 0.5rem;">directions_car</span>
            Mobil Tersedia
        </h4>
    </div>

    <!-- Cars Grid -->
    <div class="row">
        @forelse ($cars as $car)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="car-card">
                <div class="image-wrapper">
                    @if(!empty($car->images))
                        <img src="{{ asset('storage/' . $car->images[0]) }}" class="car-image" alt="{{ $car->name }}">
                    @else
                        <img src="https://via.placeholder.com/400x250/667eea/ffffff?text=No+Image" class="car-image" alt="No Image">
                    @endif
                    @php
                        $statusConfig = match($car->status ?? 'available') {
                            'available' => ['class' => 'bg-success', 'text' => 'Tersedia'],
                            'rented' => ['class' => 'bg-danger', 'text' => 'Disewa'],
                            'maintenance' => ['class' => 'bg-warning text-dark', 'text' => 'Maintenance'],
                            default => ['class' => 'bg-secondary', 'text' => 'N/A'],
                        };
                    @endphp
                    <span class="status-badge {{ $statusConfig['class'] }}">
                        {{ $statusConfig['text'] }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="car-brand">{{ $car->brand }}</div>
                    <h5 class="car-title">{{ $car->name }}</h5>
                    
                    <div class="car-info">
                        <span class="material-symbols-rounded">category</span>
                        <span>{{ $car->type->name ?? 'N/A' }}</span>
                    </div>
                    
                    <div class="car-info">
                        <span class="material-symbols-rounded">calendar_today</span>
                        <span>Tahun {{ $car->year }}</span>
                    </div>
                    
                    <div class="car-price">
                        Rp{{ number_format($car->price, 0, ',', '.') }}
                        <small>/hari</small>
                    </div>
                    
                    <a href="{{ route('user.cars.show', $car->id) }}" class="btn btn-detail">
                        <span class="material-symbols-rounded" style="font-size: 1.2rem;">visibility</span>
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card" style="border: none; border-radius: 15px; padding: 3rem 2rem; text-align: center;">
                <span class="material-symbols-rounded" style="font-size: 3.5rem; color: #cbd5e0;">directions_car_filled</span>
                <h4 class="mt-3 text-muted" style="font-size: 1.25rem;\">Belum ada mobil tersedia</h4>
                <p class="text-muted">Silakan cek kembali nanti</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
