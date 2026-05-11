<x-warung-layout>
    <x-slot name="title">Kasir</x-slot>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title>Kasir Makanan</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            soft: {
                                50: '#f8fafc', 100: '#eff6ff', 200: '#dbeafe', 300: '#93c5fd',
                                400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8',
                                800: '#1e40af', 900: '#1e3a8a'
                            }
                        },
                        fontSize: { 'xxl': ['1.75rem', { lineHeight: '2.25rem' }], 'xxxl': ['2rem', { lineHeight: '2.5rem' }], 'xxxxl': ['2.5rem', { lineHeight: '3rem' }] }
                    }
                }
            }
        </script>
        <!-- Flatpickr for Calendar Modal -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/material_blue.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
        <style>
            * {
                -webkit-tap-highlight-color: transparent;
            }

            body {
                font-size: 18px;
            }

            .no-scrollbar::-webkit-scrollbar {
                display: none;
            }

            .no-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .btn-press:active {
                transform: scale(0.97);
                transition: transform 0.1s;
            }

            .icon-min {
                stroke-width: 1.5;
                stroke-linecap: round;
                stroke-linejoin: round;
                fill: none;
                stroke: currentColor;
            }

            /* Animasi & Transisi */
            @keyframes slideUp {
                from {
                    transform: translateY(100%);
                }

                to {
                    transform: translateY(0);
                }
            }

            .animate-slide-up {
                animation: slideUp 0.3s ease-out;
            }

            @keyframes fadeToast {
                0% {
                    opacity: 0;
                    transform: translate(-50%, -10px);
                }

                100% {
                    opacity: 1;
                    transform: translate(-50%, 0);
                }
            }

            .animate-toast {
                animation: fadeToast 0.25s ease-out;
            }

            .layout-transition {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* GRID MODE - 2 Card Terpusat & Rapi */
            .view-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
                justify-items: center;
                max-width: 640px;
                margin: 0 auto;
            }

            .view-grid .menu-card {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 1rem 0.75rem;
                gap: 0.5rem;
                min-height: 160px;
                justify-content: space-between;
            }

            .view-grid .menu-emoji {
                width: 3.25rem;
                height: 3.25rem;
            }

            .view-grid .menu-emoji span {
                font-size: 1.5rem;
            }

            .view-grid .menu-title {
                font-size: 1.125rem;
            }

            .view-grid .menu-price {
                font-size: 1rem;
            }

            .view-grid .add-btn {
                width: 2.5rem;
                height: 2.5rem;
                margin-top: 0.25rem;
            }

            .view-grid .add-btn svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            .view-grid .selected-badge {
                top: 0.5rem;
                right: 0.5rem;
                padding: 0.25rem;
            }

            /* Responsive Desktop */
            @media (min-width: 768px) {
                .view-grid {
                    grid-template-columns: repeat(2, 1fr);
                    max-width: 600px;
                }

                .view-list {
                    max-width: 800px;
                }
            }

            @media (min-width: 1024px) {
                .view-grid {
                    max-width: 800px;
                    gap: 1.25rem;
                }

                .view-list {
                    max-width: 900px;
                }
            }

            /* Tooltip */
            .tooltip {
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.2s, transform 0.2s;
                transform: translateY(4px);
            }

            .tooltip-trigger:hover .tooltip,
            .tooltip-trigger:focus .tooltip {
                opacity: 1;
                transform: translateY(0);
            }

            /* Selected State */
            .menu-selected {
                border-color: #93c5fd !important;
                background-color: rgba(239, 246, 255, 0.6) !important;
                box-shadow: 0 4px 12px rgba(147, 197, 253, 0.25) !important;
            }

            /* Flatpickr Customization for Centered Modal */
            .flatpickr-calendar {
                box-shadow: none !important;
                border: none !important;
                background: transparent !important;
                width: 100% !important;
                max-width: 320px;
            }

            .flatpickr-months .flatpickr-month {
                height: 50px !important;
            }

            .flatpickr-current-month {
                font-size: 1.25rem !important;
                font-weight: 700 !important;
            }

            .flatpickr-weekday {
                font-weight: 700 !important;
                color: #64748b !important;
            }

            .flatpickr-day.selected {
                background: #2563eb !important;
                border-color: #2563eb !important;
            }

            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>

    <body class="bg-soft-50 text-black min-h-screen">
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- ==================== HEADER ==================== -->
            <header
                class="sticky top-0 lg:top-20 z-40 bg-white/80 backdrop-blur-md border-b border-soft-200/50 shadow-sm -mx-4 sm:-mx-6 lg:-mx-8 mb-6">
                <div class="flex items-center justify-between px-4 py-4">
                    <!-- Kiri: Judul -->
                    <div class="text-left">
                        <h1 class="text-2xl font-bold text-black">Kasir Makanan</h1>
                        <button id="datePickerBtn"
                            class="flex items-center gap-1 text-base text-soft-700 mt-1 hover:text-soft-900 transition-colors group">
                            <svg class="icon-min w-4 h-4 text-soft-500 group-hover:text-soft-700 transition-colors"
                                viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span id="currentDateDisplay" class="font-bold">{{ now()->translatedFormat('l, d F Y') }}</span>
                            <svg class="icon-min w-4 h-4 opacity-70" viewBox="0 0 24 24">
                                <path d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <input type="text" id="datepicker" class="hidden">
                    </div>

                    <!-- Kanan: Tombol Tambah Menu Baru -->
                    <button onclick="openAddMenuModal()"
                        class="bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-2xl p-3 btn-press flex items-center gap-2 hover:bg-emerald-200 transition-colors"
                        title="Tambah Menu Baru">
                        <svg class="icon-min w-6 h-6" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="font-bold text-lg hidden sm:inline">Tambah Menu</span>
                    </button>
                </div>

            </header>
            <!-- ==================== MODAL TAMBAH MENU BARU ==================== -->
            <div id="addMenuModal"
                class="fixed inset-0 bg-black/30 backdrop-blur-sm z-[60] hidden flex items-center justify-center p-4">
                <div class="bg-white w-full max-w-lg rounded-3xl p-6 space-y-5 animate-slide-up shadow-2xl">

                    <!-- Header Modal -->
                    <div class="flex items-center justify-between border-b border-soft-100 pb-4">
                        <div>
                            <h2 id="menuModalTitle" class="text-xxl font-bold text-black uppercase tracking-tight">Tambah Menu Baru</h2>
                            <p class="text-sm text-soft-600 font-medium">Data akan digunakan untuk analisa dapur</p>
                        </div>
                        <button onclick="closeAddMenuModal()"
                            class="bg-soft-100 rounded-xl p-3 btn-press hover:bg-soft-200 transition-colors">
                            <svg class="icon-min w-6 h-6 text-black" viewBox="0 0 24 24">
                                <path d="M18 6L6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Form -->
                    <form onsubmit="saveNewMenu(event)" class="space-y-5">

                        <!-- Nama Menu -->
                        <div>
                            <label class="block text-lg font-bold text-black mb-2">Nama Menu</label>
                            <input type="text" id="newMenuName" required placeholder="Contoh: Nasi Goreng Spesial"
                                class="w-full text-xl px-4 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-soft-50 focus:bg-white transition-colors">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Harga Jual -->
                            <div>
                                <label class="block text-lg font-bold text-black mb-2">Harga (Rp)</label>
                                <input type="number" id="newMenuPrice" required min="0" placeholder="15000"
                                    class="w-full text-xl px-4 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-soft-50 focus:bg-white transition-colors">
                            </div>

                            <!-- Stok Awal -->
                            <div>
                                <label class="block text-lg font-bold text-black mb-2">Stok Awal</label>
                                <input type="number" id="newMenuStock" required min="0" value="10"
                                    class="w-full text-xl px-4 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-soft-50 focus:bg-white transition-colors">
                                <p class="text-xs text-soft-600 mt-1 font-semibold">Porsi tersedia hari ini</p>
                            </div>
                        </div>

                        <!-- Kategori & Ikon -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-lg font-bold text-black mb-2">Kategori</label>
                                <div class="flex gap-2">
                                    <select id="newMenuCategory"
                                        class="flex-1 text-xl px-4 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-white">
                                        @foreach($categories as $cat)
                                            <option value="{{ strtolower($cat->name) }}">{{ $cat->emoji }} {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" onclick="openAddCategoryModal()"
                                        class="bg-soft-100 text-soft-700 p-3 rounded-2xl border-2 border-soft-200 btn-press hover:bg-soft-200 transition-colors">
                                        <svg class="icon-min w-6 h-6" viewBox="0 0 24 24">
                                            <path d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <!-- Emoji input diganti text karena tidak ada hidden input sebelumnya yang lengkap di paste user, saya akan sesuaikan fetch nanti atau abaikan emoji di js form -->
                        </div>

                        <!-- Checkbox Menu Harian (Penting untuk Algoritma) -->
                        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100 flex items-start gap-3 cursor-pointer"
                            onclick="document.getElementById('isDaily').click()">
                            <div class="pt-1">
                                <input type="checkbox" id="isDaily"
                                    class="w-6 h-6 text-blue-600 rounded focus:ring-blue-500 border-gray-300 cursor-pointer">
                            </div>
                            <div class="flex-1">
                                <label for="isDaily" class="text-lg font-bold text-blue-900 cursor-pointer block">Menu
                                    Harian?</label>
                                <p class="text-sm text-blue-700 mt-1 leading-relaxed">
                                    Centang jika menu ini dijual rutin setiap hari.
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Simpan -->
                        <button type="submit" id="saveMenuBtn"
                            class="w-full bg-emerald-500 text-white text-xl font-bold py-4 rounded-2xl btn-press shadow-lg hover:bg-emerald-600 transition-colors mt-2 flex items-center justify-center gap-2">
                            <svg class="icon-min w-6 h-6" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Menu
                        </button>
                    </form>
                </div>
            </div>

            <!-- ==================== MODAL TAMBAH KATEGORI BARU ==================== -->
            <div id="addCategoryModal"
                class="fixed inset-0 bg-black/30 backdrop-blur-sm z-[70] hidden flex items-center justify-center p-4">
                <div class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-5 animate-slide-up shadow-2xl">
                    <div class="flex items-center justify-between border-b border-soft-100 pb-4">
                        <h2 class="text-xl font-bold text-black uppercase tracking-tight">Kategori Baru</h2>
                        <button onclick="closeAddCategoryModal()"
                            class="bg-soft-100 rounded-xl p-2 btn-press hover:bg-soft-200 transition-colors">
                            <svg class="icon-min w-5 h-5 text-black" viewBox="0 0 24 24">
                                <path d="M18 6L6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-4 gap-3">
                            <div class="col-span-1">
                                <label class="block text-lg font-bold text-black mb-2">Ikon</label>
                                <input type="text" id="newCategoryEmoji" placeholder="🍚"
                                    class="w-full text-center text-xl px-2 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-soft-50 focus:bg-white transition-colors">
                            </div>
                            <div class="col-span-3">
                                <label class="block text-lg font-bold text-black mb-2">Nama Kategori</label>
                                <input type="text" id="newCategoryName" placeholder="Contoh: Takjil"
                                    class="w-full text-xl px-4 py-3 border-2 border-soft-200 rounded-2xl focus:border-soft-400 focus:outline-none bg-soft-50 focus:bg-white transition-colors">
                            </div>
                        </div>
                        <button onclick="saveNewCategory()"
                            class="w-full bg-soft-600 text-white text-lg font-bold py-3 rounded-2xl btn-press shadow-md hover:bg-soft-700 transition-colors">
                            Tambah Kategori
                        </button>
                    </div>
                </div>
            </div>
            <!-- ==================== CARI & TOGGLE ==================== -->
            <section
                class="sticky top-[84px] z-40 bg-white/60 backdrop-blur-sm border-b border-soft-200/50 py-4 space-y-3">
                <div class="flex gap-3">
                    <div class="relative flex-1 group">
                        <svg class="icon-min absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6 text-soft-500 group-focus-within:text-soft-700 transition-colors"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <path d="M21 21l-4.35-4.35" />
                        </svg>
                        <input type="text" placeholder="Cari menu favorit..."
                            class="w-full pl-14 pr-4 py-4 text-xl bg-white rounded-2xl border-2 border-soft-100 focus:border-soft-400 focus:outline-none transition-all shadow-sm"
                            id="searchInput" onkeyup="filterMenu()">
                    </div>
                    <div class="relative tooltip-trigger">
                        <button onclick="toggleView()"
                            class="bg-soft-100/60 border border-soft-200 rounded-2xl px-3 btn-press flex items-center justify-center text-soft-600 hover:bg-soft-200/50 transition-colors h-14 w-14"
                            aria-label="Ganti Tampilan">
                            <svg class="icon-min w-7 h-7" id="iconList" viewBox="0 0 24 24">
                                <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                            <svg class="icon-min w-7 h-7 hidden" id="iconGrid" viewBox="0 0 24 24">
                                <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z" />
                            </svg>
                        </button>

                    </div>
                </div>

                <div class="flex gap-3 overflow-x-auto no-scrollbar pb-1 px-1" id="categoryButtons">
                    <button onclick="filterCategory('semua')"
                        class="category-btn active-cat whitespace-nowrap px-6 py-3.5 rounded-2xl text-lg font-black border-2 transition-all btn-press bg-soft-100 border-soft-300 text-soft-900"
                        data-cat="semua">🍽️ Semua</button>
                    @php
                        $categoryData = \App\Models\Category::all();
                    @endphp
                    @foreach($categoryData as $cat)
                        <button onclick="filterCategory('{{ strtolower($cat->name) }}')"
                            class="category-btn whitespace-nowrap px-6 py-3.5 rounded-2xl text-lg font-black border-2 border-soft-100 text-soft-700 bg-white transition-all btn-press hover:border-soft-200"
                            data-cat="{{ strtolower($cat->name) }}">{{ $cat->emoji ?? '📦' }} {{ $cat->name }}</button>
                    @endforeach
                </div>
            </section>

            <!-- ==================== DAFTAR MENU ==================== -->
            <main class="py-5 pb-48">
                <div id="menuContainer" class="view-list flex flex-col gap-4 layout-transition">

                    @foreach($menus as $item)
                        <div class="menu-card relative w-full bg-white rounded-3xl shadow-sm border border-soft-100 p-4 flex items-center gap-4 hover:shadow-lg transition-all"
                            data-name="{{ $item->name }}" data-price="{{ $item->price }}"
                            data-cat="{{ strtolower($item->category->name ?? 'lainnya') }}"
                            data-daily="{{ $item->is_daily ? 'true' : 'false' }}">
                            
                            <div onclick="addToCart('{{ $item->name }}', {{ $item->price }})" class="flex-1 flex items-center gap-4 cursor-pointer min-w-0">
                                @if($item->is_daily)
                                    <div
                                        class="absolute top-3 left-3 bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-lg border border-blue-200 z-10">
                                        HARIAN</div>
                                @endif
                                <div
                                    class="selected-badge absolute top-3 right-3 hidden bg-white rounded-full p-1.5 shadow-sm border border-soft-200">
                                    <svg class="icon-min w-5 h-5 text-soft-600" viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div
                                    class="menu-emoji bg-soft-100/60 rounded-2xl w-16 h-16 flex items-center justify-center flex-shrink-0">
                                    <span class="text-4xl">{{ $item->category->emoji ?? '🍽️' }}</span>
                                </div>
                                <div class="menu-content flex-1 text-left min-w-0">
                                    <h3 class="menu-title text-xl font-bold text-black truncate">{{ $item->name }}</h3>
                                    <p class="menu-price text-lg text-soft-700 font-semibold">Rp
                                        {{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div onclick="addToCart('{{ $item->name }}', {{ $item->price }})"
                                    class="add-btn bg-soft-300/40 rounded-full w-12 h-12 flex items-center justify-center flex-shrink-0 hover:bg-soft-300/60 transition-colors cursor-pointer">
                                    <svg class="icon-min w-6 h-6 text-soft-700" viewBox="0 0 24 24">
                                        <path d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>

                                <!-- Action Dots -->
                                <div class="relative" x-data="{ menuOpen: false }" @click.stop style="z-index: 30;">
                                    <button @click="menuOpen = !menuOpen" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-soft-100 transition-colors text-soft-400 hover:text-soft-700 focus:outline-none">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                    <div x-show="menuOpen" @click.away="menuOpen = false" x-cloak 
                                         class="absolute right-0 top-full mt-1 bg-white border border-slate-100 rounded-xl shadow-xl z-50 p-1 w-28 overflow-hidden">
                                        <button onclick="editMenu({{ $item->toJson() }})" class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-slate-600 hover:bg-slate-50 rounded-lg flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg> Edit
                                        </button>
                                        <button onclick="deleteMenu({{ $item->id }}, '{{ $item->name }}')" class="w-full text-left px-3 py-2 text-[11px] font-black uppercase text-red-500 hover:bg-red-50 rounded-lg flex items-center gap-2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div id="emptyMessage"
                        class="{{ $menus->count() > 0 ? 'hidden' : '' }} text-center py-24 bg-white rounded-3xl border-4 border-dashed border-soft-50">
                        <span class="text-7xl block mb-4">🔍</span>
                        <p class="text-xxl font-black text-soft-700 uppercase tracking-tight">Menu tidak ditemukan</p>
                        <p class="text-lg text-soft-600 mt-2 font-medium">Coba gunakan kata kunci lain</p>
                    </div>
                </div>
            </main>
        </div>

        <!-- ==================== FLOATING CART BAR ==================== -->
        <div id="cartBar" class="fixed bottom-16 left-0 right-0 max-w-lg mx-auto hidden z-40 px-4">
            <div class="bg-white/90 backdrop-blur-md border-t border-soft-200/60 shadow-xl rounded-t-3xl px-5 py-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="bg-soft-200/60 text-soft-800 rounded-full w-11 h-11 flex items-center justify-center">
                            <span id="cartCount" class="text-lg font-bold">0</span>
                        </div>
                        <span class="text-xl font-bold text-black">Item di Pesanan</span>
                    </div>
                    <button onclick="toggleCartDetail()"
                        class="text-soft-600 text-xl font-semibold btn-press px-4 py-2 rounded-xl bg-soft-100/50">Detail</button>
                </div>
                <div
                    class="flex items-center justify-between mb-4 bg-soft-50 rounded-2xl px-5 py-4 border border-soft-200/50">
                    <span class="text-xl font-bold text-soft-800">Total:</span>
                    <span id="cartTotal" class="text-xxxl font-black text-soft-700">Rp 0</span>
                </div>
                <button onclick="showPayment()"
                    class="w-full bg-emerald-500 text-white text-xxl font-bold py-4 rounded-2xl btn-press shadow-md flex items-center justify-center gap-3 hover:bg-emerald-600 transition-colors">
                    <svg class="icon-min w-7 h-7" viewBox="0 0 24 24">
                        <path
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Bayar Sekarang
                </button>
            </div>
        </div>

        <!-- ==================== CART DETAIL MODAL ==================== -->
        <div id="cartModal" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 hidden flex items-end">
            <div class="bg-white w-full max-w-lg mx-auto rounded-t-3xl max-h-[85vh] overflow-y-auto animate-slide-up">
                <div
                    class="sticky top-0 bg-white/90 backdrop-blur px-6 py-5 border-b border-soft-200/50 flex items-center justify-between z-10">
                    <h2 class="text-xxl font-bold text-black">Pesanan Anda</h2>
                    <button onclick="toggleCartDetail()" class="bg-soft-100 rounded-xl p-3 btn-press text-black"><svg
                            class="icon-min w-6 h-6" viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg></button>
                </div>
                <div id="cartItems" class="px-6 py-4 pb-52 space-y-4"></div>
                <div id="cartEmpty" class="px-6 py-12 text-center"><span class="text-7xl block mb-4">🛒</span>
                    <p class="text-xxl font-bold text-soft-400">Belum ada pesanan</p>
                    <p class="text-lg text-soft-400 mt-2">Tap tombol + untuk menambah</p>
                </div>
                <div id="cartFooter"
                    class="sticky bottom-12 bg-white/90 backdrop-blur px-6 py-5 border-t border-soft-200/50 space-y-4">
                    <div class="flex items-center justify-between"><span class="text-xl font-bold text-black">Total
                            Bayar:</span><span id="modalTotal" class="text-xxxl font-black text-soft-700">Rp 0</span>
                    </div>
                    <button onclick="showPayment()"
                        class="w-full bg-emerald-500 text-white text-xxl font-bold py-4 rounded-2xl btn-press shadow-md flex items-center justify-center gap-3 hover:bg-emerald-600 transition-colors">
                        <svg class="icon-min w-7 h-7" viewBox="0 0 24 24">
                            <path
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>Bayar Sekarang</button>
                </div>
            </div>
        </div>

        <!-- ==================== PAYMENT MODAL (SWIPE TO CLOSE) ==================== -->
        <div id="paymentModal"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[60] hidden flex items-end sm:items-center justify-center">
            <!-- Overlay Click to Close -->
            <div class="absolute inset-0" onclick="closePayment()"></div>

            <!-- Modal Container -->
            <div id="paymentModalContent"
                class="bg-white w-full max-w-lg rounded-t-3xl sm:rounded-3xl shadow-2xl relative z-10 flex flex-col max-h-[90vh] transition-transform duration-200 ease-out will-change-transform touch-pan-y"
                style="transform: translateY(0);">

                <!-- HANDLE / CEKUNGAN (Area Seret) -->
                <div id="swipeHandle"
                    class="w-full h-8 flex items-center justify-center cursor-grab active:cursor-grabbing shrink-0 bg-white rounded-t-3xl sticky top-0 z-20">
                    <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
                </div>

                <!-- Header Modal -->
                <div class="px-6 pb-4 pt-0 border-b border-gray-100 bg-white shrink-0">
                    <div class="text-center">
                        <div
                            class="bg-blue-50 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 border-2 border-blue-100">
                            <svg class="icon-min w-10 h-10 text-blue-600" viewBox="0 0 24 24">
                                <path
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-black text-gray-900">Pembayaran</h2>
                        <p class="text-lg text-gray-500 mt-1 font-medium">Total yang harus dibayar</p>
                    </div>

                    <!-- Total Tagihan -->
                    <div class="bg-blue-50 rounded-xl px-6 py-4 text-center border-2 border-blue-200 mt-4">
                        <p class="text-lg text-blue-700 font-bold">Total Tagihan</p>
                        <p id="paymentTotal" class="text-4xl font-black text-blue-900">Rp 0</p>
                    </div>
                </div>

                <!-- Body Modal (Scrollable) -->
                <div class="overflow-y-auto px-6 py-6 space-y-6 custom-scrollbar">
                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="text-xl font-bold text-gray-900 block mb-3">Metode Pembayaran:</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button onclick="selectPayment(this, 'cash')"
                                class="payment-method bg-emerald-600 text-white border-2 border-emerald-700 rounded-xl py-4 text-lg font-bold btn-press flex flex-col items-center gap-1 shadow-sm">
                                <span class="text-3xl">💵</span><span>Tunai</span>
                            </button>
                            <button onclick="selectPayment(this, 'qris')"
                                class="payment-method bg-white text-gray-700 border-2 border-gray-300 rounded-xl py-4 text-lg font-bold btn-press flex flex-col items-center gap-1 hover:bg-gray-50">
                                <span class="text-3xl">📱</span><span>QRIS</span>
                            </button>
                        </div>
                    </div>



                    <!-- Input Uang Tunai -->
                    <div id="cashInput">
                        <label class="text-xl font-bold text-gray-900 block mb-3">Uang Diterima:</label>
                        <input type="number" id="cashAmount" placeholder="Ketik jumlah uang..."
                            class="w-full text-2xl font-bold px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-blue-600 focus:outline-none text-center bg-gray-50 transition-colors"
                            oninput="calculateChange()">

                        <!-- Quick Amounts -->
                        <div class="grid grid-cols-3 gap-2 mt-3" id="quickAmounts"></div>

                        <!-- Kembalian (Muncul Dinamis) -->
                        <div id="changeSection"
                            class="hidden mt-4 bg-green-50 border-2 border-green-200 rounded-xl px-5 py-4 text-center animate-slide-up">
                            <p class="text-lg font-bold text-green-800">Kembalian:</p>
                            <p id="changeAmount" class="text-3xl font-black text-green-700">Rp 0</p>
                        </div>
                    </div>

                    <!-- QRIS Image Section -->
                    <div id="qrisSection" class="hidden mt-4 text-center animate-slide-up">
                        @if(auth()->user()->qris_path)
                            <img src="{{ asset('storage/' . auth()->user()->qris_path) }}" class="mx-auto rounded-xl w-64 h-64 object-contain border-2 border-soft-200">
                            <p class="mt-4 text-sm text-soft-500 font-bold">Silakan minta pelanggan untuk scan kode QRIS ini.</p>
                        @else
                            <div class="bg-red-50 p-4 rounded-xl border border-red-200">
                                <p class="text-red-600 font-bold text-lg">⚠️ Anda belum mengupload QRIS.</p>
                                <p class="text-sm text-red-500 mt-1">Silakan upload gambar QRIS Anda di menu Profile > Edit Profil terlebih dahulu.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Modal (Sticky di bawah, Aman dari Bottom Bar) -->
                <!-- pb-8 atau pb-10 memberikan jarak aman dari bottom bar navigasi -->
                <div class="p-6 pt-2 border-t border-gray-200 bg-white rounded-b-3xl shrink-0 pb-8 sm:pb-6 mb-8">
                    <div class="flex gap-3">
                        <button onclick="closePayment()"
                            class="flex-1 bg-gray-100 text-gray-700 text-xl font-bold py-4 rounded-xl btn-press border-2 border-gray-200 hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button onclick="processPayment(event)"
                            class="flex-[2] bg-emerald-600 text-white text-xl font-bold py-4 rounded-xl btn-press shadow-lg flex items-center justify-center gap-2 hover:bg-emerald-700 transition-colors border-b-4 border-emerald-800 active:border-b-0 active:mt-1">
                            <svg class="icon-min w-7 h-7" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                            Konfirmasi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== SUCCESS MODAL ==================== -->
        <div id="successModal"
            class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-lg rounded-3xl p-8 text-center space-y-6">
                <div class="bg-green-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto"><svg
                        class="icon-min w-14 h-14 text-green-600" viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7" />
                    </svg></div>
                <div>
                    <h2 class="text-xxxl font-bold text-black">Pembayaran Berhasil!</h2>
                    <p id="successDetail" class="text-xl text-soft-500 mt-2"></p>
                </div>
                <div class="bg-soft-100/50 rounded-2xl px-5 py-4 border border-soft-200/40">
                    <p class="text-lg text-soft-700 font-bold">No. Pesanan: <span id="orderNumber"
                            class="text-xxl">#001</span></p>
                </div>
                <button onclick="resetAll()"
                    class="w-full bg-emerald-500 text-white text-xxl font-bold py-5 rounded-2xl btn-press shadow-md hover:bg-emerald-600 transition-colors">Pesanan
                    Baru</button>
            </div>
        </div>

        <!-- ==================== CALENDAR MODAL (CENTERED) ==================== -->
        <div id="calendarModal"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4"
            onclick="closeCalendar()">
            <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden animate-slide-up"
                onclick="event.stopPropagation()">
                <div class="p-4 border-b border-soft-100 flex items-center justify-between bg-soft-50">
                    <h3 class="text-xl font-bold text-black ml-2">Pilih Tanggal</h3>
                    <button onclick="closeCalendar()" class="p-2 hover:bg-soft-200 rounded-xl transition-colors">
                        <svg class="icon-min w-6 h-6 text-soft-600" viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div id="calendarContainer" class="p-2">
                    <!-- Flatpickr Injected Here -->
                </div>
                <div class="p-4 bg-soft-50 border-t border-soft-100">
                    <button onclick="closeCalendar()"
                        class="w-full bg-soft-600 text-white font-bold py-3 rounded-xl hover:bg-soft-700 transition-colors">Selesai</button>
                </div>
            </div>
        </div>

        <!-- CSRF TOKEN -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- ==================== JAVASCRIPT ==================== -->
        <script>
            let cart = [];
            let selectedPayment = 'cash';
            let orderCount = 0;
            let isGridView = false;

            function formatRupiah(a) { return 'Rp ' + a.toLocaleString('id-ID'); }

            function toggleView() {
                isGridView = !isGridView;
                const container = document.getElementById('menuContainer');
                const iconList = document.getElementById('iconList');
                const iconGrid = document.getElementById('iconGrid');

                if (isGridView) {
                    container.classList.remove('view-list', 'flex', 'flex-col', 'gap-4');
                    container.classList.add('view-grid');
                    iconList.classList.add('hidden');
                    iconGrid.classList.remove('hidden');
                } else {
                    container.classList.remove('view-grid');
                    container.classList.add('view-list', 'flex', 'flex-col', 'gap-4');
                    iconList.classList.remove('hidden');
                    iconGrid.classList.add('hidden');
                }
            }

            function updateItemSelection() {
                const cartNames = new Set(cart.map(i => i.name));
                document.querySelectorAll('.menu-card').forEach(card => {
                    const isSelected = cartNames.has(card.dataset.name);
                    card.classList.toggle('menu-selected', isSelected);
                    card.querySelector('.selected-badge').classList.toggle('hidden', !isSelected);
                });
            }

            function filterCategory(cat) {
                document.querySelectorAll('.category-btn').forEach(btn => {
                    const isCat = btn.dataset.cat === cat;
                    if (isCat) {
                        btn.classList.add('active-cat');
                        btn.className = btn.className.replace(/bg-white text-soft-700 border-soft-200/g, 'bg-soft-200/50 border-soft-300 text-soft-800');
                    } else {
                        btn.classList.remove('active-cat');
                        btn.className = btn.className.replace(/bg-soft-200\/50 border-soft-300 text-soft-800/g, 'bg-white text-soft-700 border-soft-200');
                    }
                });
                applyFilters();
            }

            function filterMenu() {
                applyFilters();
            }

            function applyFilters() {
                const activeCatBtn = document.querySelector('.active-cat');
                const cat = activeCatBtn ? activeCatBtn.dataset.cat : 'semua';
                const query = document.getElementById('searchInput').value.toLowerCase();
                
                // Get date from flatpickr
                let isToday = true;
                if (fp && fp.selectedDates.length > 0) {
                    const selectedDateStr = fp.formatDate(fp.selectedDates[0], "Y-m-d");
                    const todayStr = "{{ now()->format('Y-m-d') }}";
                    isToday = selectedDateStr === todayStr;
                }

                document.querySelectorAll('.menu-card').forEach(item => {
                    const matchesCat = (cat === 'semua' || item.dataset.cat === cat);
                    const matchesQuery = item.dataset.name.toLowerCase().includes(query);
                    const isDaily = item.dataset.daily === 'true';
                    const matchesDate = isToday || isDaily;

                    const shouldShow = matchesCat && matchesQuery && matchesDate;
                    item.classList.toggle('hidden', !shouldShow);
                });
                checkEmpty();
            }

            function checkEmpty() {
                document.getElementById('emptyMessage').classList.toggle('hidden', document.querySelectorAll('.menu-card:not(.hidden)').length > 0);
            }

            function addToCart(name, price) {
                const existing = cart.find(i => i.name === name);
                existing ? existing.qty++ : cart.push({ name, price, qty: 1 });
                updateCartUI(); updateItemSelection();
                showToast(`${name} ditambahkan!`);
            }

            function removeFromCart(index) {
                cart[index].qty > 1 ? cart[index].qty-- : cart.splice(index, 1);
                updateCartUI(); updateItemSelection();
            }

            function increaseQty(index) { cart[index].qty++; updateCartUI(); }
            function getTotal() { return cart.reduce((s, i) => s + i.price * i.qty, 0); }
            function getTotalItems() { return cart.reduce((s, i) => s + i.qty, 0); }

            function updateCartUI() {
                const total = getTotal(), count = getTotalItems();
                ['cartCount', 'cartTotal', 'modalTotal', 'paymentTotal'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = id === 'cartCount' ? count : formatRupiah(total);
                });
                document.getElementById('cartBar').classList.toggle('hidden', count === 0);

                const cartItemsEl = document.getElementById('cartItems');
                const cartEmptyEl = document.getElementById('cartEmpty');
                const cartFooterEl = document.getElementById('cartFooter');

                if (count === 0) {
                    cartEmptyEl.classList.remove('hidden');
                    cartItemsEl.classList.add('hidden');
                    cartFooterEl.classList.add('hidden');
                } else {
                    cartEmptyEl.classList.add('hidden');
                    cartItemsEl.classList.remove('hidden');
                    cartFooterEl.classList.remove('hidden');

                    // Generate HTML Cart Items dengan Input Number
                    cartItemsEl.innerHTML = cart.map((item, i) => `
                    <div class="flex items-center justify-between bg-soft-50 rounded-2xl px-4 py-4 border border-soft-100">
                        <div class="flex-1 min-w-0 pr-2">
                            <h4 class="text-xl font-bold text-black truncate">${item.name}</h4>
                            <p class="text-lg text-soft-700 font-semibold">${formatRupiah(item.price * item.qty)}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="removeFromCart(${i})" class="bg-red-50 text-red-500 rounded-xl w-10 h-10 flex items-center justify-center text-xl font-bold btn-press border border-red-100">−</button>
                            
                            <!-- INPUT QUANTITY YANG BISA DIKETIK -->
                            <input 
                                type="number" 
                                value="${item.qty}" 
                                min="1" 
                                onchange="updateQtyManual(${i}, this.value)"
                                class="w-16 h-10 text-center text-xl font-bold bg-white border border-soft-200 rounded-lg focus:border-soft-400 focus:outline-none appearance-none"
                            >
                            
                            <button onclick="increaseQty(${i})" class="bg-soft-100/60 text-soft-700 rounded-xl w-10 h-10 flex items-center justify-center text-xl font-bold btn-press border border-soft-200/50">+</button>
                        </div>
                    </div>
                `).join('');
                }
                updateQuickAmounts(total);
            }

            // --- FUNGSI MODAL TAMBAH MENU ---
            let editingMenuId = null;

            function openAddMenuModal() {
                editingMenuId = null;
                document.getElementById('menuModalTitle').textContent = 'Tambah Menu Baru';
                document.getElementById('addMenuModal').classList.remove('hidden');
            }

            function closeAddMenuModal() {
                document.getElementById('addMenuModal').classList.add('hidden');
                // Reset form values
                document.getElementById('newMenuName').value = '';
                document.getElementById('newMenuPrice').value = '';
                document.getElementById('newMenuStock').value = '10';
                document.getElementById('isDaily').checked = false;
                editingMenuId = null;
            }

            // --- FUNGSI SIMPAN MENU BARU / UPDATE ---
            function saveNewMenu(e) {
                e.preventDefault();
                const saveBtn = document.getElementById('saveMenuBtn');
                saveBtn.disabled = true;
                saveBtn.innerHTML = 'Menyimpan...';

                const name = document.getElementById('newMenuName').value.trim();
                const price = parseInt(document.getElementById('newMenuPrice').value);
                const stock = parseInt(document.getElementById('newMenuStock').value);
                const category = document.getElementById('newMenuCategory').value;
                const isDaily = document.getElementById('isDaily').checked;
                const emoji = '🍽️'; 

                const url = editingMenuId ? `/kasir/menu/${editingMenuId}` : '/kasir/menu';
                const method = editingMenuId ? 'PUT' : 'POST';

                fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        name: name,
                        price: price,
                        stock: stock,
                        category: category,
                        image: emoji,
                        is_daily: isDaily
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(editingMenuId ? 'Menu berhasil diupdate!' : `Menu "${name}" berhasil ditambahkan!`);
                            setTimeout(() => window.location.reload(), 500);
                        } else {
                            showToast(data.message || 'Gagal menyimpan menu.', 'error');
                            saveBtn.disabled = false;
                            saveBtn.innerHTML = '<svg class="icon-min w-6 h-6" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg> Simpan Menu';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Terjadi kesalahan server.', 'error');
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = '<svg class="icon-min w-6 h-6" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg> Simpan Menu';
                    });
            }

            function editMenu(item) {
                editingMenuId = item.id;
                document.getElementById('menuModalTitle').textContent = 'Edit Menu: ' + item.name;
                document.getElementById('newMenuName').value = item.name;
                document.getElementById('newMenuPrice').value = item.price;
                document.getElementById('newMenuStock').value = item.stock || 10;
                document.getElementById('newMenuCategory').value = item.category ? item.category.name.toLowerCase() : 'lainnya';
                document.getElementById('isDaily').checked = item.is_daily;
                document.getElementById('addMenuModal').classList.remove('hidden');
            }

            function deleteMenu(id, name) {
                if (!confirm(`Apakah Anda yakin ingin menghapus menu "${name}"?`)) return;

                fetch(`/kasir/menu/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(`Menu "${name}" berhasil dihapus!`);
                        setTimeout(() => window.location.reload(), 500);
                    } else {
                        showToast(data.message || 'Gagal menghapus menu', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Gagal menghapus menu', 'error');
                });
            }

            function toggleCartDetail() { document.getElementById('cartModal').classList.toggle('hidden'); }

            function showPayment() {
                if (cart.length === 0) return;
                document.getElementById('cartModal').classList.add('hidden');
                document.getElementById('paymentModal').classList.remove('hidden');
                document.getElementById('cashAmount').value = '';
                document.getElementById('changeSection').classList.add('hidden');
                selectPayment(document.querySelector('.payment-method'), 'cash');
            }

            function closePayment() { document.getElementById('paymentModal').classList.add('hidden'); }

            function selectPayment(btn, method) {
                selectedPayment = method;
                document.querySelectorAll('.payment-method').forEach(b => {
                    const isSel = b === btn;
                    b.className = isSel
                        ? 'payment-method bg-emerald-500 text-white border-2 border-emerald-500 rounded-2xl py-4 text-lg font-bold btn-press flex flex-col items-center gap-1'
                        : 'payment-method bg-white text-soft-700 border-2 border-soft-200 rounded-2xl py-4 text-lg font-bold btn-press flex flex-col items-center gap-1';
                });
                document.getElementById('cashInput').classList.toggle('hidden', method !== 'cash');
                document.getElementById('qrisSection').classList.toggle('hidden', method !== 'qris');
            }

            function updateQuickAmounts(total) {
                const container = document.getElementById('quickAmounts');
                if (total === 0) { container.innerHTML = ''; return; }
                const amounts = [total];
                const r1 = Math.ceil(total / 10000) * 10000; if (r1 > total) amounts.push(r1);
                const r2 = Math.ceil(total / 50000) * 50000; if (r2 > total && !amounts.includes(r2)) amounts.push(r2);
                container.innerHTML = amounts.slice(0, 3).map(amt => `<button onclick="setCashAmount(${amt})" class="bg-soft-100/50 text-soft-700 border border-soft-200/50 rounded-xl py-3 text-lg font-bold btn-press hover:bg-soft-200/50">${formatRupiah(amt)}</button>`).join('');
            }
            // --- LOGIKA SWIPE DOWN TO CLOSE MODAL PEMBAYARAN ---
            const modalContent = document.getElementById('paymentModalContent');
            const swipeHandle = document.getElementById('swipeHandle');
            let startY = 0;
            let currentY = 0;
            let isModalDragging = false; // renamed from isDragging to prevent global conflicts if any
            const threshold = 100;

            function initSwipeModal() {
                modalContent.addEventListener('touchstart', handleStart, { passive: true });
                modalContent.addEventListener('touchmove', handleMove, { passive: false });
                modalContent.addEventListener('touchend', handleEnd);

                swipeHandle.addEventListener('mousedown', handleStart);
                document.addEventListener('mousemove', handleMove);
                document.addEventListener('mouseup', handleEnd);
            }

            function handleStart(e) {
                if (e.target === swipeHandle || swipeHandle.contains(e.target) || document.querySelector('.custom-scrollbar').scrollTop === 0) {
                    isModalDragging = true;
                    startY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;
                    modalContent.style.transition = 'none';
                }
            }

            function handleMove(e) {
                if (!isModalDragging) return;

                const y = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;
                const diff = y - startY;

                if (diff > 0) {
                    if (e.cancelable) e.preventDefault();
                    currentY = diff;
                    modalContent.style.transform = `translateY(${currentY}px)`;
                }
            }

            function handleEnd(e) {
                if (!isModalDragging) return;
                isModalDragging = false;
                modalContent.style.transition = 'transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1)';

                if (currentY > threshold) {
                    modalContent.style.transform = `translateY(100%)`;
                    setTimeout(() => {
                        closePayment();
                        modalContent.style.transform = 'translateY(0)';
                    }, 300);
                } else {
                    modalContent.style.transform = 'translateY(0)';
                }
                currentY = 0;
            }

            let fp;

            document.addEventListener('DOMContentLoaded', () => {
                initSwipeModal();

                fp = flatpickr("#datepicker", {
                    inline: true,
                    appendTo: document.getElementById('calendarContainer'),
                    dateFormat: "l, d F Y",
                    locale: "id",
                    defaultDate: "{{ now()->format('Y-m-d') }}",
                    onChange: function (selectedDates, dateStr, instance) {
                        document.getElementById('currentDateDisplay').textContent = dateStr;

                        const container = document.getElementById('menuContainer');
                        container.style.opacity = '0.5';
                        container.style.filter = 'blur(2px)';

                        showToast(`📅 Menampilkan menu untuk ${dateStr}`);

                        setTimeout(() => {
                            const allCards = Array.from(document.querySelectorAll('.menu-card'));
                            const dailyCards = allCards.filter(c => c.dataset.daily === 'true');
                            const seasonalCards = allCards.filter(c => c.dataset.daily !== 'true');

                            const shuffledSeasonal = seasonalCards.sort(() => Math.random() - 0.5);

                            // Re-append to container for shuffle effect
                            const emptyMsg = document.getElementById('emptyMessage');
                            container.innerHTML = '';
                            dailyCards.forEach(card => container.appendChild(card));
                            shuffledSeasonal.forEach(card => container.appendChild(card));
                            container.appendChild(emptyMsg);

                            applyFilters();

                            container.style.opacity = '1';
                            container.style.filter = 'none';
                        }, 500);
                    }
                });

                document.getElementById('datePickerBtn').addEventListener('click', () => {
                    openCalendar();
                });
            });

            function openCalendar() {
                document.getElementById('calendarModal').classList.remove('hidden');
                document.getElementById('calendarModal').classList.add('flex');
            }

            function closeCalendar() {
                document.getElementById('calendarModal').classList.add('hidden');
                document.getElementById('calendarModal').classList.remove('flex');
            }

            function setCashAmount(amount) { document.getElementById('cashAmount').value = amount; calculateChange(); }
            function calculateChange() {
                const total = getTotal(), cash = parseInt(document.getElementById('cashAmount').value) || 0, change = cash - total;
                const section = document.getElementById('changeSection'), amountEl = document.getElementById('changeAmount');
                if (cash > 0 && change >= 0) { section.classList.remove('hidden'); amountEl.textContent = formatRupiah(change); }
                else { section.classList.add('hidden'); }
            }

            function processPayment() {
                const total = getTotal();
                const cashReceived = parseInt(document.getElementById('cashAmount').value) || 0;
                
                if (selectedPayment === 'cash' && cashReceived < total) { 
                    showToast('Uang tidak cukup!', 'error'); 
                    return; 
                }

                // Persiapkan data pesanan untuk disimpan
                const items = cart.map(item => ({
                    name: item.name,
                    price: item.price,
                    qty: item.qty
                }));

                // Kirim ke backend
                const confirmBtn = event.currentTarget;
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = 'Memproses...';

                fetch('{{ route('kasir.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        total_amount: total,
                        payment_method: selectedPayment === 'cash' ? 'Tunai' : 'QRIS',
                        items: items
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('paymentModal').classList.add('hidden');
                        document.getElementById('successModal').classList.remove('hidden');
                        document.getElementById('orderNumber').textContent = '#' + String(data.data.id).padStart(3, '0');
                        document.getElementById('successDetail').textContent = selectedPayment === 'cash'
                            ? `Tunai: ${formatRupiah(cashReceived)} | Kembalian: ${formatRupiah(cashReceived - total)}`
                            : 'Pembayaran via QRIS berhasil';
                        
                        cart = []; 
                        updateCartUI(); 
                        updateItemSelection();
                    } else {
                        showToast(data.message || 'Gagal menyimpan transaksi', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Terjadi kesalahan server saat menyimpan transaksi', 'error');
                })
                .finally(() => {
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = `<svg class="icon-min w-7 h-7" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg> Konfirmasi`;
                });
            }

            function resetAll() {
                document.getElementById('successModal').classList.add('hidden');
                document.getElementById('searchInput').value = '';
                filterCategory('semua'); filterMenu();
            }

            function showToast(message, type = 'success') {
                const old = document.getElementById('toast'); if (old) old.remove();
                const toast = document.createElement('div');
                toast.id = 'toast';
                toast.className = `fixed top-24 left-1/2 -translate-x-1/2 z-[60] ${type === 'error' ? 'bg-red-400' : 'bg-soft-400'} text-white px-6 py-4 rounded-2xl shadow-lg text-xl font-bold flex items-center gap-3 animate-toast`;
                toast.innerHTML = `<span>${type === 'error' ? '⚠️' : '✅'}</span><span>${message}</span>`;
                document.body.appendChild(toast);
                setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.3s'; setTimeout(() => toast.remove(), 300); }, 1500);
            }

            function updateQtyManual(index, newValue) {
                let val = parseInt(newValue);
                if (isNaN(val) || val < 1) {
                    val = 1;
                }
                cart[index].qty = val;
                updateCartUI();
            }
            function openAddCategoryModal() {
                document.getElementById('addCategoryModal').classList.remove('hidden');
            }

            function closeAddCategoryModal() {
                document.getElementById('addCategoryModal').classList.add('hidden');
            }

            function saveNewCategory() {
                const name = document.getElementById('newCategoryName').value;
                const emoji = document.getElementById('newCategoryEmoji').value || '🍽️';
                if (!name) { showToast('Nama kategori harus diisi', 'error'); return; }

                fetch('{{ route('kasir.category.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name: name, emoji: emoji })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast('Kategori berhasil ditambahkan!');
                        
                        // Tambah ke select option
                        const select = document.getElementById('newMenuCategory');
                        const option = document.createElement('option');
                        option.value = data.category.name.toLowerCase();
                        option.textContent = data.category.name;
                        select.appendChild(option);
                        select.value = option.value;

                        // Tambah ke filter bar (opsional, tapi bagus untuk UX)
                        // Karena filter bar biasanya butuh reload atau dirender ulang dari server, 
                        // kita bisa tambahkan secara dinamis atau biarkan user reload.
                        // Di sini kita biarkan saja dulu karena user meminta di form tambah menu.

                        closeAddCategoryModal();
                        document.getElementById('newCategoryName').value = '';
                    } else {
                        showToast(data.message || 'Gagal menambahkan kategori', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Terjadi kesalahan koneksi', 'error');
                });
            }

            updateItemSelection();
        </script>
    </body>

    </html>

</x-warung-layout>