@extends('layouts.dashboard')

@section('title', 'Manajemen Tipe Mobil')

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
}
.modern-table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 1rem;
    border: none;
}
.modern-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
}
.modern-table tbody tr:hover {
    background-color: #f8f9ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.modern-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border: none;
}
.img-thumbnail-modern {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    padding: 4px;
    transition: transform 0.3s ease;
}
.img-thumbnail-modern:hover {
    transform: scale(1.1);
}
.btn-action {
    padding: 0.4rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    border: none;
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
</style>

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1" style="font-weight: 700; color: #1a202c;">Manajemen Tipe Mobil</h3>
            <p class="text-muted mb-0">Kelola semua tipe kendaraan Anda</p>
        </div>
        <button class="btn btn-add-modern" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <span class="material-symbols-rounded">add_circle</span>
            Tambah Tipe Baru
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card modern-card">
        <div class="card-header bg-white">
            <h5 class="mb-0" style="font-weight: 600; color: #1a202c;">
                <span class="material-symbols-rounded" style="color: #667eea;">category</span>
                Daftar Tipe Mobil
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table modern-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">NO</th>
                            <th>NAMA TIPE</th>
                            <th style="width: 150px;">GAMBAR</th>
                            <th style="width: 200px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($types as $index => $type)
                            <tr>
                                <td><strong>#{{ $index + 1 }}</strong></td>
                                <td>
                                    <strong style="color: #2d3748;">{{ $type->name }}</strong>
                                </td>
                                <td>
                                    @if ($type->image)
                                        <img src="{{ asset('storage/' . $type->image) }}" 
                                             class="img-thumbnail-modern" 
                                             width="80" 
                                             height="80"
                                             style="object-fit: cover;">
                                    @else
                                        <span class="badge bg-secondary">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-action btn-warning me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEdit{{ $type->id }}"
                                            title="Edit">
                                        <span class="material-symbols-rounded" style="font-size: 1rem; margin: 0;">edit</span>
                                    </button>
                                    <button class="btn btn-action btn-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDelete{{ $type->id }}"
                                            title="Hapus">
                                        <span class="material-symbols-rounded" style="font-size: 1rem; margin: 0;">delete</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <span class="material-symbols-rounded" style="font-size: 4rem; color: #cbd5e0;">inventory_2</span>
                                    <p class="text-muted mt-3 mb-0">Belum ada data tipe mobil</p>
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
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.carstype.store') }}" enctype="multipart/form-data" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden;">
            @csrf
            <div class="modal-header gradient-blue text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">add_circle</span>
                    Tambah Tipe Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">text_fields</span>
                        Nama Tipe
                    </label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: SUV, Sedan, MPV" required style="border-radius: 10px; padding: 0.75rem;">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">image</span>
                        Gambar Tipe
                    </label>
                    <input type="file" name="image" class="form-control" accept="image/*" style="border-radius: 10px; padding: 0.75rem;">
                    <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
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
@foreach ($types as $type)
<!-- Modal Edit -->
<div class="modal fade" id="modalEdit{{ $type->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.carstype.update', $type->id) }}" enctype="multipart/form-data" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden;">
            @csrf
            @method('PUT')
            <div class="modal-header gradient-purple text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">edit</span>
                    Edit Tipe Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">text_fields</span>
                        Nama Tipe
                    </label>
                    <input type="text" name="name" class="form-control" value="{{ $type->name }}" required style="border-radius: 10px; padding: 0.75rem;">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">image</span>
                        Gambar Baru (Opsional)
                    </label>
                    @if ($type->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $type->image) }}" class="img-thumbnail" width="100" style="border-radius: 10px;">
                            <small class="d-block text-muted mt-1">Gambar saat ini</small>
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*" style="border-radius: 10px; padding: 0.75rem;">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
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
<div class="modal fade" id="modalDelete{{ $type->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.carstype.destroy', $type->id) }}" class="modal-content" style="border: none; border-radius: 15px; overflow: hidden;">
            @csrf
            @method('DELETE')
            <div class="modal-header gradient-orange text-white" style="border: none;">
                <h5 class="modal-title fw-semibold">
                    <span class="material-symbols-rounded">delete</span>
                    Hapus Tipe Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <span class="material-symbols-rounded" style="font-size: 5rem; color: #f59e0b;">warning</span>
                <h5 class="mt-3 mb-2">Apakah Anda yakin?</h5>
                <p class="text-muted mb-0">Anda akan menghapus tipe <strong class="text-dark">{{ $type->name }}</strong></p>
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


<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            confirmButtonColor: '#3085d6'
        });
    });
</script>
@endif

@if (session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33'
        });
    });
</script>
@endif

@endsection

