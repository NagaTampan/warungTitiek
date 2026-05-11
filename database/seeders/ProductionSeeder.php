<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\DailyProduction;
use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Ingredients
        $ingredients = [
            ['name' => 'Beras Cianjur', 'unit' => 'kg', 'stock' => 25.5, 'threshold' => 10],
            ['name' => 'Telur Ayam', 'unit' => 'butir', 'stock' => 120, 'threshold' => 30],
            ['name' => 'Minyak Goreng', 'unit' => 'liter', 'stock' => 5, 'threshold' => 10], // Low stock!
            ['name' => 'Tempe Papan', 'unit' => 'pcs', 'stock' => 8, 'threshold' => 15],  // Low stock!
            ['name' => 'Cabai Merah', 'unit' => 'kg', 'stock' => 2.5, 'threshold' => 5],   // Low stock!
            ['name' => 'Daging Ayam', 'unit' => 'kg', 'stock' => 15, 'threshold' => 5],
            ['name' => 'Sayur Bayam', 'unit' => 'ikat', 'stock' => 4, 'threshold' => 10], // Low stock!
        ];

        foreach ($ingredients as $ing) {
            Ingredient::create($ing);
        }

        // 2. Seed Daily Production (For Today)
        $menus = Menu::all();
        
        if ($menus->count() > 0) {
            // Target masak Nasi Rames
            DailyProduction::create([
                'menu_id' => $menus->where('name', 'Nasi Rames Biasa')->first()->id ?? $menus->first()->id,
                'predicted_portions' => 50,
                'actual_portions' => 32,
                'production_date' => now(),
                'is_cooked' => true,
            ]);

            // Target masak Ayam Goreng
            DailyProduction::create([
                'menu_id' => $menus->where('name', 'Ayam Goreng Lengkuas')->first()->id ?? $menus->first()->id,
                'predicted_portions' => 30,
                'actual_portions' => 28,
                'production_date' => now(),
                'is_cooked' => true,
            ]);

            // Target masak sayur
            DailyProduction::create([
                'menu_id' => $menus->where('category', 'Sayuran')->first()->id ?? $menus->first()->id,
                'predicted_portions' => 20,
                'actual_portions' => 15,
                'production_date' => now(),
                'is_cooked' => false,
            ]);
        }
    }
}
