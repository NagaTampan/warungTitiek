<?php

namespace App\Livewire;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;

class SalesLog extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $perPage = 5;

    // Edit State
    public $editingId = null;
    public $editTotalAmount = 0;
    public $editPaymentMethod = '';
    public $editItems = [];
    public $showEditModal = false;

    protected $queryString = ['search', 'perPage'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editTransaction($id)
    {
        $tx = Transaction::findOrFail($id);
        $this->editingId = $tx->id;
        $this->editTotalAmount = $tx->total_amount;
        $this->editPaymentMethod = $tx->payment_method;
        $this->editItems = is_array($tx->items) ? $tx->items : json_decode($tx->items, true);
        $this->showEditModal = true;
    }

    public function updateTransaction()
    {
        $this->validate([
            'editTotalAmount' => 'required|numeric|min:0',
            'editPaymentMethod' => 'required|string',
            'editItems' => 'required|array|min:1',
        ]);

        $tx = Transaction::findOrFail($this->editingId);
        $tx->update([
            'total_amount' => $this->editTotalAmount,
            'payment_method' => $this->editPaymentMethod,
            'items' => $this->editItems,
        ]);

        $this->showEditModal = false;
        $this->dispatch('updated');
        $this->dispatch('notify', 'Transaksi berhasil diperbarui');
    }

    public function removeEditItem($index)
    {
        unset($this->editItems[$index]);
        $this->editItems = array_values($this->editItems);
        $this->recalculateTotal();
    }

    public function recalculateTotal()
    {
        $this->editTotalAmount = collect($this->editItems)->sum(fn($i) => ($i['price'] ?? 0) * ($i['quantity'] ?? 1));
    }

    public function render()
    {
        $query = Transaction::query()
            ->whereDate('created_at', now());

        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('payment_method', 'like', '%' . $this->search . '%')
                  ->orWhere('items', 'like', '%' . $this->search . '%');
            });
        }

        $transactions = $this->perPage === 'ALL' 
            ? $query->orderBy('created_at', 'desc')->get()
            : $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        return view('livewire.sales-log', [
            'transactions' => $transactions
        ]);
    }

    public function deleteTransaction($id)
    {
        Transaction::find($id)?->delete();
        $this->dispatch('updated'); 
        $this->dispatch('notify', 'Transaksi berhasil dihapus');
    }
}
