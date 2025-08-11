<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('brand')->nullable();
            // Relasi ke tabel cars_types
            $table->foreignId('cars_type_id')
                  ->nullable()
                  ->constrained('cars_types')
                  ->nullOnDelete()
                  ->onUpdate('cascade');
            $table->year('year')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->json('images')->nullable(); 

            $table->enum('status', ['available', 'rented', 'maintenance'])->nullable()->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
}
