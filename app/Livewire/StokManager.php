<?php

namespace App\Livewire;

use App\Models\Ingredient;
use Livewire\Component;
use Livewire\WithPagination;

class StokManager extends Component
{
    use WithPagination;

    public $search = '';
    public $filterCategory = 'semua';
    public $perPage = 5;
    
    // Form fields
    public $ingredientId;
    public $name;
    public $category;
    public $stock;
    public $unit = 'kg';
    public $threshold;
    
    public $showModal = false;
    public $showDeleteModal = false;
    public $showRefillModal = false;
    public $refillAmount;
    public $deleteName;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategory' => ['except' => 'semua'],
    ];

    public function updatedSearch()
    {
        $this->perPage = 5;
        $this->resetPage();
    }

    public function updatedFilterCategory()
    {
        $this->perPage = 5;
        $this->resetPage();
    }

    public function loadMore()
    {
        $this->perPage += 5;
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->resetForm();
        $ingredient = Ingredient::findOrFail($id);
        $this->ingredientId = $ingredient->id;
        $this->name = $ingredient->name;
        $this->category = $ingredient->category;
        $this->stock = $ingredient->stock;
        $this->unit = $ingredient->unit;
        $this->threshold = $ingredient->threshold;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category' => 'required',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required',
            'threshold' => 'required|numeric|min:0',
        ]);

        Ingredient::updateOrCreate(
            ['id' => $this->ingredientId],
            [
                'name' => $this->name,
                'category' => $this->category,
                'stock' => $this->stock,
                'unit' => $this->unit,
                'threshold' => $this->threshold,
            ]
        );

        $this->showModal = false;
        $this->dispatch('notify', 'Bahan berhasil disimpan!');
    }

    public function confirmDelete($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->ingredientId = $ingredient->id;
        $this->deleteName = $ingredient->name;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        Ingredient::destroy($this->ingredientId);
        $this->showDeleteModal = false;
        $this->showModal = false;
        $this->dispatch('notify', 'Bahan berhasil dihapus!');
    }

    public function openRefillModal($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->ingredientId = $ingredient->id;
        $this->name = $ingredient->name;
        $this->refillAmount = null;
        $this->showRefillModal = true;
    }

    public function refill()
    {
        $this->validate(['refillAmount' => 'required|numeric|min:0.01']);
        
        $ingredient = Ingredient::findOrFail($this->ingredientId);
        $ingredient->increment('stock', $this->refillAmount);
        
        $this->showRefillModal = false;
        $this->dispatch('notify', 'Stok berhasil ditambahkan!');
    }

    private function resetForm()
    {
        $this->ingredientId = null;
        $this->name = '';
        $this->category = '';
        $this->stock = '';
        $this->unit = 'kg';
        $this->threshold = '';
    }

    public function render()
    {
        $query = Ingredient::query();

        // Summary counts (calculated efficiently)
        $summary = [
            'aman' => Ingredient::whereRaw('stock >= threshold')->where('stock', '>', 0)->count(),
            'tipis' => Ingredient::whereRaw('stock < threshold')->where('stock', '>', 0)->count(),
            'habis' => Ingredient::where('stock', '<=', 0)->count(),
        ];

        // Apply filters
        $ingredients = $query->when($this->search, function ($q) {
            $q->where('name', 'like', '%' . $this->search . '%');
        })
        ->when($this->filterCategory !== 'semua', function ($q) {
            $q->where('category', $this->filterCategory);
        })
        ->orderByRaw("CASE 
            WHEN stock <= 0 THEN 1 
            WHEN stock < threshold THEN 2 
            ELSE 3 
        END ASC")
        ->orderBy('name', 'asc')
        ->paginate($this->perPage);

        return view('livewire.stok-manager', [
            'ingredients' => $ingredients,
            'summary' => $summary
        ]);
    }
}
