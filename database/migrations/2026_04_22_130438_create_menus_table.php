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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lauk (misal: Nasi Rames)
            $table->decimal('price', 12, 2); // Harga dalam Rupiah
            $table->string('image')->nullable(); // Path foto menu
            $table->string('category')->default('Warung'); // Warung atau Kelontong
            $table->boolean('is_active')->default(true); // Masih bisa dipesan atau tidak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
