<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransactionHistorySeeder extends Seeder
{
    public function run()
    {
        // Clear existing transactions to avoid bloat during testing
        DB::table('transactions')->truncate();

        $menus = Menu::all();
        if ($menus->isEmpty()) {
            $this->command->error('No menus found. Please run MenuSeeder first.');
            return;
        }

        $startDate = Carbon::now()->subDays(35);
        $endDate = Carbon::now();

        $this->command->info('Seeding transaction history for the last 35 days...');

        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            // Determine day-based volume
            $baseVolume = 25; // Transactions per day
            
            // Multipliers
            $multiplier = 1.0;
            if ($date->isWeekend()) $multiplier *= 1.4;
            if ($date->day >= 1 && $date->day <= 5) $multiplier *= 1.5; // Gajian
            if ($date->day >= 25) $multiplier *= 0.8; // Tanggal Tua
            
            $numTransactions = (int)($baseVolume * $multiplier * rand(8, 12) / 10);

            for ($i = 0; $i < $numTransactions; $i++) {
                $numItems = rand(1, 4);
                $selectedMenus = $menus->random($numItems);
                
                $items = [];
                $totalAmount = 0;

                foreach ($selectedMenus as $menu) {
                    $qty = rand(1, 3);
                    $subtotal = $menu->price * $qty;
                    
                    $items[] = [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'price' => $menu->price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal
                    ];
                    
                    $totalAmount += $subtotal;
                }

                // Randomize time of transaction
                $transactionTime = $date->copy()
                    ->setHour(rand(8, 20))
                    ->setMinute(rand(0, 59))
                    ->setSecond(rand(0, 59));

                Transaction::create([
                    'total_amount' => $totalAmount,
                    'payment_method' => rand(0, 1) ? 'Tunai' : 'QRIS',
                    'items' => $items,
                    'source' => 'Warung',
                    'created_at' => $transactionTime,
                    'updated_at' => $transactionTime,
                ]);
            }
        }

        $this->command->info('Seeding completed!');
    }
}
