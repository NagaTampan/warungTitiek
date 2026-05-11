<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardStats extends Component
{
    public $stats = [];
    public $bestSellers = [];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Omzet & Transaksi
        $todayTransactions = Transaction::whereDate('created_at', $today)->get();
        $yesterdayOmzet = Transaction::whereDate('created_at', $yesterday)->sum('total_amount');

        $totalOmzet = $todayTransactions->sum('total_amount');
        $totalTrx = $todayTransactions->count();
        $avgTrx = $totalTrx > 0 ? $totalOmzet / $totalTrx : 0;

        // 2. Tren % vs Kemarin
        $diff = $totalOmzet - $yesterdayOmzet;
        $trend = $yesterdayOmzet > 0 ? ($diff / $yesterdayOmzet) * 100 : 0;

        // 3. Payment Methods
        $cashTotal = $todayTransactions->where('payment_method', 'Tunai')->sum('total_amount');
        $qrisTotal = $todayTransactions->where('payment_method', 'QRIS')->sum('total_amount');
        
        $cashPct = $totalOmzet > 0 ? ($cashTotal / $totalOmzet) * 100 : 0;
        $qrisPct = $totalOmzet > 0 ? ($qrisTotal / $totalOmzet) * 100 : 0;

        $this->stats = [
            'total_omzet' => $totalOmzet,
            'total_trx' => $totalTrx,
            'avg_trx' => $avgTrx,
            'trend' => $trend,
            'cash_total' => $cashTotal,
            'qris_total' => $qrisTotal,
            'cash_pct' => $cashPct,
            'qris_pct' => $qrisPct,
            'date_str' => $today->translatedFormat('l, j F'),
        ];

        // 4. Best Sellers (Parsing JSON items)
        $itemsMap = [];
        foreach ($todayTransactions as $trx) {
            $items = $trx->items; // Casted as array in model
            if (is_array($items)) {
                foreach ($items as $item) {
                    $name = $item['name'] ?? 'Unknown';
                    $qty = $item['quantity'] ?? 1;
                    $price = $item['price'] ?? 0;

                    if (!isset($itemsMap[$name])) {
                        $itemsMap[$name] = [
                            'name' => $name,
                            'qty' => 0,
                            'total' => 0,
                            'icon' => $this->getEmoji($name)
                        ];
                    }
                    $itemsMap[$name]['qty'] += $qty;
                    $itemsMap[$name]['total'] += ($qty * $price);
                }
            }
        }

        // Sort and Take Top 5
        uasort($itemsMap, function($a, $b) {
            return $b['qty'] <=> $a['qty'];
        });

        $maxQty = count($itemsMap) > 0 ? max(array_column($itemsMap, 'qty')) : 1;
        $this->bestSellers = array_slice(array_map(function($item) use ($maxQty) {
            $item['pct'] = ($item['qty'] / $maxQty) * 100;
            return $item;
        }, $itemsMap), 0, 5);
    }

    private function getEmoji($name)
    {
        $emojis = [
            'Nasi' => '🍚', 'Mie' => '🍜', 'Ayam' => '🍗', 'Es' => '🥤', 
            'Teh' => '🍵', 'Kopi' => '☕', 'Soto' => '🥣', 'Goreng' => '🍳',
            'Sate' => '🍢', 'Bakso' => '🍡', 'Jus' => '🍹', 'Roti' => '🍞'
        ];
        foreach ($emojis as $key => $emoji) {
            if (stripos($name, $key) !== false) return $emoji;
        }
        return '🍴';
    }

    public function render()
    {
        return view('livewire.dashboard-stats');
    }
}
