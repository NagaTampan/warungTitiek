<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambahkan category_id (nullable dulu)
        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade')->after('id');
        });

        // 2. Pindahkan data dari string category ke tabel categories
        $menus = DB::table('menus')->get();
        foreach ($menus as $menu) {
            $categoryName = $menu->category ?? 'Lainnya';
            $category = DB::table('categories')->where('name', $categoryName)->first();
            
            if (!$category) {
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => $categoryName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $categoryId = $category->id;
            }

            DB::table('menus')->where('id', $menu->id)->update(['category_id' => $categoryId]);
        }

        // 3. Hapus kolom category lama
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('category')->nullable()->after('image');
        });

        $menus = DB::table('menus')->get();
        foreach ($menus as $menu) {
            $category = DB::table('categories')->where('id', $menu->category_id)->first();
            if ($category) {
                DB::table('menus')->where('id', $menu->id)->update(['category' => $category->name]);
            }
        }

        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};
