@extends('layouts.dashboard')

@section('title', 'Pembayaran Booking')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

<style>
.payment-container {
    max-width: 700px;
    margin: 2rem auto;
}
.payment-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    background: white;
}
.payment-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.payment-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}
.payment-header h5 {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.payment-header .material-symbols-rounded {
    font-size: 1.75rem;
}
.payment-body {
    padding: 2.5rem;
}
.car-info-section {
    background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
    padding: 1.5rem;
    border-radius: 15px;
    border-left: 4px solid #667eea;
    margin-bottom: 2rem;
}
.car-info-section h6 {
    color: #667eea;
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.info-detail {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.875rem;
    padding: 0.75rem;
    background: white;
    border-radius: 10px;
}
.info-detail .material-symbols-rounded {
    color: #667eea;
    font-size: 1.5rem;
}
.info-detail .label {
    color: #718096;
    font-size: 0.9rem;
    font-weight: 600;
    margin-right: 0.5rem;
}
.info-detail .value {
    color: #2d3748;
    font-weight: 700;
    font-size: 1.05rem;
}
.total-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.75rem;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}
.total-section::before {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}
.total-section .label {
    font-size: 1rem;
    opacity: 0.9;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}
.total-section .amount {
    font-size: 1.75rem;
    font-weight: 700;
}
.btn-pay-main {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    padding: 1rem 2.5rem;
    border-radius: 15px;
    font-weight: 700;
    font-size: 1rem;
    width: 100%;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
}
.btn-pay-main:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(16, 185, 129, 0.4);
}
.btn-pay-main .material-symbols-rounded {
    font-size: 1.5rem;
}
.payment-info-box {
    background: #f8f9fa;
    padding: 1.25rem;
    border-radius: 12px;
    border-left: 4px solid #f59e0b;
    margin-bottom: 2rem;
}
.payment-info-box p {
    margin: 0;
    color: #4a5568;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}
.payment-info-box .material-symbols-rounded {
    color: #f59e0b;
    font-size: 1.3rem;
}
.security-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: #718096;
    font-size: 0.9rem;
    margin-top: 1.5rem;
}
.security-badge .material-symbols-rounded {
    color: #10b981;
    font-size: 1.2rem;
}
</style>

<div class="container-fluid py-4">
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <h5>
                    <span class="material-symbols-rounded">credit_card</span>
                    Pembayaran Booking
                </h5>
            </div>
            <div class="payment-body">
                <!-- Car Info Section -->
                <div class="car-info-section">
                    <h6>
                        <span class="material-symbols-rounded">directions_car</span>
                        Detail Booking
                    </h6>
                    <div class="info-detail">
                        <span class="material-symbols-rounded">local_taxi</span>
                        <div>
                            <div class="label">Mobil</div>
                            <div class="value">{{ $booking->car->brand }} - {{ $booking->car->name }}</div>
                        </div>
                    </div>
                    <div class="info-detail">
                        <span class="material-symbols-rounded">schedule</span>
                        <div>
                            <div class="label">Durasi Sewa</div>
                            <div class="value">{{ $booking->duration_days }} Hari</div>
                        </div>
                    </div>
                    <div class="info-detail">
                        <span class="material-symbols-rounded">event</span>
                        <div>
                            <div class="label">Periode</div>
                            <div class="value">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="payment-info-box">
                    <p>
                        <span class="material-symbols-rounded">info</span>
                        <strong>Setelah klik tombol bayar, Anda akan diarahkan ke halaman pembayaran yang aman.</strong>
                    </p>
                </div>

                <!-- Total Section -->
                <div class="total-section">
                    <div class="label">
                        <span class="material-symbols-rounded">payments</span>
                        Total Pembayaran
                    </div>
                    <div class="amount">Rp{{ number_format($booking->car->price * $booking->duration_days, 0, ',', '.') }}</div>
                </div>

                <!-- Pay Button -->
                <button id="pay-button" class="btn-pay-main">
                    <span class="material-symbols-rounded">payment</span>
                    Bayar Sekarang
                </button>

                <!-- Security Badge -->
                <div class="security-badge">
                    <span class="material-symbols-rounded">verified_user</span>
                    Pembayaran 100% Aman & Terpercaya
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap.js -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                console.log("Pembayaran sukses (settlement):", result);
                fetch("{{ route('user.payments.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        booking_id: {{ $booking->id }},
                        order_id: result.order_id,
                        payment_type: result.payment_type,
                        transaction_status: result.transaction_status,
                        gross_amount: parseFloat(result.gross_amount)
                    })
                })
                .then(res => {
                    if (!res.ok) throw new Error("Gagal menyimpan pembayaran");
                    return res.json();
                })
                .then(() => {
                    window.location.href = "{{ route('user.bookings.index') }}?paid=success";
                })
                .catch(err => {
                    alert("Terjadi kesalahan saat menyimpan pembayaran.");
                    console.error("Fetch error:", err);
                });
            },
            onPending: function(result){
                alert("Pembayaran tertunda");
            },
            onError: function(result){
                alert("Pembayaran gagal");
            },
            onClose: function(){
                alert("Anda menutup popup pembayaran.");
            }
        });
    };
</script>
@endsection
