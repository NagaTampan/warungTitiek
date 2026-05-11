<div class="bg-[#FBFBFC] min-h-screen pb-32">
    <!-- Header Section -->
    <div class="max-w-6xl mx-auto px-6 pt-12 pb-6 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">Keuangan</h1>
            <p class="text-slate-400 font-bold text-sm mt-1">Ringkasan Hari Ini</p>
        </div>
        
    </div>

    <div class="max-w-6xl mx-auto px-6 space-y-4">
        <!-- Summary Cards -->
        <!-- Summary Cards -->
        <div class="grid grid-cols-4 gap-4">
            <!-- Total Pendapatan Card -->
            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform mb-3">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="block text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Pendapatan</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg font-black text-gray-900 tracking-tight">Rp {{ number_format(\App\Models\Transaction::whereDate('created_at', now())->sum('total_amount'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Pengeluaran Card -->
            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform mb-3">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="block text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Pengeluaran</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg font-black text-gray-900 tracking-tight">Rp {{ number_format(\App\Models\Expense::whereDate('date', now())->sum('amount'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Estimasi Saldo Card -->
            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform mb-3">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="block text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Saldo</span>
                    @php 
                        $income = \App\Models\Transaction::whereDate('created_at', now())->sum('total_amount');
                        $expense = \App\Models\Expense::whereDate('date', now())->sum('amount');
                        $balance = $income - $expense;
                    @endphp
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg font-black text-primary tracking-tight">Rp {{ number_format(abs($balance), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi Card -->
            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center text-purple-500 group-hover:scale-110 transition-transform mb-3">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="block text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Transaksi</span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-lg font-black text-gray-900 tracking-tight">{{ \App\Models\Transaction::whereDate('created_at', now())->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="pt-8">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Aksi Cepat</p>
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 grid grid-cols-4 gap-4 items-start">
                <button wire:click="openAddSaleModal" class="flex flex-col items-center gap-3 group">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-all shadow-sm">
                        <i data-lucide="plus-circle" class="w-7 h-7"></i>
                    </div>
                    <span class="text-[9px] font-black text-slate-500 uppercase tracking-tighter text-center leading-tight">Tambah Penjualan</span>
                </button>
                <button wire:click="openAddExpenseModal" class="flex flex-col items-center gap-3 group">
                    <div class="w-14 h-14 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-all shadow-sm">
                        <i data-lucide="minus-circle" class="w-7 h-7"></i>
                    </div>
                    <span class="text-[9px] font-black text-slate-500 uppercase tracking-tighter text-center leading-tight">Tambah Pengeluaran</span>
                </button>
                <a href="{{ route('analytics') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-all shadow-sm">
                        <i data-lucide="line-chart" class="w-7 h-7"></i>
                    </div>
                    <span class="text-[9px] font-black text-slate-500 uppercase tracking-tighter text-center leading-tight">Laporan Bulanan</span>
                </a>
                <div x-data="{ open: false }" class="relative w-full">
                    <button @click="open = !open" class="flex flex-col items-center gap-3 group w-full">
                        <div class="w-14 h-14 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center group-hover:bg-purple-500 group-hover:text-white transition-all shadow-sm mx-auto">
                            <i data-lucide="download" class="w-7 h-7"></i>
                        </div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-tighter text-center leading-tight">Unduh Data</span>
                    </button>
                    <!-- Export Dropdown -->
                    <div x-show="open" @click.away="open = false" x-transition class="absolute bottom-full mb-4 left-1/2 -translate-x-1/2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50">
                        <button wire:click="downloadSalesCsv" class="w-full text-left px-4 py-3 text-[10px] font-black uppercase text-slate-600 hover:bg-slate-50 rounded-xl flex items-center gap-2">
                            <i data-lucide="shopping-cart" class="w-3 h-3 text-emerald-500"></i> Penjualan (CSV)
                        </button>
                        <button wire:click="downloadExpensesCsv" class="w-full text-left px-4 py-3 text-[10px] font-black uppercase text-slate-600 hover:bg-slate-50 rounded-xl flex items-center gap-2">
                            <i data-lucide="minus-circle" class="w-3 h-3 text-red-500"></i> Pengeluaran (CSV)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Logs -->
        <div class="pt-8 space-y-12">
            <livewire:sales-log />
            <livewire:expense-log />
        </div>
    </div>

    <!-- Modals -->
    @if($showExpenseModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-md animate-in fade-in duration-300" wire:click="$set('showExpenseModal', false)">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl animate-in zoom-in-95 duration-300 overflow-hidden" @click.stop>
            <!-- Header -->
            <div class="px-10 pt-10 pb-6 flex items-start justify-between">
                <div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight uppercase italic">Catat Pengeluaran</h3>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1">Input pengeluaran harian baru</p>
                </div>
                <button wire:click="$set('showExpenseModal', false)" class="w-12 h-12 bg-red-50 border-2 border-red-100 rounded-2xl flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm active:scale-90 group">
                    <i data-lucide="x" class="w-6 h-6 group-hover:rotate-90 transition-transform" stroke-width="3"></i>
                </button>
            </div>

            <form wire:submit.prevent="addExpense" class="px-10 pb-10 space-y-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Deskripsi Pengeluaran</label>
                    <input wire:model="expenseDescription" type="text" placeholder="Contoh: Belanja Sayur & Bumbu" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-red-500/20 focus:ring-4 focus:ring-red-500/5 transition-all outline-none">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Jumlah (Rp)</label>
                        <input wire:model="expenseAmount" type="number" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-red-500/20 focus:ring-4 focus:ring-red-500/5 transition-all outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Tanggal</label>
                        <input wire:model="expenseDate" type="date" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-red-500/20 focus:ring-4 focus:ring-red-500/5 transition-all outline-none">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Kategori</label>
                    <select wire:model="expenseCategory" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-red-500/20 focus:ring-4 focus:ring-red-500/5 transition-all outline-none appearance-none">
                        <option value="Bahan Baku">Bahan Baku</option>
                        <option value="Operasional">Operasional</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-5 bg-red-500 text-white rounded-[1.5rem] font-black uppercase tracking-widest shadow-xl shadow-red-500/30 hover:bg-red-600 hover:-translate-y-1 transition-all active:scale-95 active:translate-y-0 mt-4">
                    Simpan Pengeluaran
                </button>
            </form>
        </div>
    </div>
    @endif

    @if($showSaleModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-md animate-in fade-in duration-300" wire:click="$set('showSaleModal', false)">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl animate-in zoom-in-95 duration-300 overflow-hidden" @click.stop>
            <!-- Header -->
            <div class="px-10 pt-10 pb-6 flex items-start justify-between">
                <div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight uppercase italic">Catat Penjualan</h3>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-1">Input pendapatan manual baru</p>
                </div>
                <button wire:click="$set('showSaleModal', false)" class="w-12 h-12 bg-emerald-50 border-2 border-emerald-100 rounded-2xl flex items-center justify-center text-emerald-500 hover:bg-emerald-500 hover:text-white transition-all shadow-sm active:scale-90 group">
                    <i data-lucide="x" class="w-6 h-6 group-hover:rotate-90 transition-transform" stroke-width="3"></i>
                </button>
            </div>

            <form wire:submit.prevent="addSale" class="px-10 pb-10 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Total Penjualan (Rp)</label>
                        <input wire:model="saleTotal" type="number" placeholder="0" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-emerald-500/20 focus:ring-4 focus:ring-emerald-500/5 transition-all outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Tanggal</label>
                        <input wire:model="saleDate" type="date" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-emerald-500/20 focus:ring-4 focus:ring-emerald-500/5 transition-all outline-none">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Catatan / Nama Pelanggan</label>
                    <input wire:model="saleNote" type="text" placeholder="Contoh: Pesanan Meja 5" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-emerald-500/20 focus:ring-4 focus:ring-emerald-500/5 transition-all outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Metode</label>
                        <select wire:model="salePaymentMethod" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-emerald-500/20 focus:ring-4 focus:ring-emerald-500/5 transition-all outline-none appearance-none">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-4">Sumber</label>
                        <select wire:model="saleSource" class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl text-sm font-bold focus:bg-white focus:border-emerald-500/20 focus:ring-4 focus:ring-emerald-500/5 transition-all outline-none appearance-none">
                            <option value="Warung">Warung (Offline)</option>
                            <option value="GoFood">GoFood</option>
                            <option value="GrabFood">GrabFood</option>
                            <option value="ShopeeFood">ShopeeFood</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-emerald-500 text-white rounded-[1.5rem] font-black uppercase tracking-widest shadow-xl shadow-emerald-500/30 hover:bg-emerald-600 hover:-translate-y-1 transition-all active:scale-95 active:translate-y-0 mt-4">
                    Simpan Penjualan
                </button>
            </form>
        </div>
    </div>
    @endif
    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', (el, component) => {
                lucide.createIcons();
            });
            // Initial call
            lucide.createIcons();
        });
    </script>
    @endpush
</div>
