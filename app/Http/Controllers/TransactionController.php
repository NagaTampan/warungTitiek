<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display the cashier POS interface.
     */
    public function index()
    {
        // Reset non-daily menus from previous days
        Menu::where('is_daily', false)
            ->where('is_active', true)
            ->whereDate('updated_at', '<', now()->toDateString())
            ->update(['is_active' => false]);

        $menus = Menu::where('is_active', true)->get();
        // Since categories are also fetched from all menus (even inactive ones to show in filter options if needed),
        // let's just get distinct categories from ALL menus.
        // Wait, now we have a Category model, we can just fetch all categories.
        $categories = \App\Models\Category::all();
        
        return view('kasir', compact('menus', 'categories'));
    }

    /**
     * Store a new transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'items' => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'total_amount' => $request->total_amount,
                'payment_method' => $request->payment_method,
                'items' => $request->items, // Storing the structured order data
                'source' => 'Warung',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'data' => $transaction
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add new Menu.
     */
    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'is_daily' => 'boolean',
        ]);

        // Fetch or create category
        $category = \App\Models\Category::firstOrCreate(['name' => $request->category]);

        // Cek apakah menu dengan nama yang sama sudah ada (termasuk yang inactive)
        $menu = Menu::where('name', $request->name)->first();

        if ($menu) {
            $menu->update([
                'price' => $request->price,
                'category_id' => $category->id,
                'is_daily' => $request->boolean('is_daily', false),
                'is_active' => true,
            ]);
            // Touch updated_at to ensure it's marked as updated today
            $menu->touch();
            $message = 'Menu diaktifkan kembali dan diperbarui';
        } else {
            $menu = Menu::create([
                'name' => $request->name,
                'price' => $request->price,
                'category_id' => $category->id,
                'is_daily' => $request->boolean('is_daily', false),
                'is_active' => true,
            ]);
            $message = 'Menu berhasil ditambahkan';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $menu
        ]);
    }

    /**
     * Store a new category.
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'emoji' => 'nullable|string|max:255',
        ]);

        $category = \App\Models\Category::create([
            'name' => $request->name,
            'emoji' => $request->emoji ?? '🍽️',
        ]);

        return response()->json([
            'success' => true,
            'category' => $category,
        ]);
    }

    /**
     * Update existing Menu.
     */
    public function updateMenu(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'is_daily' => 'boolean',
        ]);

        $category = \App\Models\Category::firstOrCreate(['name' => $request->category]);

        $menu->update([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $category->id,
            'is_daily' => $request->boolean('is_daily', false),
            'is_active' => true, // Refresh active state
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diupdate',
            'data' => $menu
        ]);
    }

    /**
     * Delete Menu.
     */
    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil disembunyikan dari Kasir'
        ]);
    }
}
