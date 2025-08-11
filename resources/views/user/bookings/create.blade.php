{{-- resources/views/user/bookings/create.blade.php --}}

@extends('layouts.dashboard')

@section('title', 'Form Booking Mobil')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-center py-3">
                    <h5 class="mb-0 fw-bold text-white">Form Booking Mobil</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.bookings.store') }}" method="POST">
                        @csrf

                        @if ($car)
                            <div class="mb-3">
                                <label for="car_info" class="form-label">Mobil yang dipilih:</label>
                                <input type="text" class="form-control" id="car_info" value="{{ $car->brand }} - {{ $car->name }} (Rp{{ number_format($car->price, 0, ',', '.') }} / hari)" readonly>
                                <input type="hidden" name="car_id" value="{{ $car->id }}">
                            </div>
                        @else
                            <div class="mb-3">
                                <label for="car_id" class="form-label">Pilih Mobil:</label>
                                <select name="car_id" id="car_id" class="form-control @error('car_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Mobil --</option>
                                    {{-- ... (opsi dropdown jika tanpa car_id) ... --}}
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap:</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_telpon" class="form-label">Nomor Telepon:</label>
                            <input type="text" class="form-control @error('no_telpon') is-invalid @enderror" id="no_telpon" name="no_telpon" value="{{ old('no_telpon') }}" required>
                            @error('no_telpon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="start_date" class="form-label">Tanggal Mulai Sewa:</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="end_date" class="form-label">Tanggal Selesai Sewa:</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Konfirmasi Booking</button>

                        {{-- Tombol kembali ke detail mobil --}}
                        @if ($car)
                            <a href="{{ env('APP_FRONTEND_URL') }}/car/{{ $car->id }}" class="btn btn-secondary ms-2">Kembali ke Detail Mobil</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection