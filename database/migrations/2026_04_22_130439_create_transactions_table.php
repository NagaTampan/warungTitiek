<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_amount', 12, 2); // Total duit yang diterima
            $table->enum('payment_method', ['Tunai', 'QRIS']); // Cara bayar
            $table->json('items'); // Daftar pesanan (snapshot nama & harga)
            $table->string('source')->default('Warung'); // Asal duit: Warung / Toko
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
