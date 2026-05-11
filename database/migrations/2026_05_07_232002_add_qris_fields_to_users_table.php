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
        Schema::table('users', function (Blueprint $table) {
            $table->string('warung_name')->nullable()->after('name');
            $table->string('qris_id')->nullable()->after('warung_name');
            $table->string('qris_path')->nullable()->after('qris_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['warung_name', 'qris_id', 'qris_path']);
        });
    }
};
