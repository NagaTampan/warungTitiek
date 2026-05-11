<?php

namespace App\Livewire;

use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class AnalyticsManager extends Component
{
    public $days = 30;
    
    public function render()
    {
        $startDate = now()->subDays($this->days);
        
        // Fetch daily income
        $incomeData = Transaction::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date');

        // Fetch daily expenses
        $expenseData = Expense::select(
                DB::raw('date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('date', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date');

        // Combine labels
        $labels = [];
        $incomeSeries = [];
        $expenseSeries = [];
        $profitSeries = [];

        for ($i = $this->days; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d M');
            
            $inc = $incomeData[$date] ?? 0;
            $exp = $expenseData[$date] ?? 0;
            
            $incomeSeries[] = $inc;
            $expenseSeries[] = $exp;
            $profitSeries[] = $inc - $exp;
        }

        // Summary Stats
        $totalIncome = array_sum($incomeSeries);
        $totalExpense = array_sum($expenseSeries);
        $totalProfit = $totalIncome - $totalExpense;

        // Category Breakdown
        $expenseCategories = Expense::select('category', DB::raw('SUM(amount) as total'))
            ->where('date', '>=', $startDate)
            ->groupBy('category')
            ->get();

        // Best Sellers & Payment Methods
        $transactionsInRange = Transaction::where('created_at', '>=', $startDate)->get();
        $bestSellersRaw = [];
        $paymentMethodsRaw = [];

        foreach ($transactionsInRange as $tx) {
            $items = is_array($tx->items) ? $tx->items : json_decode($tx->items, true);
            if ($items) {
                foreach ($items as $item) {
                    $name = data_get($item, 'name');
                    $qty = data_get($item, 'quantity', 0);
                    if ($name) {
                        $bestSellersRaw[$name] = ($bestSellersRaw[$name] ?? 0) + $qty;
                    }
                }
            }
            $method = $tx->payment_method;
            $paymentMethodsRaw[$method] = ($paymentMethodsRaw[$method] ?? 0) + $tx->total_amount;
        }

        arsort($bestSellersRaw);
        $bestSellers = array_slice($bestSellersRaw, 0, 5, true);

        return view('livewire.analytics-manager', [
            'chartData' => [
                'labels' => $labels,
                'income' => $incomeSeries,
                'expense' => $expenseSeries,
                'profit' => $profitSeries,
            ],
            'stats' => [
                'totalIncome' => $totalIncome,
                'totalExpense' => $totalExpense,
                'totalProfit' => $totalProfit,
                'avgDailyIncome' => $totalIncome / ($this->days + 1),
            ],
            'categories' => $expenseCategories,
            'bestSellers' => $bestSellers,
            'paymentMethods' => $paymentMethodsRaw
        ]);
    }
}
