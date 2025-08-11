@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h4 class="mb-4 text-white">Halo, {{ $user->name }}! 👋</h4>
        </div>

        <!-- Card: Jumlah Tipe Mobil -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Jumlah Tipe Mobil</h6>
                    <h3>{{ $totalTypes }}</h3>
                </div>
            </div>
        </div>

        <!-- Card: Jumlah Mobil -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Jumlah Mobil</h6>
                    <h3>{{ $totalCars }}</h3>
                </div>
            </div>
        </div>

        <!-- Card: Total Booking -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Booking</h6>
                    <h3>{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        <!-- Card: Sudah Dibayar -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Sudah Dibayar</h6>
                    <h3>{{ $paidBookings }}</h3>
                </div>
            </div>
        </div>

        <!-- Card: Belum Dibayar -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Belum Dibayar</h6>
                    <h3>{{ $unpaidBookings }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Ringkasan -->
    <div class="row">
        <!-- Tabel: Tipe Mobil -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white fw-bold text-center">Daftar Tipe Mobil</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tipe</th>
                                    <th>Jumlah Mobil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($types as $index => $type)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->cars_count }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-muted">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel: Mobil -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white fw-bold text-center">Daftar Mobil</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mobil</th>
                                    <th>Merk</th>
                                    <th>Tipe</th>
                                    <th>Tahun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cars as $index => $car)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $car->name }}</td>
                                        <td>{{ $car->brand }}</td>
                                        <td>{{ $car->type->name ?? '-' }}</td>
                                        <td>{{ $car->year }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-muted">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel: Mobil Terbooking -->
        <div class="col-lg-12 mb-4">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold text-center">Daftar Mobil Terbooking</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Penyewa</th>
                                    <th>No. Telepon</th>
                                    <th>Nama Mobil</th>
                                    <th>Merk</th>
                                    <th>Tipe</th>
                                    <th>Periode</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $index = 1; @endphp
                                @foreach ($bookedCars as $car)
                                    @foreach ($car->bookings as $booking)
                                        <tr>
                                            <td>{{ $index++ }}</td>
                                            <td>{{ $booking->nama }}</td>
                                            <td>{{ $booking->no_telpon }}</td>
                                            <td>{{ $car->name }}</td>
                                            <td>{{ $car->brand }}</td>
                                            <td>{{ $car->type->name ?? '-' }}</td>
                                            <td>{{ $booking->start_date }} s/d {{ $booking->end_date }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                @if ($index === 1)
                                    <tr><td colspan="7" class="text-muted">Belum ada mobil yang terbooking.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection
