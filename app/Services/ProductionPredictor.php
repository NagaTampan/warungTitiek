<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductionPredictor
{
    /**
     * Predict portions for a specific menu on a given date.
     * 
     * @param int $menuId
     * @param string|Carbon $date
     * @param array $factors ['weather' => 'hujan'|'cerah', 'is_promo' => bool]
     * @return int
     */
    public function getFactors($menuId, $date = null, $weather = 'cerah')
    {
        $date = $date ? Carbon::parse($date) : Carbon::today();
        $menu = Menu::find($menuId);
        $factors = [];

        if ($date->day >= 1 && $date->day <= 5) {
            $factors[] = "Gajian (x1.35)";
        }

        if ($date->day >= 25) {
            $factors[] = "Tgl Tua (x0.85)";
        }

        if ($date->isWeekend()) {
            $factors[] = "Weekend (x1.2)";
        }

        if ($weather === 'panas') {
            if ($menu->category_id == 2) $factors[] = "Cuaca Panas (x1.5)";
            elseif ($menu->category_id == 1) $factors[] = "Cuaca Panas (x0.95)";
        } elseif ($weather === 'hujan') {
            if ($menu->category_id == 2) $factors[] = "Hujan (x0.7)";
            elseif ($menu->category_id == 1) $factors[] = "Hujan (x0.85)";
        }

        if (empty($factors)) {
            $factors[] = "Tren Normal";
        }

        return $factors;
    }

    public function predict($menuId, $date = null, $factors = [])
    {
        $date = $date ? Carbon::parse($date) : Carbon::today();
        $menu = Menu::find($menuId);
        
        if (!$menu) return 0;

        // 1. Get Historical Averages
        $avgSameDay = $this->getAverageForDayOfWeek($menuId, $date);
        $avgRecent = $this->getAverageRecentDays($menuId, $date, 7);
        
        // 2. Base Prediction (Weighted Average)
        // Give 70% weight to same-day-of-week average, 30% to recent trend
        $basePrediction = ($avgSameDay * 0.7) + ($avgRecent * 0.3);
        
        // Fallback if no history
        if ($basePrediction <= 0) {
            $basePrediction = 15; // Default fallback for new items
        }

        // 3. Apply Multipliers
        $multiplier = 1.0;

        // Gajian (Tanggal 1-5)
        if ($date->day >= 1 && $date->day <= 5) {
            $multiplier *= 1.35;
        }

        // Tanggal Tua (Tanggal 25-end)
        if ($date->day >= 25) {
            $multiplier *= 0.85;
        }

        // Weather Factors based on Category
        $weather = $factors['weather'] ?? 'cerah';
        $categoryId = $menu->category_id;

        if ($weather === 'panas') {
            if ($categoryId == 2) { // Minuman
                $multiplier *= 1.50; // High demand for cold drinks
            } elseif ($categoryId == 1) { // Makanan
                $multiplier *= 0.95; // People might eat slightly less heavy food
            }
        } elseif ($weather === 'hujan') {
            if ($categoryId == 2) { // Minuman
                $multiplier *= 0.70; // Low demand for drinks
            } elseif ($categoryId == 1) { // Makanan
                $multiplier *= 0.85; // Fewer customers overall
            } elseif ($categoryId == 3) { // Snack
                $multiplier *= 0.90;
            }
        }

        // Day of Week specific adjustments (if not already captured enough)
        if ($date->isWeekend()) {
            $multiplier *= 1.20;
        }

        $finalPrediction = round($basePrediction * $multiplier);

        return (int) max($finalPrediction, 5); // Minimum 5 portions
    }

    private function getAverageForDayOfWeek($menuId, Carbon $date)
    {
        $dayOfWeek = $date->dayOfWeek;
        
        // Look back at the last 4 instances of this day of week
        $sales = DB::table('transactions')
            ->where('created_at', '<', $date->startOfDay())
            ->whereRaw('DAYOFWEEK(created_at) = ?', [$dayOfWeek + 1]) // MySQL DAYOFWEEK is 1-7 (Sun-Sat)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        if ($sales->isEmpty()) return 0;

        $totalQty = 0;
        foreach ($sales as $trx) {
            $items = json_decode($trx->items, true);
            foreach ($items as $item) {
                if (($item['id'] ?? null) == $menuId) {
                    $totalQty += $item['quantity'] ?? 0;
                }
            }
        }

        return $totalQty / $sales->count();
    }

    private function getAverageRecentDays($menuId, Carbon $date, $days = 7)
    {
        $sales = DB::table('transactions')
            ->where('created_at', '>=', $date->copy()->subDays($days)->startOfDay())
            ->where('created_at', '<', $date->startOfDay())
            ->get();

        if ($sales->isEmpty()) return 0;

        $totalQty = 0;
        foreach ($sales as $trx) {
            $items = json_decode($trx->items, true);
            foreach ($items as $item) {
                if (($item['id'] ?? null) == $menuId) {
                    $totalQty += $item['quantity'] ?? 0;
                }
            }
        }

        return $totalQty / $days;
    }
}
