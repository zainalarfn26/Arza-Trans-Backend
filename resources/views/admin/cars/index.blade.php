@extends('layouts.dashboard')

@section('title', 'Manajemen Data Mobil')

@section('content')
<div class="container-fluid py-4">

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Mobil</button>

    <!-- Tabel Mobil -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Brand</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cars as $index => $car)
                    <tr class="text-center">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $car->name }}</td>
                        <td>{{ $car->brand }}</td>
                        <td>{{ $car->type->name ?? '-' }}</td>
                        <td>Rp{{ number_format($car->price, 0, ',', '.') }}</td>
                        <td>{{ $car->year }}</td>
                        <td>
                            @php
                                $statusClass = match($car->status) {
                                    'available' => 'bg-success',
                                    'rented' => 'bg-danger',
                                    'maintenance' => 'bg-warning text-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($car->status) }}</span>
                        </td>
                        <td>
                            @if (is_array($car->images))
                                @foreach ($car->images as $img)
                                    <img src="{{ asset('storage/' . $img) }}" width="50" class="me-1 mb-1">
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $car->id }}">Edit</button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete{{ $car->id }}">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Mobil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Brand</label>
                    <input type="text" name="brand" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Tipe Mobil</label>
                    <select name="cars_type_id" class="form-control">
                        <option value="">- Pilih -</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="price" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number" name="year" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="available">Available</option>
                        <option value="rented">Rented</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <div id="image-fields-add" class="mb-3">
                    <div class="mb-2">
                        <input type="file" name="images[]" class="form-control">
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-image">+ Tambah Gambar</button>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit & Delete -->
@foreach ($cars as $car)
<!-- Modal Edit -->
<div class="modal fade" id="modalEdit{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.cars.update', $car->id) }}" enctype="multipart/form-data" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Mobil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ $car->name }}">
                </div>
                <div class="mb-3">
                    <label>Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ $car->brand }}">
                </div>
                <div class="mb-3">
                    <label>Tipe Mobil</label>
                    <select name="cars_type_id" class="form-control">
                        <option value="">- Pilih -</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}" @if ($car->cars_type_id == $type->id) selected @endif>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="price" class="form-control" value="{{ $car->price }}">
                </div>
                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number" name="year" class="form-control" value="{{ $car->year }}">
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="available" @if ($car->status == 'available') selected @endif>Available</option>
                        <option value="rented" @if ($car->status == 'rented') selected @endif>Rented</option>
                        <option value="maintenance" @if ($car->status == 'maintenance') selected @endif>Maintenance</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $car->description }}</textarea>
                </div>

                <div id="image-fields-edit-{{ $car->id }}" class="mb-3">
                    <div class="mb-2">
                        <input type="file" name="images[]" class="form-control">
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-image">+ Tambah Gambar</button>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalDelete{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.cars.destroy', $car->id) }}" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Hapus Mobil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Yakin ingin menghapus mobil <strong>{{ $car->name }}</strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endforeach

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

<!-- Dynamic Gambar -->
<script>
    function setupImageFields(container) {
        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-add-image')) {
                const newInput = document.createElement('div');
                newInput.className = 'mb-2 d-flex align-items-start gap-2';
                newInput.innerHTML = `
                    <input type="file" name="images[]" class="form-control w-100">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-image">Hapus</button>
                `;
                container.insertBefore(newInput, e.target);
            } else if (e.target.classList.contains('btn-remove-image')) {
                e.target.closest('.d-flex').remove();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Tambah
        setupImageFields(document.getElementById('image-fields-add'));

        // Edit
        document.querySelectorAll('[id^="image-fields-edit-"]').forEach(setupImageFields);
    });
</script>
@endsection
