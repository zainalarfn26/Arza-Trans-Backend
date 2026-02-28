
@extends('layouts.dashboard')

@section('title', 'Detail Mobil')

@section('content')

<style>
.detail-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    background: white;
}
.carousel-modern {
    border-radius: 15px;
    overflow: hidden;
}
.carousel-modern img {
    height: 380px;
    object-fit: cover;
}
.detail-section {
    padding: 1.75rem;
}
.car-main-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
}
.car-brand-tag {
    display: inline-block;
    padding: 0.4rem 1.2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 1rem;
}
.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem;
    margin-bottom: 0.75rem;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
}
.info-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}
.info-item .material-symbols-rounded {
    font-size: 1.5rem;
    color: #667eea;
}
.info-label {
    font-weight: 600;
    color: #718096;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}
.info-value {
    font-weight: 700;
    color: #2d3748;
    font-size: 1rem;
}
.price-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.25rem;
    border-radius: 15px;
    margin: 1.5rem 0;
}
.price-box .price-amount {
    font-size: 2rem;
    font-weight: 700;
}
.price-box .price-period {
    font-size: 0.95rem;
    opacity: 0.9;
}
.description-box {
    background: #f8f9fa;
    padding: 1.25rem;
    border-radius: 12px;
    border-left: 4px solid #667eea;
}
.btn-booking {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.btn-booking:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    color: white;
}
.btn-back {
    background: white;
    border: 2px solid #e2e8f0;
    color: #4a5568;
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-back:hover {
    border-color: #667eea;
    color: #667eea;
    transform: translateX(-5px);
}
.gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.gradient-green {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
</style>

<div class="container-fluid py-4">
    <!-- Back Button -->
    <a href="{{ route('user.cars.index') }}" class="btn btn-back mb-4">
        <span class="material-symbols-rounded" style="vertical-align: middle; font-size: 1.2rem;">arrow_back</span>
        Kembali
    </a>

    <!-- Detail Card -->
    <div class="detail-card">
        <div class="row g-0">
            <!-- Kolom Gambar -->
            <div class="col-md-6">
                @if(!empty($car->images) && count($car->images) > 0)
                    <div id="carouselImages" class="carousel slide carousel-modern" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($car->images as $index => $image)
                                <button type="button" data-bs-target="#carouselImages" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($car->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image) }}" class="d-block w-100" alt="{{ $car->name }}">
                                </div>
                            @endforeach
                        </div>
                        @if(count($car->images) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselImages" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselImages" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>
                @else
                    <img src="https://via.placeholder.com/600x450/667eea/ffffff?text=No+Image" class="w-100">
                @endif
            </div>

            <!-- Kolom Detail -->
            <div class="col-md-6 detail-section">
                <span class="car-brand-tag">{{ $car->brand }}</span>
                <h1 class="car-main-title">{{ $car->name }}</h1>
                
                <!-- Info Grid -->
                <div class="row">
                    <div class="col-6">
                        <div class="info-item">
                            <span class="material-symbols-rounded">category</span>
                            <div>
                                <div class="info-label">TIPE</div>
                                <div class="info-value">{{ $car->type->name ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="material-symbols-rounded">calendar_today</span>
                            <div>
                                <div class="info-label">TAHUN</div>
                                <div class="info-value">{{ $car->year }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="material-symbols-rounded">
                        @php
                            $statusIcon = match($car->status) {
                                'available' => 'check_circle',
                                'rented' => 'cancel',
                                'maintenance' => 'build_circle',
                                default => 'help_circle',
                            };
                        @endphp
                        {{ $statusIcon }}
                    </span>
                    <div style="flex: 1;">
                        <div class="info-label">STATUS</div>
                        @php
                            $statusConfig = match($car->status) {
                                'available' => ['class' => 'bg-success', 'text' => 'Tersedia'],
                                'rented' => ['class' => 'bg-danger', 'text' => 'Disewa'],
                                'maintenance' => ['class' => 'bg-warning text-dark', 'text' => 'Maintenance'],
                                default => ['class' => 'bg-secondary', 'text' => ucfirst($car->status)],
                            };
                        @endphp
                        <span class="badge {{ $statusConfig['class'] }}" style="padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600;">
                            {{ $statusConfig['text'] }}
                        </span>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="price-box">
                    <div style="opacity: 0.9; margin-bottom: 0.5rem;">Harga Sewa</div>
                    <div class="price-amount">Rp{{ number_format($car->price, 0, ',', '.') }}</div>
                    <div class="price-period">per hari</div>
                </div>

                <!-- Description -->
                @if($car->description)
                <div class="description-box">
                    <div class="info-label mb-2">
                        <span class="material-symbols-rounded" style="vertical-align: middle; font-size: 1.2rem;">description</span>
                        DESKRIPSI
                    </div>
                    <p class="mb-0" style="color: #4a5568; line-height: 1.6;">{{ $car->description }}</p>
                </div>
                @endif

                <!-- Booking Button -->
                <button class="btn btn-booking mt-4" data-bs-toggle="modal" data-bs-target="#bookingModal" 
                        {{ $car->status !== 'available' ? 'disabled' : '' }}>
                    <span class="material-symbols-rounded" style="font-size: 1.2rem;">calendar_add_on</span>
                    {{ $car->status === 'available' ? 'Booking Sekarang' : 'Mobil Tidak Tersedia' }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Booking -->
<style>
.modal-booking .modal-content {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}
.modal-booking .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 1.75rem 2rem;
    position: relative;
    overflow: hidden;
}
.modal-booking .modal-header::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -5%;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}
.modal-booking .modal-title {
    font-size: 1.3rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.modal-booking .modal-body {
    padding: 2rem;
}
.modal-booking .car-info-alert {
    background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
    border: none;
    border-left: 4px solid #667eea;
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1.5rem;
}
.modal-booking .car-info-alert strong {
    color: #667eea;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.modal-booking .car-info-alert .price-info {
    color: #4a5568;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    font-weight: 600;
}
.modal-booking .form-label {
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}
.modal-booking .form-label .material-symbols-rounded {
    font-size: 1.1rem;
    color: #667eea;
}
.modal-booking .form-control {
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}
.modal-booking .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}
.modal-booking .modal-footer {
    border: none;
    background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);
    padding: 1.5rem 2rem;
}
.modal-booking .btn-cancel {
    background: white;
    border: 2px solid #e2e8f0;
    color: #4a5568;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}
.modal-booking .btn-cancel:hover {
    border-color: #cbd5e0;
    background: #f7fafc;
}
.modal-booking .btn-submit {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
}
.modal-booking .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
}

/* Flatpickr Custom Styling */
.flatpickr-day.booked {
    background: #fee2e2 !important;
    color: #dc2626 !important;
    border-color: #fca5a5 !important;
    position: relative;
    cursor: not-allowed !important;
}
.flatpickr-day.booked:hover {
    background: #fecaca !important;
    color: #dc2626 !important;
}
.flatpickr-day.booked::after {
    content: '✕';
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 10px;
    color: #dc2626;
    font-weight: bold;
}
.flatpickr-calendar {
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    border-radius: 12px !important;
    border: none !important;
}
.flatpickr-months {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px 12px 0 0;
}
.flatpickr-current-month {
    color: white !important;
}
.flatpickr-weekday {
    color: #667eea;
    font-weight: 600;
}
.flatpickr-day.selected {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border-color: #667eea !important;
}

/* Reviews Section */
.reviews-section {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    margin-top: 2rem;
}
.rating-summary {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    padding: 2rem;
    border-radius: 15px;
    text-align: center;
}
.rating-number {
    font-size: 3.5rem;
    font-weight: 700;
    color: #f59e0b;
    line-height: 1;
}
.review-card {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 12px;
    border-left: 4px solid #fbbf24;
    margin-bottom: 1rem;
}
.review-stars {
    color: #fbbf24;
    font-size: 1.1rem;
}
.rating-bar {
    height: 8px;
    background: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}
.rating-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
    transition: width 0.3s ease;
}
</style>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="rating-summary">
                    <div class="rating-number">{{ number_format($averageRating, 1) }}</div>
                    <div class="my-2">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="material-symbols-rounded" style="color: {{ $i <= round($averageRating) ? '#f59e0b' : '#e5e7eb' }}; font-size: 1.5rem;">star</span>
                        @endfor
                    </div>
                    <p style="margin: 0; color: #92400e; font-weight: 600;">{{ $totalReviews }} Review</p>
                </div>

                <!-- Rating Distribution -->
                <div class="mt-4">
                    @foreach($ratingDistribution as $stars => $count)
                        <div class="d-flex align-items-center mb-2">
                            <span style="width: 60px; color: #4a5568; font-weight: 600;">{{ $stars }} <span class="material-symbols-rounded" style="font-size: 0.9rem; vertical-align: middle; color: #fbbf24;">star</span></span>
                            <div class="rating-bar flex-grow-1 mx-2">
                                <div class="rating-bar-fill" style="width: {{ $totalReviews > 0 ? ($count / $totalReviews * 100) : 0 }}%"></div>
                            </div>
                            <span style="width: 40px; text-align: right; color: #6b7280; font-size: 0.9rem;">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-8">
                <h5 style="font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span class="material-symbols-rounded" style="color: #fbbf24;">reviews</span>
                    Review dari Customer
                </h5>

                @forelse($car->reviews as $review)
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <strong style="color: #2d3748;">{{ $review->user->name }}</strong>
                                <div class="review-stars mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="material-symbols-rounded" style="font-size: 1rem;">{{ $i <= $review->rating ? 'star' : 'star_outline' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <small style="color: #6b7280;">{{ $review->created_at->diffForHumans() }}</small>
                        </div>
                        @if($review->comment)
                            <p style="margin: 0; color: #4a5568; line-height: 1.6;">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <div style="text-align: center; padding: 3rem 2rem; background: #f8f9fa; border-radius: 12px;">
                        <span class="material-symbols-rounded" style="font-size: 3rem; color: #cbd5e0;">rate_review</span>
                        <p style="margin-top: 1rem; color: #6b7280;">Belum ada review untuk mobil ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-booking" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('user.bookings.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span class="material-symbols-rounded" style="font-size: 1.75rem;">calendar_month</span>
                    Form Booking Mobil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 10px; margin-bottom: 1rem;">
                        <strong><span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">error</span> Kesalahan:</strong>
                        <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem; font-size: 0.9rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <div class="car-info-alert">
                    <strong>
                        <span class="material-symbols-rounded" style="font-size: 1.2rem;">directions_car</span>
                        {{ $car->brand }} {{ $car->name }}
                    </strong>
                    <div class="price-info">
                        <span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">payments</span>
                        Rp{{ number_format($car->price, 0, ',', '.') }}/hari
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <span class="material-symbols-rounded">person</span>
                        Nama Lengkap
                    </label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <span class="material-symbols-rounded">call</span>
                        No. Telepon
                    </label>
                    <input type="text" name="no_telpon" class="form-control" placeholder="Contoh: 08123456789" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <span class="material-symbols-rounded">event</span>
                            Tanggal Mulai
                        </label>
                        <input type="text" name="start_date" id="modal_start_date" class="form-control" placeholder="Pilih tanggal mulai" required readonly>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <span class="material-symbols-rounded">event</span>
                            Tanggal Selesai
                        </label>
                        <input type="text" name="end_date" id="modal_end_date" class="form-control" placeholder="Pilih tanggal selesai" required readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                    <span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">close</span>
                    Batal
                </button>
                <button class="btn-submit" type="submit">
                    <span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">check_circle</span>
                    Konfirmasi Booking
                </button>
            </div>
        </form>
    </div>
</div>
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

<!-- Auto open modal if validation errors -->
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
        bookingModal.show();
    });
</script>
@endif

<!-- Flatpickr Date Picker with Booked Dates -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('modal_start_date');
    const endDateInput = document.getElementById('modal_end_date');
    const submitButton = document.querySelector('.btn-submit');
    const carId = {{ $car->id }};
    let bookedDates = [];
    let startPicker, endPicker;

    console.log('Initializing modal date pickers for car ID:', carId);

    // Fetch booked dates untuk mobil ini
    fetch(`/user/cars/${carId}/booked-dates`)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Booked dates loaded:', data.booked_dates);
            bookedDates = data.booked_dates || [];
            initializeDatePickers();
        })
        .catch(error => {
            console.error('Error loading booked dates:', error);
            bookedDates = [];
            initializeDatePickers();
        });

    function initializeDatePickers() {
        console.log('Initializing Flatpickr with booked dates:', bookedDates);
        
        // Initialize Flatpickr untuk start date
        startPicker = flatpickr(startDateInput, {
            minDate: 'today',
            dateFormat: 'Y-m-d',
            allowInput: false,
            onDayCreate: function(dObj, dStr, fp, dayElem) {
                const date = dayElem.dateObj;
                const dateStr = formatDate(date);
                
                if (bookedDates.includes(dateStr)) {
                    dayElem.classList.add('booked');
                    dayElem.setAttribute('title', 'Tanggal ini sudah dibooking');
                    console.log('Marking date as booked:', dateStr);
                }
            },
            disable: bookedDates.map(date => date),
            onChange: function(selectedDates, dateStr, instance) {
                if (dateStr && endPicker) {
                    endPicker.set('minDate', dateStr);
                }
                checkAvailability();
            }
        });

        // Initialize Flatpickr untuk end date
        endPicker = flatpickr(endDateInput, {
            minDate: 'today',
            dateFormat: 'Y-m-d',
            allowInput: false,
            onDayCreate: function(dObj, dStr, fp, dayElem) {
                const date = dayElem.dateObj;
                const dateStr = formatDate(date);
                
                if (bookedDates.includes(dateStr)) {
                    dayElem.classList.add('booked');
                    dayElem.setAttribute('title', 'Tanggal ini sudah dibooking');
                    console.log('Marking date as booked:', dateStr);
                }
            },
            disable: bookedDates.map(date => date),
            onChange: function(selectedDates, dateStr, instance) {
                checkAvailability();
            }
        });
        
        console.log('Flatpickr initialized successfully');
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function checkAvailability() {
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        if (!startDate || !endDate) {
            return;
        }

        // Disable button while checking
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">hourglass_empty</span> Mengecek...';

        fetch('{{ route('user.cars.checkAvailability') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                car_id: carId,
                start_date: startDate,
                end_date: endDate
            })
        })
        .then(response => response.json())
        .then(data => {
            submitButton.disabled = false;
            submitButton.innerHTML = '<span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">check_circle</span> Konfirmasi Booking';

            if (!data.available) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Mobil Tidak Tersedia',
                    text: data.message,
                    confirmButtonColor: '#667eea'
                });
                submitButton.disabled = true;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitButton.disabled = false;
            submitButton.innerHTML = '<span class="material-symbols-rounded" style="font-size: 1.1rem; vertical-align: middle;">check_circle</span> Konfirmasi Booking';
        });
    }
});
</script>
@endsection
