@extends('layouts.dashboard')

@section('title', 'Pembayaran Booking')

@section('content')
<div class="container-fluid py-1 pt-1">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Pembayaran Booking</h5>
                </div>
                <div class="card-body">
                    <p><strong>Mobil:</strong> {{ $booking->car->brand }} - {{ $booking->car->name }}</p>
                    <p><strong>Durasi:</strong> {{ $booking->duration_days }} hari</p>
                    <p><strong>Total Harga:</strong> Rp{{ number_format($booking->car->price * $booking->duration_days, 0, ',', '.') }}</p>

                    <div class="d-grid mt-4">
                        <button id="pay-button" class="btn btn-success btn-lg shadow-sm">
                            <i class="fas fa-credit-card me-2"></i> Bayar Sekarang
                        </button>
                    </div>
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
