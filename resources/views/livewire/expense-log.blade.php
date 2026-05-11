<div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Catatan Pengeluaran</h3>
            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mt-1">Data pengeluaran operasional
            </p>
        </div>

    </div>

    <!-- Search & Export -->
    <div class="flex items-center gap-4 mb-8">
        <div class="relative flex-1 group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i data-lucide="search"
                    class="w-4 h-4 text-slate-300 group-focus-within:text-red-500 transition-colors"></i>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari pengeluaran..."
                class="w-full pl-11 pr-4 py-3 bg-[#FBFBFC] border-none rounded-2xl text-xs font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-red-500/10 transition-all">
        </div>
        <button
            class="w-11 h-11 bg-[#FBFBFC] rounded-2xl flex items-center justify-center text-slate-400 hover:text-gray-900 hover:bg-slate-100 transition-all">
            <i data-lucide="download" class="w-5 h-5"></i>
        </button>
    </div>

    <div class="overflow-x-auto -mx-8 md:mx-0">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b border-slate-50">
                    <th class="pb-4 px-4 md:px-0 text-[9px] font-black text-slate-300 uppercase tracking-widest">
                        <div class="flex items-center gap-1">Tanggal <i data-lucide="chevrons-up-down"
                                class="w-2.5 h-2.5"></i></div>
                    </th>
                    <th class="pb-4 text-[9px] font-black text-slate-300 uppercase tracking-widest">
                        <div class="flex items-center gap-1">Keterangan <i data-lucide="chevrons-up-down"
                                class="w-2.5 h-2.5"></i></div>
                    </th>
                    <th
                        class="pb-4 px-4 md:px-0 text-right text-[9px] font-black text-slate-300 uppercase tracking-widest">
                        <div class="flex items-center justify-end gap-1 text-right">Jumlah <i
                                data-lucide="chevrons-up-down" class="w-2.5 h-2.5"></i></div>
                    </th>
                    <th
                        class="pb-4 px-4 md:px-0 text-right text-[9px] font-black text-slate-300 uppercase tracking-widest w-10">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($expenses as $expense)
                    <tr x-data="{ open: false }" wire:key="exp-{{ $expense->id }}"
                        class="group hover:bg-slate-50 transition-colors">
                        <td class="py-6 px-4 md:px-0">
                            <span
                                class="text-[11px] font-black text-gray-400">{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</span>
                        </td>
                        <td class="py-6">
                            <div class="flex flex-col">
                                <span
                                    class="text-[11px] font-black text-gray-900 uppercase tracking-tight">{{ $expense->description }}</span>
                                <span
                                    class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $expense->category }}</span>
                            </div>
                        </td>
                        <td class="py-6 px-4 md:px-0 text-right">
                            <span class="text-[13px] font-black text-red-500 tracking-tighter">- Rp
                                {{ number_format($expense->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-6 px-4 md:px-0 text-right">
                            <!-- Actions Dropdown -->
                            <div class="relative">
                                <button @click="open = !open"
                                    class="w-8 h-8 flex items-center justify-center text-slate-300 hover:text-gray-900 hover:bg-slate-100 rounded-xl transition-all">
                                    <i data-lucide="more-vertical" class="w-4 h-4"></i>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute right-0 top-full mt-2 w-36 bg-white rounded-2xl shadow-xl border border-slate-100 z-[100] p-1.5 overflow-hidden">
                                    <button wire:click="editExpense('{{ $expense->id }}')" @click="open = false"
                                        class="w-full text-left px-3 py-2 text-[10px] font-black uppercase tracking-widest text-slate-600 hover:bg-slate-50 rounded-xl flex items-center gap-2 transition-colors">
                                        <i data-lucide="edit-3" class="w-3 h-3 text-blue-500"></i> Edit
                                    </button>
                                    <button @click="
                                            Swal.fire({
                                                title: 'HAPUS DATA?',
                                                text: 'Pengeluaran ini akan dihapus permanen',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#ef4444',
                                                cancelButtonColor: '#94a3b8',
                                                confirmButtonText: 'YA, HAPUS',
                                                cancelButtonText: 'BATAL',
                                                customClass: {
                                                    popup: 'rounded-[2rem]',
                                                    title: 'text-2xl font-black tracking-tighter',
                                                    confirmButton: 'rounded-xl font-black uppercase tracking-widest px-6 py-3',
                                                    cancelButton: 'rounded-xl font-black uppercase tracking-widest px-6 py-3'
                                                }
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    $wire.deleteExpense('{{ $expense->id }}')
                                                }
                                            })
                                        "
                                        class="w-full text-left px-3 py-2 text-[10px] font-black uppercase tracking-widest text-red-600 hover:bg-red-50 rounded-xl flex items-center gap-2 transition-colors">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-20 text-center">
                            <div
                                class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200">
                                <i data-lucide="info" class="w-6 h-6"></i>
                            </div>
                            <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Belum ada pengeluaran
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Custom Pagination Footer -->
    <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <select wire:model.live="perPage"
                class="bg-[#FBFBFC] border-none rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-500 focus:ring-0 cursor-pointer py-2 px-3">
                <option value="5">5 per halaman</option>
                <option value="10">10 per halaman</option>
                <option value="25">25 per halaman</option>
            </select>
        </div>

        @if ($perPage !== 'ALL' && $expenses->hasPages())
            <div class="flex items-center gap-1">
                <button wire:click="previousPage"
                    class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-300 hover:bg-slate-100 transition-all">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <div class="flex items-center gap-1">
                    @foreach ($expenses->getUrlRange(max(1, $expenses->currentPage() - 1), min($expenses->lastPage(), $expenses->currentPage() + 1)) as $page => $url)
                        <button wire:click="gotoPage({{ $page }})"
                            class="w-8 h-8 flex items-center justify-center rounded-xl text-[10px] font-black transition-all {{ $page == $expenses->currentPage() ? 'bg-red-500 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-100' }}">
                            {{ $page }}
                        </button>
                    @endforeach
                </div>
                <button wire:click="nextPage"
                    class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-300 hover:bg-slate-100 transition-all">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4 text-center">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                    wire:click="$set('showEditModal', false)"></div>

                <div
                    class="inline-block align-middle bg-white rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-lg sm:w-full animate-in zoom-in-95 duration-300 relative z-[101]">
                    <div class="bg-white px-8 pt-8 pb-8">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h3 class="text-2xl font-black text-gray-900 tracking-tighter italic">Edit Pengeluaran</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Sesuaikan
                                    data operasional</p>
                            </div>
                            <button wire:click="$set('showEditModal', false)"
                                class="w-10 h-10 flex items-center justify-center rounded-2xl bg-slate-50 text-slate-400 hover:text-gray-900 transition-all">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <div class="space-y-6">
                            <!-- Description -->
                            <div>
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Keterangan</label>
                                <input type="text" wire:model="editDescription"
                                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-2xl text-[11px] font-black focus:ring-2 focus:ring-red-500/10"
                                    placeholder="Contoh: Beli Beras">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <!-- Category -->
                                <div>
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Kategori</label>
                                    <select wire:model="editCategory"
                                        class="w-full px-4 py-3 bg-slate-50 border-none rounded-2xl text-[11px] font-black uppercase tracking-widest focus:ring-2 focus:ring-red-500/10">
                                        <option value="Bahan Baku">Bahan Baku</option>
                                        <option value="Operasional">Operasional</option>
                                        <option value="Gaji">Gaji</option>
                                        <option value="Sewa">Sewa</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <!-- Date -->
                                <div>
                                    <label
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Tanggal</label>
                                    <input type="date" wire:model="editDate"
                                        class="w-full px-4 py-3 bg-slate-50 border-none rounded-2xl text-[11px] font-black focus:ring-2 focus:ring-red-500/10">
                                </div>
                            </div>

                            <!-- Amount -->
                            <div>
                                <label
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Jumlah
                                    (Rp)</label>
                                <input type="number" wire:model="editAmount"
                                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-2xl text-sm font-black text-red-500 tracking-tighter focus:ring-2 focus:ring-red-500/10">
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50/50 px-8 py-6 flex gap-3">
                        <button wire:click="$set('showEditModal', false)"
                            class="flex-1 px-6 py-4 bg-white border border-slate-200 text-[10px] font-black uppercase tracking-widest text-slate-400 rounded-2xl hover:bg-slate-50 transition-all">
                            Batal
                        </button>
                        <button wire:click="updateExpense"
                            class="flex-1 px-6 py-4 bg-red-500 text-[10px] font-black uppercase tracking-widest text-white rounded-2xl shadow-lg shadow-red-500/20 hover:scale-[1.02] transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('updated', () => {
                setTimeout(() => lucide.createIcons(), 10);
            });
        });
    </script>
</div>