@extends('layouts.dashboard')

@section('title', 'Form Booking Mobil')

@section('content')

<style>
.booking-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 20px 20px 0 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.booking-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}
.booking-header h5 {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.booking-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    background: white;
}
.booking-body {
    padding: 2rem;
}
.form-label {
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
}
.form-label .material-symbols-rounded {
    font-size: 1.1rem;
    color: #667eea;
}
.form-control {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.875rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}
.form-control:read-only {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    font-weight: 600;
    color: #2d3748;
}
.car-info-badge {
    background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
    border: none;
    border-left: 4px solid #667eea;
    padding: 1.25rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}
.car-info-badge strong {
    color: #667eea;
    font-size: 1.1rem;
    display: block;
    margin-bottom: 0.25rem;
}
.car-info-badge .price {
    color: #718096;
    font-size: 0.95rem;
}
.btn-confirm {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 0.875rem 2.5rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}
.btn-confirm:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    color: white;
}
.btn-back-modern {
    background: white;
    border: 2px solid #e2e8f0;
    color: #4a5568;
    padding: 0.875rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}
.btn-back-modern:hover {
    border-color: #667eea;
    color: #667eea;
    transform: translateX(-5px);
}
.form-section {
    margin-bottom: 1.5rem;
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
    content: '\2715';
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
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="booking-card">
                <div class="booking-header">
                    <h5>
                        <span class="material-symbols-rounded" style="font-size: 1.5rem;">calendar_month</span>
                        Form Booking Mobil
                    </h5>
                </div>
                <div class="booking-body">
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444; margin-bottom: 1.5rem;">
                            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">cancel</span> Gagal!</strong> 
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444; margin-bottom: 1.5rem;">
                            <strong><span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">error</span> Terdapat Kesalahan:</strong>
                            <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('user.bookings.store') }}" method="POST">
                        @csrf

                        @if ($car)
                            <div class="car-info-badge">
                                <strong>
                                    <span class="material-symbols-rounded" style="font-size: 1.2rem; vertical-align: middle;">directions_car</span>
                                    {{ $car->brand }} - {{ $car->name }}
                                </strong>
                                <div class="price">Rp{{ number_format($car->price, 0, ',', '.') }} / hari</div>
                                <input type="hidden" name="car_id" value="{{ $car->id }}">
                            </div>
                        @else
                            <div class="form-section">
                                <label for="car_id" class="form-label">
                                    <span class="material-symbols-rounded">directions_car</span>
                                    Pilih Mobil
                                </label>
                                <select name="car_id" id="car_id" class="form-control @error('car_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Mobil --</option>
                                    {{-- ... (opsi dropdown jika tanpa car_id) ... --}}
                                </select>
                                @error('car_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="form-section">
                            <label for="nama" class="form-label">
                                <span class="material-symbols-rounded">person</span>
                                Nama Lengkap
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap Anda" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section">
                            <label for="no_telpon" class="form-label">
                                <span class="material-symbols-rounded">call</span>
                                Nomor Telepon
                            </label>
                            <input type="text" class="form-control @error('no_telpon') is-invalid @enderror" id="no_telpon" name="no_telpon" value="{{ old('no_telpon') }}" placeholder="08xxxxxxxxxx" required>
                            @error('no_telpon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label for="start_date" class="form-label">
                                        <span class="material-symbols-rounded">event</span>
                                        Tanggal Mulai Sewa
                                    </label>
                                    <input type="text" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" placeholder="Pilih tanggal mulai" required readonly>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label for="end_date" class="form-label">
                                        <span class="material-symbols-rounded">event</span>
                                        Tanggal Selesai Sewa
                                    </label>
                                    <input type="text" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}" placeholder="Pilih tanggal selesai" required readonly>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 justify-content-end mt-4">
                            @if ($car)
                                <a href="{{ env('APP_FRONTEND_URL') }}/car/{{ $car->id }}" class="btn-back-modern">
                                    <span class="material-symbols-rounded" style="font-size: 1.2rem;">arrow_back</span>
                                    Kembali
                                </a>
                            @endif
                            <button type="submit" class="btn-confirm">
                                <span class="material-symbols-rounded" style="font-size: 1.2rem;">check_circle</span>
                                Konfirmasi Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const submitButton = document.querySelector('.btn-confirm');
    const carId = {{ $car ? $car->id : 'null' }};
    let bookedDates = [];
    let startPicker, endPicker;

    console.log('Initializing date pickers for car ID:', carId);

    if (!carId) return;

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
        const originalHtml = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="material-symbols-rounded" style="font-size: 1.2rem;">hourglass_empty</span> Mengecek...';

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
            submitButton.disabled = !data.available;
            submitButton.innerHTML = originalHtml;

            if (!data.available) {
                // Show warning message
                const alertHtml = `
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong><span class="material-symbols-rounded" style="font-size: 1rem; vertical-align: middle;">warning</span> Perhatian!</strong> 
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                
                // Remove existing warning if any
                const existingWarning = document.querySelector('.alert-warning');
                if (existingWarning) {
                    existingWarning.remove();
                }
                
                // Insert warning after error alert or at the top of form
                const form = document.querySelector('form');
                form.insertAdjacentHTML('afterbegin', alertHtml);
            } else {
                // Remove warning if dates are available
                const existingWarning = document.querySelector('.alert-warning');
                if (existingWarning) {
                    existingWarning.remove();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitButton.disabled = false;
            submitButton.innerHTML = originalHtml;
        });
    }
});
</script>
@endpush

@endsection