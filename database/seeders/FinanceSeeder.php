<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing expenses
        DB::table('expenses')->truncate();

        $now = Carbon::now();
        $startDate = $now->copy()->subDays(30);

        $this->command->info('Seeding Finance Data (Income & Expenses) for the last 30 days...');

        // 1. Seed Expenses
        $expenseCategories = [
            'Bahan Baku' => ['Belanja Sayur', 'Beli Daging Ayam', 'Stok Beras 25kg', 'Bumbu Dapur'],
            'Operasional' => ['Bayar Listrik', 'Pulsa & Kuota', 'Sabun Cuci Piring', 'Plastik Pembungkus'],
            'Gaji' => ['Gaji Koki', 'Gaji Pelayan', 'Bonus Harian'],
            'Lainnya' => ['Parkir Toko', 'Perbaikan Kran Air']
        ];

        for ($date = $startDate->copy(); $date <= $now; $date->addDay()) {
            // Daily Raw Material Expense
            Expense::create([
                'description' => $expenseCategories['Bahan Baku'][array_rand($expenseCategories['Bahan Baku'])],
                'amount' => rand(150000, 450000),
                'category' => 'Bahan Baku',
                'date' => $date->toDateString(),
            ]);

            // Random Operasional Expense (every 3 days)
            if ($date->day % 3 == 0) {
                Expense::create([
                    'description' => $expenseCategories['Operasional'][array_rand($expenseCategories['Operasional'])],
                    'amount' => rand(25000, 100000),
                    'category' => 'Operasional',
                    'date' => $date->toDateString(),
                ]);
            }

            // Monthly Fixed Expenses
            if ($date->day == 1) {
                // Listrik
                Expense::create([
                    'description' => 'Tagihan Listrik Bulanan',
                    'amount' => 350000,
                    'category' => 'Operasional',
                    'date' => $date->toDateString(),
                ]);
                // Gaji (Simplification)
                Expense::create([
                    'description' => 'Gaji Karyawan',
                    'amount' => 4500000,
                    'category' => 'Gaji',
                    'date' => $date->toDateString(),
                ]);
            }
        }

        // 2. Ensure we have transactions for TODAY for the dashboard stats
        $menus = Menu::all();
        if ($menus->isNotEmpty()) {
            $numTransactions = rand(15, 30);
            for ($i = 0; $i < $numTransactions; $i++) {
                $numItems = rand(1, 3);
                $selectedMenus = $menus->random($numItems);
                $items = [];
                $total = 0;

                foreach ($selectedMenus as $menu) {
                    $qty = rand(1, 2);
                    $sub = $menu->price * $qty;
                    $items[] = ['id' => $menu->id, 'name' => $menu->name, 'price' => $menu->price, 'quantity' => $qty, 'subtotal' => $sub];
                    $total += $sub;
                }

                Transaction::create([
                    'total_amount' => $total,
                    'payment_method' => rand(0, 1) ? 'Tunai' : 'QRIS',
                    'items' => $items,
                    'source' => 'Warung',
                    'created_at' => $now->copy()->setHour(rand(8, 19))->setMinute(rand(0, 59)),
                ]);
            }
        }

        $this->command->info('Finance seeding completed successfully!');
    }
}
