<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            ['nama' => 'Bawang Merah', 'kategori' => 'bumbu', 'stok' => 0.5, 'satuan' => 'kg', 'min' => 1],
            ['nama' => 'Bawang Putih', 'kategori' => 'bumbu', 'stok' => 0.3, 'satuan' => 'kg', 'min' => 0.5],
            ['nama' => 'Cabai Merah', 'kategori' => 'bumbu', 'stok' => 0, 'satuan' => 'kg', 'min' => 0.5],
            ['nama' => 'Kemiri', 'kategori' => 'bumbu', 'stok' => 200, 'satuan' => 'gr', 'min' => 100],
            ['nama' => 'Kunyit', 'kategori' => 'bumbu', 'stok' => 150, 'satuan' => 'gr', 'min' => 50],
            ['nama' => 'Ayam', 'kategori' => 'protein', 'stok' => 3, 'satuan' => 'kg', 'min' => 2],
            ['nama' => 'Telur', 'kategori' => 'protein', 'stok' => 24, 'satuan' => 'buah', 'min' => 12],
            ['nama' => 'Tempe', 'kategori' => 'protein', 'stok' => 0, 'satuan' => 'kg', 'min' => 1],
            ['nama' => 'Tahu', 'kategori' => 'protein', 'stok' => 10, 'satuan' => 'buah', 'min' => 6],
            ['nama' => 'Daging Sapi', 'kategori' => 'protein', 'stok' => 1.5, 'satuan' => 'kg', 'min' => 1],
            ['nama' => 'Bayam', 'kategori' => 'sayur', 'stok' => 2, 'satuan' => 'ikat', 'min' => 3],
            ['nama' => 'Kangkung', 'kategori' => 'sayur', 'stok' => 0, 'satuan' => 'ikat', 'min' => 2],
            ['nama' => 'Tomat', 'kategori' => 'sayur', 'stok' => 1, 'satuan' => 'kg', 'min' => 0.5],
            ['nama' => 'Wortel', 'kategori' => 'sayur', 'stok' => 2, 'satuan' => 'kg', 'min' => 1],
            ['nama' => 'Kol', 'kategori' => 'sayur', 'stok' => 1, 'satuan' => 'buah', 'min' => 1],
            ['nama' => 'Beras', 'kategori' => 'kering', 'stok' => 25, 'satuan' => 'kg', 'min' => 5],
            ['nama' => 'Mie Kering', 'kategori' => 'kering', 'stok' => 3, 'satuan' => 'bungkus', 'min' => 5],
            ['nama' => 'Garam', 'kategori' => 'kering', 'stok' => 500, 'satuan' => 'gr', 'min' => 200],
            ['nama' => 'Gula Pasir', 'kategori' => 'kering', 'stok' => 2, 'satuan' => 'kg', 'min' => 1],
            ['nama' => 'Minyak Goreng', 'kategori' => 'kering', 'stok' => 1, 'satuan' => 'liter', 'min' => 2],
            ['nama' => 'Es Batu', 'kategori' => 'minuman', 'stok' => 10, 'satuan' => 'kg', 'min' => 5],
            ['nama' => 'Teh Celup', 'kategori' => 'minuman', 'stok' => 2, 'satuan' => 'bungkus', 'min' => 3],
            ['nama' => 'Gula Merah', 'kategori' => 'minuman', 'stok' => 1, 'satuan' => 'kg', 'min' => 0.5],
            ['nama' => 'Kopi Bubuk', 'kategori' => 'minuman', 'stok' => 0, 'satuan' => 'bungkus', 'min' => 2],
        ];

        foreach ($ingredients as $i) {
            \App\Models\Ingredient::updateOrCreate(
                ['name' => $i['nama']],
                [
                    'category' => $i['kategori'],
                    'stock' => $i['stok'],
                    'unit' => $i['satuan'],
                    'threshold' => $i['min'],
                ]
            );
        }
    }
}
