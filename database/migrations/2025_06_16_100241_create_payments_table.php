<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('order_id')->unique(); // untuk Midtrans dan referensi umum
            $table->enum('payment_method', ['midtrans', 'cash']); // metode pembayaran
            $table->string('payment_type')->nullable(); // credit_card, bank_transfer, dll (dari Midtrans)
            $table->string('transaction_status')->default('pending'); // pending, paid, failed, cancel, etc
            $table->decimal('amount', 12, 2); // jumlah yang dibayar
            $table->timestamp('paid_at')->nullable(); // kapan pembayaran diterima
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
