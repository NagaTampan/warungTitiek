<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DailyProduction;
use App\Models\Menu;

class DapurManager extends Component
{
    public $search = '';
    public $weather = 'cerah';

    // Form properties
    public $showModal = false;
    public $menu_id;
    public $portions = 10;

    public function mount()
    {
        $this->autoPopulateDaily();
    }

    public function setWeather($value)
    {
        $this->weather = $value;
        $this->autoPopulateDaily();
    }

    public function autoPopulateDaily()
    {
        $dailyMenus = Menu::where('is_active', true)
            ->where('is_daily', true)
            ->get();

        $predictor = new \App\Services\ProductionPredictor();

        foreach ($dailyMenus as $menu) {
            // Check if already exists for today
            $production = DailyProduction::where('menu_id', $menu->id)
                ->whereDate('production_date', now())
                ->first();

            if (!$production) {
                DailyProduction::create([
                    'menu_id' => $menu->id,
                    'production_date' => now(),
                    'predicted_portions' => $predictor->predict($menu->id, now(), ['weather' => $this->weather]),
                    'is_cooked' => false
                ]);
            } else if (!$production->is_cooked) {
                // Update prediction if weather changed and not cooked yet
                $production->predicted_portions = $predictor->predict($menu->id, now(), ['weather' => $this->weather]);
                $production->save();
            }
        }
    }

    public function updatedMenuId($value)
    {
        if ($value) {
            $predictor = new \App\Services\ProductionPredictor();
            $this->portions = $predictor->predict($value, now(), ['weather' => $this->weather]);
        }
    }

    public function saveProduction()
    {
        $this->validate([
            'menu_id' => 'required|exists:menus,id',
            'portions' => 'required|integer|min:1'
        ]);

        // Prevent duplicates
        $exists = DailyProduction::where('menu_id', $this->menu_id)
            ->whereDate('production_date', now())
            ->exists();

        if ($exists) {
            $this->addError('menu_id', 'Menu ini sudah ada dalam daftar masak hari ini.');
            return;
        }

        DailyProduction::create([
            'menu_id' => $this->menu_id,
            'production_date' => now(),
            'predicted_portions' => $this->portions,
            'is_cooked' => false
        ]);

        $this->showModal = false;
        $this->dispatch('production-added');
    }

    public function openAddModal()
    {
        $this->reset(['menu_id', 'portions']);
        $this->showModal = true;
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'desc';
        }
    }

    public function reorder($ids)
    {
        foreach ($ids as $index => $id) {
            DailyProduction::where('id', $id)->update(['sort_order' => $index]);
        }
    }

    public function toggleCooked($id)
    {
        $production = DailyProduction::find($id);
        if ($production) {
            $production->is_cooked = !$production->is_cooked;
            $production->save();
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->sortField = 'created_at';
        $this->sortDirection = 'desc';
    }

    public function render()
    {
        $query = DailyProduction::with('menu')
            ->whereDate('production_date', now())
            ->orderBy('is_cooked', 'asc') // Always move is_cooked = true to bottom
            ->orderBy('sort_order', 'asc');

        if ($this->search) {
            $query->whereHas('menu', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('category', function ($cq) {
                      $cq->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $productions = $query->get();
        $menus = Menu::where('is_daily', true)->get();

        return view('livewire.dapur-manager', [
            'productions' => $productions,
            'menus' => $menus
        ]);
    }
}
