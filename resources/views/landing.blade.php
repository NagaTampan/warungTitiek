<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $warung->warung_name ?? 'Warteg Sederhana' }} - Enak, Hemat, Bersahabat</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-press:active {
            transform: scale(0.95);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .bg-green-brand {
            background-color: #166534;
        }

        .text-green-brand {
            color: #166534;
        }

        .border-green-brand {
            border-color: #166534;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-[#FCFCF9] text-slate-900 overflow-x-hidden relative" x-data="menuManager()">
    <!-- Background Decor -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-blue-100/30 rounded-full blur-[120px] animate-pulse"
            style="animation-duration: 8s;"></div>
        <div class="absolute top-[10%] -right-[5%] w-[40%] h-[40%] bg-yellow-100/20 rounded-full blur-[100px] animate-pulse"
            style="animation-duration: 12s;"></div>
        <div class="absolute -bottom-[10%] left-[10%] w-[60%] h-[60%] bg-green-100/20 rounded-full blur-[150px] animate-pulse"
            style="animation-duration: 10s;"></div>
    </div>

    <!-- Header -->
    <header class="fixed top-0 w-full z-50 px-6 py-4 flex justify-center">
        <div
            class="max-w-7xl w-full flex items-center justify-between glass-card rounded-full px-6 py-3 shadow-sm border border-slate-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-brand rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i data-lucide="utensils-cross" class="w-6 h-6"></i>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold leading-none text-green-brand">
                        {{ $warung->warung_name ?? 'Warteg Sederhana' }}
                    </h1>
                    <p class="text-[10px] text-slate-500 font-medium tracking-wider uppercase mt-0.5">Enak. Hemat.
                        Bersahabat.</p>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-4">
                <div class="flex items-center gap-2 bg-green-50 px-3 py-1.5 rounded-full border border-green-100">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold text-green-700">Buka</span>
                    <span class="text-xs text-green-600 font-medium ml-1">07.00 - 14.00</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="/login"
                        class="text-sm font-bold text-slate-600 hover:text-green-brand transition-colors px-4 py-2">Masuk</a>

                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="pt-32 pb-8 px-6 max-w-7xl mx-auto space-y-12 md:space-y-16">
        <!-- Text & Location -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-12 items-center">
            <!-- Text Content -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <p
                        class="inline-block px-4 py-2 bg-green-50 text-green-700 font-bold rounded-full text-xs md:text-sm uppercase tracking-wider border border-green-100">
                        Selamat datang di
                    </p>
                    <h2
                        class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ $warung->warung_name ?? 'Warteg Sederhana' }}
                    </h2>
                    <p class="text-lg md:text-xl lg:text-2xl text-slate-600 leading-relaxed max-w-xl font-medium">
                        {{ $warung->bio ?? 'Menyajikan masakan rumahan segar setiap hari.' }}
                    </p>
                </div>

                <!-- Features -->
                <div class="flex flex-wrap gap-3 md:gap-4 mt-4 mb-8">
                    <div class="bg-orange-50 border border-orange-100 px-5 py-3.5 rounded-2xl flex items-center gap-3">
                        <i data-lucide="clock" class="w-5 h-5 text-orange-500 shrink-0"></i>
                        <div>
                            <p class="text-[11px] md:text-xs font-black text-orange-900 uppercase tracking-wider">Buka
                                Setiap Hari</p>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 px-5 py-3.5 rounded-2xl flex items-center gap-3">
                        <i data-lucide="shield-check" class="w-5 h-5 text-blue-500 shrink-0"></i>
                        <div>
                            <p class="text-[11px] md:text-xs font-black text-blue-900 uppercase tracking-wider">Bersih &
                                Higienis</p>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <!-- Landscape Banner Image -->
        <div
            class="w-full h-[250px] sm:h-[350px] md:h-[450px] lg:h-[550px] rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-2xl relative group">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
                alt="Banner Masakan"
                class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000 ease-out">

            <!-- Gradient Overlay for Text Readability -->
            <div
                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-6 md:p-10 lg:p-16">

            </div>
        </div>
    </main>

    <!-- Menu Section -->
    <section
        class="pt-12 pb-24 bg-white rounded-t-[4rem] shadow-[0_-20px_50px_-20px_rgba(0,0,0,0.05)] border-t border-slate-100 px-6">
        <div class="max-w-6xl mx-auto space-y-12 mt-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Menu Hari Ini</h2>
                    <p class="text-lg text-slate-500 font-medium mt-2">Masakan fresh, dimasak setiap hari.</p>
                </div>

            </div>

            <!-- Categories -->
            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2 mt-4 mb-4">
                <button @click="activeCategory = 'semua'"
                    :class="activeCategory === 'semua' ? 'bg-green-brand text-white shadow-lg shadow-green-900/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                    class="px-6 py-3 rounded-2xl font-bold transition-all btn-press whitespace-nowrap">
                    Semua
                </button>
                @foreach($categories as $cat)
                    <button @click="activeCategory = '{{ strtolower($cat->name) }}'"
                        :class="activeCategory === '{{ strtolower($cat->name) }}' ? 'bg-green-brand text-white shadow-lg shadow-green-900/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'"
                        class="px-6 py-3 rounded-2xl font-bold transition-all btn-press whitespace-nowrap">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            <!-- Menu List -->
            <div class="grid grid-cols-1 gap-4">
                @forelse($menus as $menu)
                    <div class="menu-item group p-4 md:p-5 rounded-[2rem] border border-slate-100 hover:border-green-100 hover:bg-green-50/30 transition-all duration-500 items-center gap-4 hidden animate-in"
                        data-category="{{ strtolower($menu->category->name ?? 'lainnya') }}">

                        <!-- Icon -->
                        <div
                            class="w-12 h-12 md:w-14 md:h-14 bg-green-50 text-xl md:text-2xl rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-green-100 transition-colors">
                            {{ $menu->category->emoji ?? '🍽️' }}
                        </div>

                        <!-- Content Grid -->
                        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 items-center">

                            <!-- Name & Badge -->
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-lg md:text-xl font-extrabold text-slate-900">{{ $menu->name }}</h3>
                                @php
                                    $badges = [
                                        ['label' => 'Paling Laris', 'color' => 'bg-green-50 text-green-700 border-green-100', 'icon' => 'star'],
                                        ['label' => 'Fresh', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'icon' => 'sparkles'],
                                        ['label' => 'Baru Masak', 'color' => 'bg-blue-50 text-blue-700 border-blue-100', 'icon' => 'flame'],
                                    ];
                                    $badge = $badges[array_rand($badges)];
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badge['color'] }} border">
                                    <i data-lucide="{{ $badge['icon'] }}" class="w-3 h-3"></i>
                                    {{ $badge['label'] }}
                                </span>
                            </div>

                            <!-- Category (Middle) -->
                            <div class="text-left md:text-center">
                                <p class="text-sm font-bold text-slate-400 uppercase tracking-wider">
                                    {{ $menu->category->name ?? 'Menu Pilihan' }}
                                </p>
                            </div>

                            <!-- Price -->
                            <div class="text-left md:text-right">
                                <p class="text-lg md:text-xl font-black text-slate-900 tracking-tight">Rp
                                    {{ number_format($menu->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>


                    </div>
                @empty
                    <div class="text-center py-12">
                        <p class="text-slate-400 font-bold uppercase tracking-widest">Belum ada menu hari ini</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center pt-8">
                <button id="loadMoreBtn" @click="loadMore()" style="display: none;"
                    class="px-10 py-4 rounded-2xl border-2 border-green-brand text-green-brand font-extrabold hover:bg-green-brand hover:text-white transition-all duration-300 btn-press uppercase tracking-widest text-sm inline-flex items-center gap-3 mx-auto">
                    Lihat semua menu <i data-lucide="arrow-down" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-20 px-6 mt-12">
        <div class="max-w-4xl mx-auto text-center space-y-8">
            <div
                class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 mx-auto mb-8 shadow-inner">
                <i data-lucide="heart" class="w-8 h-8 fill-current"></i>
            </div>

            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight tracking-tight">Masakan rumahan,
                harga bersahabat</h2>
            <p class="text-lg md:text-xl text-slate-500 font-medium max-w-2xl mx-auto leading-relaxed mb-8">
                Kami berkomitmen menyajikan masakan enak, bersih, dan terjangkau untuk semua. Kebahagiaan Anda
                adalah kepuasan bagi kami.
            </p>
            <!-- Responsive Map Container -->
            <div
                class="w-full h-64 md:h-[450px] rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-xl border border-slate-100 group">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.8569607124186!2d110.40268147499745!3d-7.026094392975682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b9845c9acc3%3A0xaa82f4dab3bcca0e!2sUniversitas%20Katolik%20Soegijapranata%20Semarang!5e0!3m2!1sid!2sid!4v1778215264935!5m2!1sid!2sid"
                    class="w-full h-full grayscale-[0.2] contrast-[1.1] group-hover:grayscale-0 transition-all duration-700"
                    style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Bottom Bar Restored & Improved -->
            <div class="pt-12 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6">


            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('menuManager', () => ({
                activeCategory: 'semua',
                limit: 10,

                init() {
                    this.$watch('activeCategory', () => {
                        this.limit = 10;
                        this.updateVisibility();
                    });

                    // Initial update after DOM is ready
                    setTimeout(() => {
                        this.updateVisibility();
                    }, 50);
                },

                updateVisibility() {
                    let count = 0;
                    let totalMatches = 0;
                    const items = document.querySelectorAll('.menu-item');

                    items.forEach(item => {
                        const cat = item.dataset.category;
                        const match = this.activeCategory === 'semua' || cat === this.activeCategory;

                        if (match) {
                            totalMatches++;
                            if (count < this.limit) {
                                item.style.display = 'flex';
                                // Add small animation delay based on index
                                item.style.animationDelay = `${(count % 10) * 50}ms`;
                                count++;
                            } else {
                                item.style.display = 'none';
                            }
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    const loadMoreBtn = document.getElementById('loadMoreBtn');
                    if (totalMatches > this.limit) {
                        loadMoreBtn.style.display = 'inline-flex';
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                },

                loadMore() {
                    this.limit += 10;
                    this.updateVisibility();
                }
            }));
        });

        lucide.createIcons();

        // Simple entry animations
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('section, main').forEach(el => observer.observe(el));
        });
    </script>
</body>

</html>