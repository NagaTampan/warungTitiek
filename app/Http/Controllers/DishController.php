<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\DailyProduction;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Halaman Dapur: Menampilkan apa yang harus dimasak hari ini.
     */
    public function dapur()
    {
        // Ambil produksi hari ini, join dengan menu
        $productions = DailyProduction::with('menu')
            ->whereDate('production_date', now())
            ->get();

        return view('dapur', compact('productions'));
    }

    /**
     * Halaman Stok: Inventori bahan baku.
     */
    public function stok()
    {
        $ingredients = Ingredient::orderBy('stock', 'asc')->get();
        return view('stok', compact('ingredients'));
    }

    /**
     * Halaman Belanja: Daftar bahan yang harus dibeli (stok rendah).
     */
    public function belanja()
    {
        // Ambil bahan yang stoknya di bawah threshold
        $shoppingList = Ingredient::whereColumn('stock', '<', 'threshold')
            ->orderBy('stock', 'asc')
            ->get();

        return view('belanja', compact('shoppingList'));
    }
}
