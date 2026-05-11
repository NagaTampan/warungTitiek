<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\Transaction;
use App\Models\DailyProduction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Budi
        if (!User::where('email', 'budi@warung.com')->exists()) {
            User::create([
                'name' => 'Budi',
                'email' => 'budi@warung.com',
                'password' => Hash::make('password'),
            ]);
        }

        // 2. Create Menus
        $menus = [
            ['name' => 'Ayam Goreng', 'price' => 12000, 'category' => 'Lauk'],
            ['name' => 'Ikan Bakar', 'price' => 15000, 'category' => 'Lauk'],
            ['name' => 'Sayur Lodeh', 'price' => 5000, 'category' => 'Sayur'],
            ['name' => 'Nasi Rames', 'price' => 15000, 'category' => 'Paket'],
            ['name' => 'Es Teh', 'price' => 4000, 'category' => 'Minuman'],
            ['name' => 'Es Jeruk', 'price' => 5000, 'category' => 'Minuman'],
        ];

        foreach ($menus as $m) {
            Menu::updateOrCreate(['name' => $m['name']], $m);
        }

        // 3. Create Daily Productions for Today
        $today = Carbon::today();
        $ayamGoreng = Menu::where('name', 'Ayam Goreng')->first();
        $ikanBakar = Menu::where('name', 'Ikan Bakar')->first();
        $sayurLodeh = Menu::where('name', 'Sayur Lodeh')->first();

        DailyProduction::updateOrCreate(
            ['menu_id' => $ayamGoreng->id, 'production_date' => $today],
            ['predicted_portions' => 20, 'actual_portions' => 20, 'is_cooked' => true]
        );
        DailyProduction::updateOrCreate(
            ['menu_id' => $ikanBakar->id, 'production_date' => $today],
            ['predicted_portions' => 15, 'actual_portions' => 15, 'is_cooked' => true]
        );
        DailyProduction::updateOrCreate(
            ['menu_id' => $sayurLodeh->id, 'production_date' => $today],
            ['predicted_portions' => 12, 'actual_portions' => 12, 'is_cooked' => false]
        );

        // 4. Create Transactions for Today (More data for pagination)
        $methods = ['Tunai', 'QRIS'];
        $menuItems = Menu::all();
        
        for ($i = 0; $i < 25; $i++) {
            $randomMenu = $menuItems->random();
            $qty = rand(1, 3);
            $total = $randomMenu->price * $qty;
            
            Transaction::create([
                'total_amount' => $total,
                'payment_method' => $methods[array_rand($methods)],
                'items' => json_encode([['name' => $randomMenu->name, 'price' => $randomMenu->price]]),
                'created_at' => Carbon::today()->setHour(rand(8, 17))->setMinute(rand(0, 59)),
            ]);
        }


        // 5. Create Ingredients for Stock Alert
        Ingredient::updateOrCreate(
            ['name' => 'Beras'],
            ['stock' => 5, 'threshold' => 10, 'unit' => 'kg']
        );
        Ingredient::updateOrCreate(
            ['name' => 'Minyak Goreng'],
            ['stock' => 20, 'threshold' => 5, 'unit' => 'liter']
        );
    }
}
