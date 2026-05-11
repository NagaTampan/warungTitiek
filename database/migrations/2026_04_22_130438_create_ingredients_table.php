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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama bahan (misal: Ayam)
            $table->decimal('stock', 10, 2); // Jumlah stok sekarang
            $table->string('unit'); // Satuan (Kg, Liter, dll)
            $table->decimal('threshold', 10, 2); // Batas minimum untuk peringatan merah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
