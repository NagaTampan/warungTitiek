<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Expense;
use Carbon\Carbon;

class FinancialReport extends Component
{
    public $report = [];
    public $recentTransactions = [];
    public $paymentMethods = [];
    public $currentMonthName;

    public function mount()
    {
        $this->loadReport();
    }

    public function loadReport()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        $this->currentMonthName = Carbon::now()->translatedFormat('F Y');

        // 1. P&L (Monthly)
        $totalPemasukan = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_amount');
        $totalPengeluaran = Expense::whereBetween('date', [$startOfMonth, $endOfMonth])->sum('amount');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $this->report = [
            'pemasukan' => $totalPemasukan,
            'pengeluaran' => $totalPengeluaran,
            'laba_bersih' => $labaBersih,
        ];

        // 2. Recent Transactions (Last 10)
        $this->recentTransactions = Transaction::latest()
            ->take(10)
            ->get()
            ->map(function($trx) {
                $items = $trx->items;
                $itemName = 'Transaksi';
                if (is_array($items) && count($items) > 0) {
                    $itemName = $items[0]['name'] . (count($items) > 1 ? ' + ' . (count($items) - 1) . ' item' : '');
                }

                return [
                    'id' => '#' . str_pad($trx->id, 4, '0', STR_PAD_LEFT),
                    'item' => $itemName,
                    'waktu' => $trx->created_at->format('H:i'),
                    'total' => $trx->total_amount,
                    'metode' => $trx->payment_method,
                    'mc' => $this->getMethodColor($trx->payment_method)['bg'],
                    'mtc' => $this->getMethodColor($trx->payment_method)['text'],
                ];
            })->toArray();

        // 3. Payment Methods (Monthly)
        $monthlyTrx = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();
        $methods = ['Tunai', 'QRIS', 'Transfer'];
        $this->paymentMethods = [];

        foreach ($methods as $m) {
            $count = $monthlyTrx->where('payment_method', $m)->count();
            $total = $monthlyTrx->where('payment_method', $m)->sum('total_amount');
            $pct = $totalPemasukan > 0 ? ($total / $totalPemasukan) * 100 : 0;
            $colors = $this->getMethodColor($m);

            $this->paymentMethods[] = [
                'name' => $m,
                'trx' => $count,
                'total' => $total,
                'pct' => $pct,
                'color' => $colors['primary'],
                'bg' => $colors['bg'],
                'tc' => $colors['text'],
            ];
        }
    }

    private function getMethodColor($method)
    {
        return match($method) {
            'Tunai' => ['primary' => '#16a34a', 'bg' => '#dcfce7', 'text' => '#15803d'],
            'QRIS' => ['primary' => '#1d4ed8', 'bg' => '#dbeafe', 'text' => '#1d4ed8'],
            default => ['primary' => '#d97706', 'bg' => '#fef3c7', 'text' => '#92400e'],
        };
    }

    public function render()
    {
        return view('livewire.financial-report');
    }
}
