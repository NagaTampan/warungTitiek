<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Nasi Rames',
                'price' => 15000,
                'category' => 'Lauk Utama',
                'is_active' => true,
            ],
            [
                'name' => 'Ayam Goreng',
                'price' => 12000,
                'category' => 'Lauk Utama',
                'is_active' => true,
            ],
            [
                'name' => 'Ikan Bakar',
                'price' => 18000,
                'category' => 'Lauk Utama',
                'is_active' => true,
            ],
            [
                'name' => 'Sayur Lodeh',
                'price' => 5000,
                'category' => 'Sayuran',
                'is_active' => true,
            ],
            [
                'name' => 'Sayur Asem',
                'price' => 5000,
                'category' => 'Sayuran',
                'is_active' => true,
            ],
            [
                'name' => 'Es Teh Manis',
                'price' => 4000,
                'category' => 'Minuman',
                'is_active' => true,
            ],
            [
                'name' => 'Es Jeruk',
                'price' => 6000,
                'category' => 'Minuman',
                'is_active' => true,
            ],
            [
                'name' => 'Tempe Goreng',
                'price' => 2000,
                'category' => 'Gorengan',
                'is_active' => true,
            ],
            [
                'name' => 'Bakwan',
                'price' => 2000,
                'category' => 'Gorengan',
                'is_active' => true,
            ],
            [
                'name' => 'Telur Balado',
                'price' => 5000,
                'category' => 'Lauk Utama',
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
