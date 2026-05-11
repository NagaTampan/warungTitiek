<div class="pg-dapur-wrapper">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0 }
        .pg-dapur {
            background: #F0F7FF;
            font-family: 'Inter', system-ui, sans-serif;
            width: 100%;
            min-height: 100vh;
            padding-bottom: 100px;
        }
        .dapur-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            padding: 0;
        }

        .hdr-blue {
            background: #254295;
            padding: 32px 24px 28px;
            border-radius: 0 0 0 0;
            position: relative;
        }

        .hdr-title { color: #fff; font-size: 24px; font-weight: 900; tracking: -0.02em; }
        .hdr-date { color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 500; margin-top: 4px; }

        .refresh-btn {
            position: absolute;
            right: 24px;
            top: 38px;
            width: 32px;
            height: 32px;
            background: #10B981;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            border: none;
            cursor: pointer;
        }

        .search-box {
            margin: -22px 20px 0;
            background: #fff;
            border-radius: 16px;
            padding: 4px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            border: 1.5px solid #E2E8F0;
            position: relative;
            z-index: 10;
        }

        .search-input {
            width: 100%;
            padding: 14px 20px;
            border: none;
            font-size: 15px;
            font-weight: 600;
            color: #1E293B;
            outline: none;
            background: transparent;
        }

        .search-input::placeholder { color: #94A3B8; font-weight: 500; }

        .card-group { padding: 20px; display: flex; flex-direction: column; gap: 16px; }

        .info-card {
            background: #fff;
            border: 1.5px solid #D6E6FF;
            border-radius: 20px;
            padding: 16px;
        }

        .card-label { color: #64748B; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; }

        .weather-tabs {
            display: flex;
            background: #E8F1FF;
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
        }

        .weather-tab {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .weather-tab.active { background: #3B82F6; color: #fff; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .weather-tab:not(.active) { color: #3B82F6; }

        .split-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .total-chip {
            background: #254295;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
        }

        .task-card {
            background: #fff;
            border: 1.5px solid #D6E6FF;
            border-radius: 24px;
            margin: 0 20px 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            transition: all 0.2s;
        }

        .task-card.cooked { opacity: 0.6; background: #F8FAFC; border-color: #E2E8F0; }

        .drag-handle { color: #CBD5E1; cursor: grab; padding: 4px; }
        .check-handle { width: 24px; height: 24px; border-radius: 50%; background: #10B981; color: #fff; display: flex; align-items: center; justify-content: center; }

        .item-icon { width: 44px; height: 44px; background: #F1F5F9; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .item-info { flex: 1; }
        .item-name { font-size: 15px; font-weight: 700; color: #1E293B; }
        .item-name.strike { text-decoration: line-through; color: #94A3B8; }

        .portions-box { background: #E0E7FF; padding: 6px 12px; border-radius: 12px; text-align: center; min-width: 60px; }
        .portions-box.cooked { background: #F1F5F9; }
        .p-num { font-size: 14px; font-weight: 900; color: #254295; line-height: 1; }
        .p-num.cooked { color: #94A3B8; }
        .p-lbl { font-size: 9px; font-weight: 700; color: #6366F1; text-transform: uppercase; margin-top: 2px; }
        .p-lbl.cooked { color: #94A3B8; }

        .action-dots { color: #94A3B8; padding: 4px; }

        .selesai-divider { display: flex; align-items: center; gap: 12px; margin: 32px 0 20px; }
        .line { flex: 1; height: 1px; background: #E2E8F0; }
        .selesai-toggle { font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 0.05em; display: flex; align-items: center; gap: 4px; }

        .factor-footer {
            margin: 20px;
            background: #fff;
            border: 1.5px solid #D6E6FF;
            border-radius: 20px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        @media (min-width: 768px) {
            .factor-footer {
                margin: 0 32px 32px;
            }
        }

        .factor-footer-l { display: flex; align-items: center; gap: 12px; }
        .factor-icon { width: 36px; height: 36px; background: #EEF2FF; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #4F46E5; }
        .factor-text { font-size: 13px; font-weight: 700; color: #1E293B; }
        .factor-sub { font-size: 11px; color: #64748B; }

        [x-cloak] { display: none !important; }

        /* Desktop Adjustments */
        @media (min-width: 768px) {
            .hdr-blue {
                padding: 40px 32px 56px;
                border-radius: 0;
            }
            .search-box {
                margin: -28px 32px 0;
            }
            .card-group {
                flex-direction: row;
                padding: 32px;
            }
            .info-card {
                flex: 1;
            }
            .split-cards {
                flex: 1;
            }
            .tasks-header {
                padding: 0 32px;
                margin-bottom: 16px;
            }
            .task-grid {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 0 32px;
            }
            .task-card {
                margin: 0;
            }
            .selesai-divider {
                padding: 0 32px !important;
            }
            .cooked-list {
                padding: 0 32px;
                display: flex;
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>

    <div class="pg-dapur">
        <!-- HEADER -->
        <div class="hdr-blue">
            <div class="dapur-container">
                <div class="hdr-title">Asisten Dapur</div>
                <div class="hdr-date">
                    @php
                        $dayMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
                        $monthMap = ['January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'];
                    @endphp
                    {{ $dayMap[now()->format('l')] }}, {{ now()->format('d') }} {{ $monthMap[now()->format('F')] }} {{ now()->format('Y') }}
                </div>
                
                <button class="refresh-btn" wire:click="$refresh">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2v6h-6"/><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M3 22v-6h6"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/></svg>
                </button>
            </div>
        </div>

        <div class="dapur-container">
            <!-- SEARCH -->
            <div class="search-box">
                <div class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </div>
                <input type="text" wire:model.live="search" placeholder="Cari menu atau kategori..." class="search-input" style="padding-left: 48px;">
            </div>

            <div class="card-group">
                <!-- WEATHER TABS -->
                <div class="info-card">
                    <div class="card-label">Kondisi Cuaca Hari Ini</div>
                    <div class="weather-tabs">
                        <button wire:click="setWeather('cerah')" class="weather-tab {{ $weather == 'cerah' ? 'active' : '' }}">
                            <span>☀️</span> Cerah
                        </button>
                        <button wire:click="setWeather('panas')" class="weather-tab {{ $weather == 'panas' ? 'active' : '' }}">
                            <span>🔥</span> Panas
                        </button>
                        <button wire:click="setWeather('hujan')" class="weather-tab {{ $weather == 'hujan' ? 'active' : '' }}">
                            <span>🌧️</span> Hujan
                        </button>
                    </div>
                </div>

                <!-- SPLIT INFO -->
            <div class="split-cards">
                <div class="info-card text-center">
                    <div class="card-label">Hari Ini</div>
                    <div class="text-xl font-black text-slate-800 tracking-tighter">{{ $dayMap[now()->format('l')] }}</div>
                    <div class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-black uppercase mt-2 inline-block">Hari Kerja</div>
                </div>
                <div class="info-card text-center">
                    <div class="card-label">Periode</div>
                    <div class="text-xl font-black text-slate-800 tracking-tighter">{{ now()->day <= 10 ? 'Awal' : (now()->day >= 25 ? 'Akhir' : 'Tengah') }}</div>
                    <div class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-[10px] font-black uppercase mt-2 inline-block">Stabil</div>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center px-5 md:px-8 tasks-header">
                <div class="text-sm font-black text-slate-800 uppercase tracking-tighter">Urutan Masak</div>
                <div class="total-chip">Total {{ $productions->sum('predicted_portions') }} porsi</div>
            </div>

            <div class="space-y-4 md:space-y-0">
                <!-- Section Aktif -->
                <div id="sortable-tasks" class="task-grid" x-init="
                Sortable.create($el, {
                    animation: 150,
                    handle: '.drag-handle',
                    ghostClass: 'opacity-50',
                    delay: 100,
                    delayOnTouchOnly: true,
                    onEnd: function (evt) {
                        const items = Array.from($el.querySelectorAll('.task-card')).map(el => el.dataset.id);
                        $wire.reorder(items);
                    }
                });
            ">
                @php 
                    $activeTasks = $productions->where('is_cooked', false);
                    $cookedTasks = $productions->where('is_cooked', true);
                @endphp

                @foreach($activeTasks as $prod)
                    <div class="task-card" 
                         data-id="{{ $prod->id }}" 
                         wire:key="p-{{ $prod->id }}"
                         x-data="{ clicked: false }"
                         x-show="!clicked"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95">
                        
                        <!-- Overlay Button (Optimistic UI) -->
                        <button type="button" 
                                @click="clicked = true; $wire.toggleCooked({{ $prod->id }})" 
                                class="absolute inset-0 w-full h-full z-10 bg-transparent border-none outline-none cursor-pointer"
                                style="-webkit-tap-highlight-color: transparent;">
                        </button>

                        <div class="drag-handle" @click.stop style="position: relative; z-index: 30; padding: 10px; margin-left: -10px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                <circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/>
                                <circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/>
                            </svg>
                        </div>

                        <div class="item-icon" style="position: relative; z-index: 5;">{{ $prod->menu->category->emoji ?? '🍳' }}</div>
                        
                        <div class="item-info" style="position: relative; z-index: 5;">
                            <div class="item-name">{{ $prod->menu->name }}</div>
                        </div>

                        <div class="portions-box" style="position: relative; z-index: 5;">
                            <div class="p-num text-white">{{ $prod->predicted_portions }}</div>
                            <div class="p-lbl text-white/70">Porsi</div>
                        </div>
                        
                        <div class="relative" x-data="{ menuOpen: false }" @click.stop style="z-index: 30;">
                            <button @click="menuOpen = !menuOpen" class="action-dots">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                            </button>
                            <div x-show="menuOpen" @click.away="menuOpen = false" x-cloak 
                                 class="absolute right-0 top-full mt-1 bg-white border border-slate-100 rounded-xl shadow-xl z-50 p-1 w-28">
                                <button class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-slate-600 hover:bg-slate-50 rounded-lg flex items-center gap-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-blue-500"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg> Edit
                                </button>
                                <button class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-red-500 hover:bg-red-50 rounded-lg flex items-center gap-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Section Selesai -->
            @if($cookedTasks->count() > 0)
                <div x-data="{ showCooked: true }" class="mt-6">
                    <div class="selesai-divider px-5">
                        <div class="line"></div>
                        <button class="selesai-toggle" @click="showCooked = !showCooked">
                            Selesai ({{ $cookedTasks->count() }}) 
                            <i data-lucide="chevron-down" class="w-3 h-3 transition-transform" :class="showCooked ? 'rotate-180' : ''"></i>
                        </button>
                        <div class="line"></div>
                    </div>
                    
                    <div x-show="showCooked" x-collapse x-cloak class="cooked-list mt-4 space-y-3">
                        @foreach($cookedTasks as $prod)
                            <div class="task-card cooked" wire:key="p-{{ $prod->id }}">
                                <button type="button" 
                                        wire:click="toggleCooked({{ $prod->id }})" 
                                        class="absolute inset-0 w-full h-full z-10 bg-transparent border-none outline-none cursor-pointer"
                                        style="-webkit-tap-highlight-color: transparent;">
                                </button>

                                <div wire:loading wire:target="toggleCooked({{ $prod->id }})" class="absolute inset-0 z-20 bg-white/30 flex items-center justify-center rounded-[24px]">
                                    <div class="w-4 h-4 border-2 border-slate-400 border-t-transparent rounded-full animate-spin"></div>
                                </div>

                                <div class="check-handle" style="position: relative; z-index: 5;">
                                    <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                </div>

                                <div class="item-icon grayscale-[0.8] opacity-50" style="position: relative; z-index: 5;">{{ $prod->menu->category->emoji ?? '🍳' }}</div>
                                
                                <div class="item-info" style="position: relative; z-index: 5;">
                                    <div class="item-name strike text-slate-400 italic font-medium">{{ $prod->menu->name }}</div>
                                </div>

                                <div class="portions-box cooked" style="position: relative; z-index: 5;">
                                    <div class="p-num cooked">{{ $prod->predicted_portions }}</div>
                                    <div class="p-lbl cooked">Porsi</div>
                                </div>
                                
                                <div class="relative" x-data="{ menuOpen: false }" @click.stop style="z-index: 30;">
                                    <button @click="menuOpen = !menuOpen" class="action-dots">
                                        <i data-lucide="more-vertical" class="w-5 h-5"></i>
                                    </button>
                                    <div x-show="menuOpen" @click.away="menuOpen = false" x-cloak 
                                         class="absolute right-0 top-full mt-1 bg-white border border-slate-100 rounded-xl shadow-xl z-50 p-1 w-28">
                                        <button class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-slate-600 hover:bg-slate-50 rounded-lg flex items-center gap-2">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-blue-500"></i> Edit
                                        </button>
                                        <button class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-red-500 hover:bg-red-50 rounded-lg flex items-center gap-2">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Factor Footer -->
        <div x-data="{ open: false }">
            <div class="factor-footer" @click="open = !open">
                <div class="factor-footer-l">
                    <div class="factor-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <div class="factor-text">Lihat Detail Faktor</div>
                        <div class="factor-sub">Cuaca, hari penting, rata-rata</div>
                    </div>
                </div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-300 transition-transform" :class="open ? 'rotate-90' : ''"><path d="m9 18 6-6-6-6"/></svg>
            </div>

            <div x-show="open" x-collapse x-cloak class="mx-5 md:mx-8 mb-5 bg-white border-1.5 border-blue-100 rounded-3xl p-6 shadow-sm overflow-hidden border">
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Menu Aktif</span>
                        <span class="text-sm font-black text-blue-900 uppercase">{{ $productions->count() }} Item</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Faktor Hari</span>
                        <span class="text-sm font-black text-blue-600">× 1.35</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-50">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Status Dapur</span>
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-black uppercase tracking-widest">
                            {{ $productions->where('is_cooked', false)->count() > 0 ? 'Sedang Memasak' : 'Siap Saji' }}
                        </span>
                    </div>
                    <div class="pt-2 flex justify-between items-end">
                        <span class="text-xs font-black text-blue-900 uppercase tracking-widest">Estimasi Total Porsi</span>
                        <span class="text-3xl font-black text-blue-600 tracking-tighter">{{ $productions->sum('predicted_portions') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[200] flex items-center justify-center p-5">
                <div class="bg-white w-full max-w-sm rounded-[2.5rem] overflow-hidden shadow-2xl animate-in zoom-in-95 duration-300">
                    <div class="p-8 bg-gradient-to-br from-blue-700 to-blue-500 text-white">
                        <h3 class="text-xl font-black italic">Tambah Jadwal Masak</h3>
                        <p class="text-xs font-medium opacity-80 mt-1">Tambahkan menu di luar daftar harian</p>
                    </div>
                    <div class="p-8 space-y-5">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Pilih Menu</label>
                            <select wire:model.live="menu_id" class="w-full px-4 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-blue-500/10">
                                <option value="">-- Pilih Menu --</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                                @endforeach
                            </select>
                            @error('menu_id') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex gap-3">
                            <button wire:click="$set('showModal', false)" class="flex-1 py-4 bg-slate-100 text-slate-500 text-[11px] font-black uppercase tracking-widest rounded-2xl">Batal</button>
                            <button wire:click="saveProduction" class="flex-2 py-4 bg-blue-600 text-white text-[11px] font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-blue-600/20">Mulai Masak</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // Fungsi untuk merender ulang ikon Lucide
        function refreshIcons() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        document.addEventListener('livewire:initialized', () => {
            refreshIcons();

            // Jalankan setiap kali Livewire selesai memproses request (update DOM)
            Livewire.hook('request.handled', ({ detail }) => {
                refreshIcons();
            });

            // Jalankan saat ada event khusus
            Livewire.on('production-added', () => {
                setTimeout(refreshIcons, 10);
            });
        });

        // Pastikan ikon juga muncul saat navigasi antar halaman (SPA mode)
        document.addEventListener('livewire:navigated', refreshIcons);
    </script>
</div>