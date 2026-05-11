<div>
    <style>
        .btn-primary {
            background: #1d4ed8;
            color: #fff;
            border-radius: 12px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary:active {
            transform: scale(0.98);
            background: #1e40af;
        }

        .label {
            font-size: 12px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            opacity: 1;
            transition: opacity .3s;
        }

        .modal-box {
            background: #fff;
            border-radius: 24px 24px 0 0;
            width: 100%;
            max-width: 500px;
            padding: 24px 20px 40px;
            transform: translateY(0);
            transition: transform .3s ease-out;
        }

        .modal-input {
            width: 100%;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            outline: none;
            background: #f8fafc;
            appearance: none;
        }

        .modal-input:focus {
            border-color: #1d4ed8;
            background: #fff;
        }

        .chip {
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .chip-aman {
            background: #dcfce7;
            color: #15803d;
        }

        .chip-tipis {
            background: #fef3c7;
            color: #92400e;
        }

        .chip-habis {
            background: #fee2e2;
            color: #b91c1c;
        }

        .ingredient-row {
            display: grid;
            grid-template-columns: 48px 1fr 100px 100px 40px;
            align-items: center;
            gap: 12px;
            padding: 16px 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-header {
            display: none; /* Hidden by default (mobile) */
            background: #f8fafc;
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        @media (min-width: 641px) {
            .table-header {
                display: grid;
                grid-template-columns: 48px 1fr 100px 100px 40px;
                align-items: center;
                gap: 12px;
            }
        }

        @media (max-width: 640px) {
            .ingredient-row, .table-header {
                grid-template-columns: 40px 1fr 80px 40px;
                gap: 8px;
            }

            .table-header span:nth-child(4) { /* Status column */
                display: none;
            }
        }

        .stat-card-h {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 8px;
            background: #fff;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            width: 100%;
        }

        .filter-btn {
            padding: 8px 16px;
            border-radius: 99px;
            font-weight: 800;
            font-size: 14px;
            border: 2px solid #e2e8f0;
            background: #fff;
            color: #475569;
            white-space: nowrap;
            transition: 0.2s;
        }

        .filter-btn.active {
            background: #1d4ed8;
            color: #fff;
            border-color: #1d4ed8;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="px-4 flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <p class="label">Manajemen</p>
            <h1 class="font-display text-2xl font-black text-slate-900 leading-tight">Stok Bahan</h1>
        </div>
        <button wire:click="openAddModal"
            class="btn-primary flex items-center justify-center gap-2 px-5 py-3 text-base">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4" stroke="#fff" stroke-width="2.8" stroke-linecap="round" />
            </svg>
            Tambah
        </button>
    </div>

    {{-- Search --}}
    <div class="px-4 mb-4">
        <div class="relative group">
            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                <svg class="w-6 h-6 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none"
                    stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <path d="M21 21l-4.35-4.35" stroke-linecap="round" />
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari bahan..."
                class="w-full pl-14 pr-4 py-4 text-xl bg-white rounded-2xl border-2 border-slate-100 focus:border-blue-400 focus:outline-none transition-all shadow-sm font-semibold text-slate-800">
        </div>
    </div>

    <div class="px-4 pt-1 pb-32">
        {{-- Summary --}}
        <div class="grid grid-cols-3 gap-2 mb-4">
            <div class="stat-card-h shadow-sm">
                <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center text-sm">✅</div>
                <div class="flex items-center gap-1">
                    <span class="font-black text-base">{{ $summary['aman'] }}</span>
                    <span class="font-black text-[10px] text-slate-500 uppercase">Aman</span>
                </div>
            </div>
            <div class="stat-card-h shadow-sm">
                <div class="w-7 h-7 rounded-full bg-amber-100 flex items-center justify-center text-sm">⚠️</div>
                <div class="flex items-center gap-1">
                    <span class="font-black text-base text-amber-600">{{ $summary['tipis'] }}</span>
                    <span class="font-black text-[10px] text-slate-500 uppercase">Tipis</span>
                </div>
            </div>
            <div class="stat-card-h shadow-sm">
                <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center text-sm">🚨</div>
                <div class="flex items-center gap-1">
                    <span class="font-black text-base text-red-600">{{ $summary['habis'] }}</span>
                    <span class="font-black text-[10px] text-slate-500 uppercase">Habis</span>
                </div>
            </div>
        </div>

        {{-- Categories --}}
        <div class="mb-4 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            @foreach(['semua' => 'Semua', 'sayur' => '🥬 Sayur', 'protein' => '🥩 Protein', 'bumbu' => '🧄 Bumbu', 'minuman' => '🧋 Minuman', 'kering' => '🍚 Kering'] as $val => $label)
                <button wire:click="$set('filterCategory', '{{ $val }}')"
                    class="filter-btn {{ $filterCategory === $val ? 'active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>

        {{-- List --}}
        <div class="card overflow-hidden border border-slate-200/60 shadow-sm">
            <div class="table-header">
                <span></span>
                <span class="text-[11px] font-black text-slate-400 uppercase">Nama Bahan</span>
                <span class="text-[11px] font-black text-slate-400 uppercase text-right">Stok</span>
                <span class="text-[11px] font-black text-slate-400 uppercase text-center">Status</span>
                <span class="text-[11px] font-black text-slate-400 uppercase text-center">Aksi</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($ingredients as $item)
                    @php
                        $isHabis = $item->stock <= 0;
                        $isTipis = $item->stock < $item->threshold && !$isHabis;
                        $statClass = $isHabis ? 'chip-habis' : ($isTipis ? 'chip-tipis' : 'chip-aman');
                        $statLabel = $isHabis ? 'Habis' : ($isTipis ? 'Tipis' : 'Aman');
                        $ikon = ['sayur' => '🥬', 'protein' => '🥩', 'bumbu' => '🧄', 'minuman' => '🧋', 'kering' => '🍚'][$item->category] ?? '📦';
                    @endphp
                    <div class="ingredient-row fade-in" wire:key="item-{{ $item->id }}">
                        <div
                            class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-xl shadow-sm border border-slate-200/50">
                            {{ $ikon }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-black text-slate-900 text-base truncate">{{ $item->name }}</p>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">{{ $item->category }}
                            </p>
                        </div>
                        <div class="text-right">
                            <button wire:click="openRefillModal({{ $item->id }})"
                                class="font-black text-slate-900 text-base hover:text-blue-600 transition-colors">
                                {{ floatval($item->stock) }} <span
                                    class="text-xs text-slate-500 font-bold">{{ $item->unit }}</span>
                            </button>
                        </div>
                        <div class="flex justify-center row-status-desktop">
                            <span class="chip {{ $statClass }}">{{ $statLabel }}</span>
                        </div>
                        <div class="flex justify-center">
                            <button wire:click="openEditModal({{ $item->id }})"
                                class="w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" />
                                    <path d="M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 font-bold">Tidak ada bahan ditemukan.</div>
                @endforelse
            </div>
            @if($ingredients->hasMorePages())
                <div x-data="{
                        observe() {
                            let observer = new IntersectionObserver((entries) => {
                                entries.forEach(entry => {
                                    if (entry.isIntersecting) {
                                        @this.loadMore()
                                    }
                                })
                            }, {
                                rootMargin: '100px',
                            })
                            observer.observe($el)
                        }
                    }" x-init="observe()" class="py-10 flex justify-center items-center gap-2">
                    <div class="w-6 h-6 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                    <span class="text-sm font-black text-slate-400 uppercase tracking-widest">Memuat Lebih Banyak...</span>
                </div>
            @endif
        </div>

        {{-- Low Stock Alert Card --}}
        @php
            $totalLow = $summary['tipis'] + $summary['habis'];
        @endphp

        @if($totalLow > 0)
            <a href="{{ url('/belanja') }}"
                class="mt-6 block bg-red-50 border-2 border-red-100 rounded-3xl p-5 shadow-sm active:scale-[0.98] transition-all group">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center text-3xl shadow-lg shadow-red-500/30 group-hover:rotate-12 transition-transform">
                        🛒
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="font-display font-black text-red-900 text-lg">Peringatan Stok!</h3>

                        </div>
                        <p class="text-red-700 font-bold text-sm">Ada <span class="text-red-900 font-black">{{ $totalLow }}
                                bahan</span> yang sudah menipis atau habis. Segera belanja!</p>
                    </div>
                    <div class="text-red-400">
                        <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
            </a>
        @endif
    </div>

    {{-- Form Modal --}}
    @if($showModal)
        <div class="modal-overlay" wire:click="$set('showModal', false)">
            <div class="modal-box" wire:click.stop>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-display font-black text-xl text-slate-900">{{ $ingredientId ? 'Edit' : 'Tambah' }} Bahan
                    </h2>
                    <button wire:click="$set('showModal', false)"
                        class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-xl">✕</button>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="label mb-1">Nama Bahan</p>
                        <input wire:model="name" type="text" class="modal-input" placeholder="Contoh: Bawang Merah">
                        @error('name') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <p class="label mb-1">Kategori</p>
                        <select wire:model="category" class="modal-input">
                            <option value="">Pilih kategori...</option>
                            <option value="sayur">🥬 Sayur</option>
                            <option value="protein">🥩 Protein</option>
                            <option value="bumbu">🧄 Bumbu</option>
                            <option value="minuman">🧋 Minuman</option>
                            <option value="kering">🍚 Kering</option>
                        </select>
                        @error('category') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="label mb-1">Sisa Stok</p>
                            <input wire:model="stock" type="number" step="any" class="modal-input" placeholder="0">
                            @error('stock') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <p class="label mb-1">Satuan</p>
                            <select wire:model="unit" class="modal-input">
                                <option>kg</option>
                                <option>gr</option>
                                <option>liter</option>
                                <option>ml</option>
                                <option>buah</option>
                                <option>ikat</option>
                                <option>bungkus</option>
                                <option>botol</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <p class="label mb-1">Batas Minimum Stok</p>
                        <input wire:model="threshold" type="number" step="any" class="modal-input" placeholder="Contoh: 2">
                        @error('threshold') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    @if($ingredientId)
                        <button wire:click="confirmDelete({{ $ingredientId }})"
                            class="w-12 h-14 bg-red-50 text-red-600 rounded-xl flex items-center justify-center transition-colors hover:bg-red-100">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path d="M3 6h18m-2 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    @endif
                    <button wire:click="save" class="btn-primary flex-1 py-4 text-lg">Simpan Bahan</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Refill Modal --}}
    @if($showRefillModal)
        <div class="modal-overlay" wire:click="$set('showRefillModal', false)">
            <div class="modal-box" wire:click.stop>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-display font-black text-xl text-slate-900">Isi Ulang Stok</h2>
                    <button wire:click="$set('showRefillModal', false)"
                        class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-xl">✕</button>
                </div>
                <p class="font-bold text-slate-600 mb-4">Bahan: <span class="text-blue-700 font-black">{{ $name }}</span>
                </p>
                <div>
                    <p class="label mb-1">Jumlah Ditambahkan</p>
                    <input wire:model="refillAmount" type="number" step="any" class="modal-input"
                        placeholder="Masukkan jumlah..." autofocus>
                    @error('refillAmount') <span class="text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                </div>
                <button wire:click="refill" class="btn-primary w-full py-4 text-lg mt-6">✅ Tambah Stok</button>
            </div>
        </div>
    @endif

    {{-- Delete Modal --}}
    @if($showDeleteModal)
        <div class="modal-overlay" wire:click="$set('showDeleteModal', false)">
            <div class="modal-box text-center" wire:click.stop>
                <span class="text-5xl block mb-2">🗑️</span>
                <h2 class="font-display font-black text-xl text-slate-900">Hapus Bahan?</h2>
                <p class="text-slate-500 font-semibold mt-1 mb-6">"{{ $deleteName }}" akan dihapus permanen.</p>
                <div class="flex gap-3">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="flex-1 py-4 rounded-xl font-black bg-slate-100 text-slate-700">Batal</button>
                    <button wire:click="delete"
                        class="flex-1 py-4 rounded-xl font-black bg-red-600 text-white">Hapus</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Global Alert / Notification --}}
    <div x-data="{ show: false, message: '' }"
        x-on:notify.window="show = true; message = $event.detail; setTimeout(() => show = false, 2500)" x-show="show"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
        style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; pointer-events: none;">

        <div
            class="bg-slate-900/95 backdrop-blur-md text-white px-8 py-4 rounded-3xl font-black shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/10 flex flex-col items-center gap-3 scale-110">
            <div
                class="w-12 h-12 rounded-full bg-emerald-500 flex items-center justify-center text-2xl shadow-lg shadow-emerald-500/20">
                ✅
            </div>
            <span x-text="message" class="text-lg"></span>
        </div>
    </div>
</div>