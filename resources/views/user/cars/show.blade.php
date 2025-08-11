
@extends('layouts.dashboard')

@section('title', 'Detail Mobil')

@section('content')
<div class="container-fluid py-1 pt-1">

    <a href="{{ route('user.cars.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="row g-0">
            <!-- Kolom Gambar -->
            <div class="col-md-6">
                @if(!empty($car->images) && count($car->images) > 0)
                    <div id="carouselImages" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($car->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100" style="height: 400px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        @if(count($car->images) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselImages" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselImages" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @endif
                    </div>
                @else
                    <img src="https://via.placeholder.com/600x400?text=No+Image" class="img-fluid w-100">
                @endif
            </div>

            <!-- Kolom Detail -->
            <div class="col-md-6 p-4">
                <h3>{{ $car->brand }} {{ $car->name }}</h3>
                <p><strong>Tipe:</strong> {{ $car->type->name ?? '-' }}</p>
                <p><strong>Tahun:</strong> {{ $car->year }}</p>
                <p><strong>Harga:</strong> Rp{{ number_format($car->price, 0, ',', '.') }}/hari</p>
                <p><strong>Status:</strong> 
                    @php
                        $statusClass = match($car->status) {
                            'available' => 'bg-success',
                            'rented' => 'bg-danger',
                            'maintenance' => 'bg-warning text-dark',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst($car->status) }}</span>
                </p>
                <p><strong>Deskripsi:</strong><br>{{ $car->description }}</p>

                <!-- Tombol Booking -->
                <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#bookingModal">
                    Booking Mobil Ini
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Booking -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('user.bookings.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">
            <div class="modal-header">
                <h5 class="modal-title">Form Booking Mobil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>No. Telpon</label>
                    <input type="text" name="no_telpon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit">Simpan Booking</button>
            </div>
        </form>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6'
    });
</script>
@endif

@if (session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '{{ session('error') }}',
        confirmButtonColor: '#d33'
    });
</script>
@endif
@endsection
