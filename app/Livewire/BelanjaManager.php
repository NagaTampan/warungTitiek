<?php

namespace App\Livewire;

use App\Models\Ingredient;
use App\Models\ShoppingItem;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class BelanjaManager extends Component
{
    public $newManualItemName = '';
    public $newManualItemQty = 1;
    public $newManualItemUnit = 'kg';
    public $showModal = false;
    // Removed boughtIds property as we will use database status

    public function mount()
    {
        $this->syncAutomaticItems();
    }

    public function syncAutomaticItems()
    {
        $lowStockIngredients = Ingredient::whereColumn('stock', '<=', 'threshold')->get();

        foreach ($lowStockIngredients as $ing) {
            // Check if already in shopping list
            $exists = ShoppingItem::where('ingredient_id', $ing->id)
                ->where('is_bought', false)
                ->exists();

            if (!$exists) {
                ShoppingItem::create([
                    'name' => $ing->name,
                    'qty' => $ing->threshold * 2 - $ing->stock,
                    'unit' => $ing->unit,
                    'ingredient_id' => $ing->id,
                    'is_bought' => false,
                    'sort_order' => ShoppingItem::max('sort_order') + 1,
                ]);
            }
        }
    }

    public function openAddModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->newManualItemName = '';
        $this->newManualItemQty = 1;
        $this->newManualItemUnit = 'kg';
    }

    public function addManualItem()
    {
        $this->validate([
            'newManualItemName' => 'required|min:2',
        ]);

        ShoppingItem::create([
            'name' => $this->newManualItemName,
            'qty' => $this->newManualItemQty,
            'unit' => $this->newManualItemUnit,
            'is_bought' => false,
            'sort_order' => ShoppingItem::max('sort_order') + 1,
        ]);

        $this->closeModal();
        $this->dispatch('notify', 'Item berhasil ditambahkan!');
    }

    public function increment($id)
    {
        $item = ShoppingItem::find($id);
        if ($item) {
            $item->increment('qty');
        }
    }

    public function decrement($id)
    {
        $item = ShoppingItem::find($id);
        if ($item && $item->qty > 0) {
            $item->decrement('qty');
        }
    }

    public function reorder($ids)
    {
        foreach ($ids as $index => $id) {
            ShoppingItem::where('id', $id)->update(['sort_order' => $index]);
        }
        $this->dispatch('notify', 'Urutan berhasil disimpan!');
    }

    public function markAllAsBought()
    {
        // Only process items that are checked (is_bought = true)
        $items = ShoppingItem::where('is_bought', true)->get();

        if ($items->isEmpty()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Pilih barang yang sudah dibeli terlebih dahulu!']);
            return;
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                if ($item->ingredient_id) {
                    $ing = \App\Models\Ingredient::find($item->ingredient_id);
                    if ($ing) {
                        $ing->increment('stock', $item->qty);
                    }
                }

                // Create Expense record
                \App\Models\Expense::create([
                    'description' => 'Belanja: ' . $item->name,
                    'amount' => $item->qty * 15000, // Using estimation price
                    'category' => 'Bahan Baku',
                    'date' => now(),
                ]);

                // Delete after finalized to clear the list
                $item->delete();
            }
        });

        $this->dispatch('notify', 'Stok berhasil diperbarui dan daftar dibersihkan!');
    }

    public function toggleItem($id)
    {
        $item = ShoppingItem::find($id);
        if ($item) {
            $item->update(['is_bought' => !$item->is_bought]);
        }
    }

    public function render()
    {
        $items = ShoppingItem::orderBy('is_bought', 'asc')
            ->orderBy('sort_order', 'asc')
            ->get();

        $totalEstimation = $items->where('is_bought', false)->sum(function($item) {
            return $item->qty * 15000; 
        });

        return view('livewire.belanja-manager', [
            'shoppingItems' => $items,
            'totalItems' => $items->count(),
            'totalEstimation' => $totalEstimation
        ]);
    }
}
