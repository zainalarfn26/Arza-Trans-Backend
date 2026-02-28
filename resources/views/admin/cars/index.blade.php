@extends('layouts.dashboard')

@section('title', 'Manajemen Data Mobil')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.gradient-purple {
    background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
}
.gradient-orange {
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
}
.gradient-green {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
.modern-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    overflow: hidden;
}
.modern-card .card-header {
    padding: 1.5rem;
    border-bottom: 2px solid rgba(0,0,0,0.05);
}
.modern-table {
    margin-bottom: 0;
    font-size: 0.9rem;
}
.modern-table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 0.5px;
    padding: 1rem 0.75rem;
    border: none;
    white-space: nowrap;
}
.modern-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
}
.modern-table tbody tr:hover {
    background-color: #f8f9ff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.modern-table tbody td {
    padding: 0.875rem 0.75rem;
    vertical-align: middle;
    border: none;
}
.img-thumbnail-modern {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    padding: 2px;
    transition: transform 0.3s ease;
    object-fit: cover;
    width: 45px;
    height: 45px;
}
.img-thumbnail-modern:hover {
    transform: scale(1.5);
    z-index: 10;
}
.badge-status {
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
}
.btn-action {
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    border: none;
    margin: 0 0.15rem;
}
.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.btn-add-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    border: none;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
}
.btn-add-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    color: white;
}
.material-symbols-rounded {
    vertical-align: middle;
    margin-right: 0.3rem;
    font-size: 1.3rem;
}
.car-name {
    font-weight: 600;
    color: #2d3748;
}
.car-brand {
    color: #718096;
    font-size: 0.85rem;
}
</style>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1" style="font-weight: 700; color: #1a202c;">Manajemen Data Mobil</h3>
            <p class="text-muted mb-0">Kelola semua kendaraan rental Anda</p>
        </div>
        <button class="btn btn-add-modern" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <span class="material-symbols-rounded">add_circle</span>
            Tambah Mobil Baru
        </button>
    </div>

    <!-- Tabel Mobil -->
    <div class="card modern-card">
        <div class="card-header bg-white">
            <h5 class="mb-0" style="font-weight: 600; color: #1a202c;">
                <span class="material-symbols-rounded" style="color: #667eea;">directions_car</span>
                Daftar Mobil
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table modern-table">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 60px;">NO</th>
                            <th style="min-width: 150px;">MOBIL</th>
                            <th style="width: 120px;">TIPE</th>
                            <th style="width: 130px;">HARGA/HARI</th>
                            <th style="width: 80px;">TAHUN</th>
                            <th style="width: 120px;">STATUS</th>
                            <th style="width: 140px;">GAMBAR</th>
                            <th style="width: 150px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cars as $index => $car)
                        <tr class="text-center">
                            <td><strong>#{{ $index + 1 }}</strong></td>
                            <td class="text-start">
                                <div class="car-name">{{ $car->name }}</div>
                                <div class="car-brand">{{ $car->brand }}</div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $car->type->name ?? '-' }}</span>
                            </td>
                            <td>
                                <strong style="color: #2d3748;">Rp{{ number_format($car->price, 0, ',', '.') }}</strong>
                            </td>
                            <td>{{ $car->year }}</td>
                            <td>
                                @php
                                    $statusConfig = match($car->status) {
                                        'available' => ['class' => 'bg-success', 'text' => 'Tersedia'],
                                        'rented' => ['class' => 'bg-danger', 'text' => 'Disewa'],
                                        'maintenance' => ['class' => 'bg-warning text-dark', 'text' => 'Maintenance'],
                                        default => ['class' => 'bg-secondary', 'text' => ucfirst($car->status)],
                                    };
                                @endphp
                                <span class="badge badge-status {{ $statusConfig['class'] }}">
                                    {{ $statusConfig['text'] }}
                                </span>
                            </td>
                            <td>
                                @if (is_array($car->images) && count($car->images) > 0)
                                    @foreach (array_slice($car->images, 0, 3) as $img)
                                        <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail-modern me-1">
                                    @endforeach
                                    @if (count($car->images) > 3)
                                        <span class="badge bg-secondary">+{{ count($car->images) - 3 }}</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-action btn-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit{{ $car->id }}"
                                        title="Edit">
                                    <span class="material-symbols-rounded" style="font-size: 1rem; margin: 0;">edit</span>
                                </button>
                                <button class="btn btn-action btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDelete{{ $car->id }}"
                                        title="Hapus">
                                    <span class="material-symbols-rounded" style="font-size: 1rem; margin: 0;">delete</span>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <span class="material-symbols-rounded" style="font-size: 4rem; color: #cbd5e0;">directions_car_filled</span>
                                <p class="text-muted mt-3 mb-0">Belum ada data mobil</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden; max-height: 90vh;">
            @csrf
            <div class="modal-header gradient-blue text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">add_circle</span>
                    Tambah Mobil Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="max-height: calc(90vh - 150px); overflow-y: auto;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">drive_file_rename_outline</span>
                            Nama Mobil
                        </label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Avanza" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">business</span>
                            Brand
                        </label>
                        <input type="text" name="brand" class="form-control" placeholder="Contoh: Toyota" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">category</span>
                            Tipe Mobil
                        </label>
                        <select name="cars_type_id" class="form-select" required style="border-radius: 10px; padding: 0.75rem;">
                            <option value="">- Pilih Tipe -</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">payments</span>
                            Harga Per Hari
                        </label>
                        <input type="number" name="price" class="form-control" placeholder="500000" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">calendar_today</span>
                            Tahun Produksi
                        </label>
                        <input type="number" name="year" class="form-control" placeholder="2020" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">check_circle</span>
                            Status
                        </label>
                        <select name="status" class="form-select" required style="border-radius: 10px; padding: 0.75rem;">
                            <option value="available">Tersedia</option>
                            <option value="rented">Disewa</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">description</span>
                        Deskripsi
                    </label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi lengkap mobil..." style="border-radius: 10px; padding: 0.75rem;"></textarea>
                </div>
                <div id="image-fields-add" class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">image</span>
                        Upload Gambar
                    </label>
                    <div class="mb-2">
                        <input type="file" name="images[]" class="form-control" accept="image/*" style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-image" style="border-radius: 8px;">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">add_photo_alternate</span>
                        Tambah Gambar Lain
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="border: none; background-color: #f8f9fa;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">close</span>
                    Batal
                </button>
                <button type="submit" class="btn btn-add-modern" style="padding: 0.6rem 1.5rem;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">save</span>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit & Delete -->
@foreach ($cars as $car)
<!-- Modal Edit -->
<div class="modal fade" id="modalEdit{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('admin.cars.update', $car->id) }}" enctype="multipart/form-data" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden; max-height: 90vh;">
            @csrf
            @method('PUT')
            <div class="modal-header gradient-purple text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">edit</span>
                    Edit Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="max-height: calc(90vh - 150px); overflow-y: auto;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">drive_file_rename_outline</span>
                            Nama Mobil
                        </label>
                        <input type="text" name="name" class="form-control" value="{{ $car->name }}" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">business</span>
                            Brand
                        </label>
                        <input type="text" name="brand" class="form-control" value="{{ $car->brand }}" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">category</span>
                            Tipe Mobil
                        </label>
                        <select name="cars_type_id" class="form-select" required style="border-radius: 10px; padding: 0.75rem;">
                            <option value="">- Pilih Tipe -</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}" @if ($car->cars_type_id == $type->id) selected @endif>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">payments</span>
                            Harga Per Hari
                        </label>
                        <input type="number" name="price" class="form-control" value="{{ $car->price }}" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">calendar_today</span>
                            Tahun Produksi
                        </label>
                        <input type="number" name="year" class="form-control" value="{{ $car->year }}" required style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            <span class="material-symbols-rounded" style="font-size: 1rem;">check_circle</span>
                            Status
                        </label>
                        <select name="status" class="form-select" required style="border-radius: 10px; padding: 0.75rem;">
                            <option value="available" @if ($car->status == 'available') selected @endif>Tersedia</option>
                            <option value="rented" @if ($car->status == 'rented') selected @endif>Disewa</option>
                            <option value="maintenance" @if ($car->status == 'maintenance') selected @endif>Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">description</span>
                        Deskripsi
                    </label>
                    <textarea name="description" class="form-control" rows="3" style="border-radius: 10px; padding: 0.75rem;">{{ $car->description }}</textarea>
                </div>
                @if (is_array($car->images) && count($car->images) > 0)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar Saat Ini</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($car->images as $img)
                                <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail" width="80" height="80" style="object-fit: cover; border-radius: 10px;">
                            @endforeach
                        </div>
                    </div>
                @endif
                <div id="image-fields-edit-{{ $car->id }}" class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">image</span>
                        Upload Gambar Baru (Opsional)
                    </label>
                    <div class="mb-2">
                        <input type="file" name="images[]" class="form-control" accept="image/*" style="border-radius: 10px; padding: 0.75rem;">
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-image" style="border-radius: 8px;">
                        <span class="material-symbols-rounded" style="font-size: 1rem;">add_photo_alternate</span>
                        Tambah Gambar Lain
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="border: none; background-color: #f8f9fa;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">close</span>
                    Batal
                </button>
                <button type="submit" class="btn btn-warning" style="border-radius: 8px; padding: 0.6rem 1.5rem; font-weight: 600;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">save</span>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalDelete{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.cars.destroy', $car->id) }}" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden;">
            @csrf
            @method('DELETE')
            <div class="modal-header gradient-orange text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">delete</span>
                    Hapus Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <span class="material-symbols-rounded" style="font-size: 5rem; color: #f59e0b;">warning</span>
                <h5 class="mt-3 mb-2">Apakah Anda yakin?</h5>
                <p class="text-muted mb-1">Anda akan menghapus mobil:</p>
                <p class="mb-0"><strong class="text-dark">{{ $car->brand }} {{ $car->name }}</strong></p>
                <p class="text-danger mb-0"><small>Tindakan ini tidak dapat dibatalkan!</small></p>
            </div>
            <div class="modal-footer" style="border: none; background-color: #f8f9fa; justify-content: center;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">close</span>
                    Batal
                </button>
                <button type="submit" class="btn btn-danger" style="border-radius: 8px; padding: 0.6rem 1.5rem; font-weight: 600;">
                    <span class="material-symbols-rounded" style="font-size: 1rem;">delete_forever</span>
                    Ya, Hapus
                </button>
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
