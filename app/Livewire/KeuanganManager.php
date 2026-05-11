<?php

namespace App\Livewire;

use App\Models\Expense;
use App\Models\Transaction;
use App\Models\Menu;
use Livewire\Component;
use Illuminate\Support\Facades\Response;

class KeuanganManager extends Component
{
    public $showExpenseModal = false;
    public $showSaleModal = false;

    // Expense Form
    public $expenseDescription = '';
    public $expenseAmount = 0;
    public $expenseCategory = 'Operasional';
    public $expenseDate;

    // Simple Sale Form (for quick add)
    public $saleTotal = 0;
    public $salePaymentMethod = 'Tunai';
    public $saleSource = 'Warung';
    public $saleNote = '';
    public $saleDate;

    public function mount()
    {
        $this->expenseDate = now()->format('Y-m-d');
        $this->saleDate = now()->format('Y-m-d');
    }

    public function openAddExpenseModal()
    {
        $this->reset(['expenseDescription', 'expenseAmount', 'expenseCategory']);
        $this->expenseDate = now()->format('Y-m-d');
        $this->showExpenseModal = true;
    }

    public function addExpense()
    {
        $this->validate([
            'expenseDescription' => 'required|min:3',
            'expenseAmount' => 'required|numeric|min:1',
            'expenseCategory' => 'required',
            'expenseDate' => 'required|date',
        ]);

        Expense::create([
            'description' => $this->expenseDescription,
            'amount' => $this->expenseAmount,
            'category' => $this->expenseCategory,
            'date' => $this->expenseDate,
        ]);

        $this->showExpenseModal = false;
        $this->dispatch('notify', 'Pengeluaran berhasil dicatat!');
        $this->dispatch('updated'); // Refresh logs
    }

    public function openAddSaleModal()
    {
        $this->reset(['saleTotal', 'salePaymentMethod', 'saleSource', 'saleNote']);
        $this->saleDate = now()->format('Y-m-d');
        $this->showSaleModal = true;
    }

    public function addSale()
    {
        $this->validate([
            'saleTotal' => 'required|numeric|min:1',
            'salePaymentMethod' => 'required',
            'saleSource' => 'required',
            'saleDate' => 'required|date',
        ]);

        Transaction::create([
            'total_amount' => $this->saleTotal,
            'payment_method' => $this->salePaymentMethod,
            'items' => json_encode([['name' => $this->saleNote ?: 'Penjualan Manual', 'price' => $this->saleTotal, 'quantity' => 1, 'subtotal' => $this->saleTotal]]),
            'source' => $this->saleSource,
            'created_at' => $this->saleDate . ' ' . now()->format('H:i:s'),
        ]);

        $this->showSaleModal = false;
        $this->dispatch('notify', 'Penjualan berhasil dicatat!');
        $this->dispatch('updated'); // Refresh logs
    }

    public function downloadSalesCsv()
    {
        $transactions = Transaction::all();
        $csvFileName = 'laporan_penjualan_' . now()->format('YmdHis') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Waktu', 'Total', 'Metode', 'Sumber'];

        $callback = function() use($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $tx) {
                fputcsv($file, [$tx->id, $tx->created_at, $tx->total_amount, $tx->payment_method, $tx->source]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function downloadExpensesCsv()
    {
        $expenses = Expense::all();
        $csvFileName = 'laporan_pengeluaran_' . now()->format('YmdHis') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Tanggal', 'Deskripsi', 'Kategori', 'Jumlah'];

        $callback = function() use($expenses, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($expenses as $exp) {
                fputcsv($file, [$exp->id, $exp->date, $exp->description, $exp->category, $exp->amount]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function render()
    {
        return view('livewire.keuangan-manager');
    }
}
