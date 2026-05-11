<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\Transaction;
use App\Models\DailyProduction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Penjualan Hari Ini
        $todaySales = Transaction::whereDate('created_at', now())->sum('total_amount');
        $transactionCount = Transaction::whereDate('created_at', now())->count();

        // 2. Info Stok
        $lowStockCount = Ingredient::whereColumn('stock', '<', 'threshold')->count();
        $totalIngredients = Ingredient::count();

        // 3. Info Dapur & Produksi Terkini
        $productions = DailyProduction::with('menu')
            ->whereDate('production_date', now())
            ->take(3)
            ->get();

        $cookingNow = DailyProduction::whereDate('production_date', now())
            ->where('is_cooked', false)
            ->count();

        $totalMenu = Menu::where('is_active', true)->count();

        // 4. Data Chart & Top Selling (Placeholder logic for top selling)
        $recentTransactions = Transaction::whereDate('created_at', now())
            ->orderBy('created_at', 'desc')
            ->get();

        $topSelling = 'Ayam Goreng'; // Simplified for demo purposes or could be calculated from items JSON

        return view('dashboard', compact(
            'todaySales',
            'transactionCount',
            'lowStockCount',
            'totalIngredients',
            'cookingNow',
            'totalMenu',
            'recentTransactions',
            'productions',
            'topSelling'
        ));
    }
}