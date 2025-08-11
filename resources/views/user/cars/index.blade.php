@extends('layouts.dashboard')

@section('title', 'Daftar Mobil Tersedia')

@section('content')
<div class="container-fluid py-1 pt-1">
    <h3 class="mb-4">Mobil Tersedia</h3>
    <div class="row">
        @foreach ($cars as $car)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if(!empty($car->images))
                    <img src="{{ asset('storage/' . $car->images[0]) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $car->brand }} {{ $car->name }}</h5>
                    <p class="card-text">Tipe: {{ $car->type->name ?? '-' }}</p>
                    <p class="card-text">Harga: Rp{{ number_format($car->price, 0, ',', '.') }}/hari</p>
                    <a href="{{ route('user.cars.show', $car->id) }}" class="btn btn-primary">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
