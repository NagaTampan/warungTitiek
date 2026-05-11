<?php

namespace App\Livewire;

use App\Models\Expense;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseLog extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $perPage = 5;

    // Edit State
    public $editingId = null;
    public $editDescription = '';
    public $editCategory = '';
    public $editAmount = 0;
    public $editDate = '';
    public $showEditModal = false;

    protected $queryString = ['search', 'perPage'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editExpense($id)
    {
        $expense = Expense::findOrFail($id);
        $this->editingId = $expense->id;
        $this->editDescription = $expense->description;
        $this->editCategory = $expense->category;
        $this->editAmount = $expense->amount;
        $this->editDate = \Carbon\Carbon::parse($expense->date)->format('Y-m-d');
        $this->showEditModal = true;
    }

    public function updateExpense()
    {
        $this->validate([
            'editDescription' => 'required|string|max:255',
            'editCategory' => 'required|string',
            'editAmount' => 'required|numeric|min:0',
            'editDate' => 'required|date',
        ]);

        $expense = Expense::findOrFail($this->editingId);
        $expense->update([
            'description' => $this->editDescription,
            'category' => $this->editCategory,
            'amount' => $this->editAmount,
            'date' => $this->editDate,
        ]);

        $this->showEditModal = false;
        $this->dispatch('updated');
        $this->dispatch('notify', 'Pengeluaran berhasil diperbarui');
    }

    public function render()
    {
        $query = Expense::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }

        $expenses = $this->perPage === 'ALL' 
            ? $query->orderBy('date', 'desc')->orderBy('created_at', 'desc')->get()
            : $query->orderBy('date', 'desc')->orderBy('created_at', 'desc')->paginate($this->perPage);

        return view('livewire.expense-log', [
            'expenses' => $expenses
        ]);
    }

    public function deleteExpense($id)
    {
        Expense::find($id)?->delete();
        $this->dispatch('updated');
        $this->dispatch('notify', 'Pengeluaran berhasil dihapus');
    }
}
