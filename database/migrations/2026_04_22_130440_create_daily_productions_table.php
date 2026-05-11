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
        Schema::create('daily_productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained(); // Link ke menu apa
            $table->date('production_date'); // Tanggal masaknya
            $table->integer('predicted_portions'); // Porsi saran sistem
            $table->integer('actual_portions')->nullable(); // Porsi pilihan Pak Wagimin
            $table->boolean('is_cooked')->default(false); // Sudah masak (Centang hijau)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_productions');
    }
};
