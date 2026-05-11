<div>
    <style>
        .shopping-header {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            padding: 30px 24px 80px;
            position: relative;
            color: white;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }
        .header-basket {
            position: absolute;
            right: 20px;
            bottom: -10px;
            width: 140px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
        }
        .summary-card {
            background: white;
            border-radius: 24px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: -50px 20px 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
            z-index: 10;
            border: 1px solid rgba(0,0,0,0.02);
        }
        .bell-icon {
            background: #2563eb;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.25);
            flex-shrink: 0;
        }
        .item-card {
            background: white;
            border-radius: 24px;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #f1f5f9;
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.4s;
        }
        .item-card:hover {
            border-color: #dbeafe;
            background: #f8faff;
        }
        .sortable-ghost {
            opacity: 0.3;
            background: #dbeafe !important;
            border: 2px dashed #2563eb !important;
        }
        .sortable-drag {
            cursor: grabbing;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .item-card.sortable-chosen {
            transition: none !important;
        }
        .qty-stepper {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 10px;
            padding: 2px;
        }
        .step-btn {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #1e293b;
            cursor: pointer;
            border-radius: 6px;
            font-size: 14px;
        }
        .step-btn:active { background: #e2e8f0; }
        .qty-input {
            width: 32px;
            text-align: center;
            background: transparent;
            border: none;
            font-weight: 900;
            color: #1e293b;
            font-size: 14px;
        }
        .bottom-checkout {
            position: fixed;
            bottom: 16px;
            left: 16px;
            right: 16px;
            background: white;
            border-radius: 24px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
            z-index: 50;
            border: 1px solid #f1f5f9;
        }
        .checkbox-custom {
            width: 28px;
            height: 28px;
            border: 2.5px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .checkbox-custom.active {
            background: #2563eb;
            border-color: #2563eb;
        }
        .animate-slide-up { animation: slideUp 0.3s ease-out; }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
    </style>

    {{-- Header --}}
    <div class="shopping-header">
        <div class="flex items-center justify-between mb-6">
            <a href="{{ url('/stok') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white/20 backdrop-blur-md">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <div class="relative">
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 border-2 border-blue-600 rounded-full text-[10px] flex items-center justify-center font-black">3</span>
            </div>
        </div>
        
        <h1 class="font-display text-4xl font-black mb-2">Daftar Belanja</h1>
        <p class="text-blue-100 font-bold text-sm opacity-90">Pengingat barang hampir habis.<br>Otomatis dari stok.</p>
        
        <img src="https://cdn-icons-png.flaticon.com/512/3081/3081986.png" class="header-basket" alt="Basket">
    </div>

    {{-- Summary Banner --}}
    <div class="summary-card">
        <div class="bell-icon">🔔</div>
        <div class="flex-1">
            <h3 class="font-black text-slate-900 text-sm leading-tight">{{ $totalItems }} barang perlu dibeli</h3>
            <p class="text-slate-400 text-[10px] font-bold mt-0.5">Berdasarkan prediksi stok harian.</p>
        </div>
        <button wire:click="openAddModal" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-black text-[11px] flex items-center gap-1.5 shadow-md shadow-blue-500/20 active:scale-95 transition-all">
            + Tambah <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>
        </button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    {{-- List Container --}}
    <div class="px-5 mb-32">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-black text-slate-900 text-lg">Daftar Belanjaan</h2>
            <span class="text-blue-600 font-black text-xs">{{ $totalItems }} item</span>
        </div>

        <div id="shopping-list" 
             class="space-y-3"
             x-data
             x-init="
                Sortable.create($el, {
                    animation: 250,
                    handle: '.drag-handle',
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',
                    forceFallback: true,
                    fallbackTolerance: 3,
                    onEnd: (evt) => {
                        let ids = Array.from($el.querySelectorAll('.item-card')).map(el => el.getAttribute('data-id'));
                        $wire.reorder(ids);
                    }
                });
             ">
            @foreach($shoppingItems as $item)
            <div class="item-card shadow-sm border-none bg-white px-4 cursor-default {{ $item->is_bought ? 'opacity-50 grayscale bg-slate-50 border-dashed' : ($item->ingredient_id ? '' : 'border-l-4 border-blue-100') }}" data-id="{{ $item->id }}" wire:key="item-{{ $item->id }}">
                {{-- Drag Handle --}}
                <div class="drag-handle cursor-grab active:cursor-grabbing p-1 -ml-1 text-slate-300 hover:text-blue-500 transition-colors">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="5" r="0.5" fill="currentColor"/>
                        <circle cx="9" cy="12" r="0.5" fill="currentColor"/>
                        <circle cx="9" cy="19" r="0.5" fill="currentColor"/>
                        <circle cx="15" cy="5" r="0.5" fill="currentColor"/>
                        <circle cx="15" cy="12" r="0.5" fill="currentColor"/>
                        <circle cx="15" cy="19" r="0.5" fill="currentColor"/>
                    </svg>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0 {{ $item->is_bought ? 'line-through text-slate-400' : '' }}">
                    <h4 class="font-black text-slate-900 text-lg leading-tight truncate">{{ $item->name }}</h4>
                    <p class="text-slate-400 font-bold text-[11px] mt-1 uppercase tracking-tight">
                        {{ $item->ingredient_id ? 'Sisa:' : 'Manual:' }} 
                        <span class="{{ $item->is_bought ? 'text-slate-400' : 'text-blue-700' }} font-black text-sm">
                            @if($item->ingredient_id)
                                {{ floatval($item->ingredient?->stock ?? 0) }} {{ $item->unit }}
                            @else
                                {{ floatval($item->qty) }} {{ $item->unit }}
                            @endif
                        </span>
                    </p>
                </div>

                {{-- Stepper & Checkbox on same row --}}
                <div class="flex items-center gap-3">
                    @if(!$item->is_bought)
                    <div class="qty-stepper" wire:click.stop>
                        <button wire:click="decrement({{ $item->id }})" class="step-btn">−</button>
                        <input type="text" class="qty-input" value="{{ floatval($item->qty) }}" readonly>
                        <button wire:click="increment({{ $item->id }})" class="step-btn">+</button>
                    </div>
                    @endif
                    
                    <button class="checkbox-custom {{ $item->is_bought ? 'active' : '' }} mb-0" wire:click="toggleItem({{ $item->id }})">
                        @if($item->is_bought)
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Modal Add --}}
    @if($showModal)
        <div class="fixed inset-0 z-[100] flex items-end justify-center p-0">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative bg-white w-full max-w-lg rounded-t-[40px] p-8 shadow-2xl animate-slide-up">
                <div class="w-12 h-1.5 bg-slate-200 rounded-full mx-auto mb-6"></div>
                <h2 class="font-display font-black text-2xl text-slate-900 mb-6 text-center">Tambah Belanja Manual</h2>
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Barang</label>
                        <input type="text" wire:model="newManualItemName" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 font-bold focus:border-blue-500 focus:outline-none transition-all" placeholder="Contoh: Plastik Bungkus">
                        @error('newManualItemName') <span class="text-xs text-red-500 font-bold ml-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Jumlah</label>
                            <input type="number" wire:model="newManualItemQty" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 font-bold focus:border-blue-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Satuan</label>
                            <select wire:model="newManualItemUnit" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 font-bold focus:border-blue-500 focus:outline-none transition-all appearance-none">
                                <option>kg</option><option>gr</option><option>pcs</option><option>bungkus</option><option>liter</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button wire:click="closeModal" class="flex-1 py-4 bg-slate-100 rounded-2xl font-black text-slate-600 active:scale-95 transition-all">Batal</button>
                        <button wire:click="addManualItem" class="flex-1 py-4 bg-blue-600 rounded-2xl font-black text-white shadow-lg shadow-blue-500/30 active:scale-95 transition-all">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Footer Checkout --}}
    <div class="bottom-checkout">
        <div class="flex items-center gap-3 pl-3">
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-xl text-emerald-600 shadow-inner border border-emerald-100">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div>
                <h4 class="font-black text-slate-900 text-base leading-none">{{ $totalItems }} barang</h4>
                <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider my-1">Estimasi Total</p>
                <p class="text-blue-700 font-black text-base leading-none">Rp {{ number_format($totalEstimation, 0, ',', '.') }}</p>
            </div>
        </div>

        <button wire:click="markAllAsBought" class="bg-blue-600 text-white px-6 py-3.5 rounded-[20px] font-black flex flex-col items-center leading-tight shadow-lg shadow-blue-500/30 active:scale-95 transition-all">
            <div class="flex items-center gap-2">
                <div class="w-5 h-5 bg-white rounded-full flex items-center justify-center">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="#2563eb" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <span class="text-sm">Tandai Selesai</span>
            </div>
            <span class="text-[9px] opacity-80 font-bold">Update ke Stok</span>
        </button>
    </div>
</div>
