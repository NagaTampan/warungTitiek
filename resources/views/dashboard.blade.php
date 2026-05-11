<x-warung-layout>
    <x-slot name="title">Dashboard</x-slot>

    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Nunito+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .btn-primary {
            background: #1d4ed8;
            color: #fff;
            border-radius: 16px;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
        }

        .btn-primary:active {
            background: #1e40af;
            transform: scale(0.97);
        }

        .stat-blue {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.15);
        }

        .stat-white {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        }

        .qr-box {
            background: #fff;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            padding: 8px;
        }

        .badge {
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
            padding: 2px 12px;
        }

        .nav-btn {
            background: #fff;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            color: #0f172a;
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
            padding: 14px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            transition: border-color .15s;
        }

        .nav-btn.active {
            border-color: #1d4ed8;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .section-title {
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            font-family: 'Nunito', sans-serif;
        }

        .label {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .big-num {
            font-size: 36px;
            font-weight: 900;
            color: #0f172a;
            font-family: 'Nunito', sans-serif;
            line-height: 1;
        }

        .big-num-white {
            font-size: 34px;
            font-weight: 900;
            color: #fff;
            font-family: 'Nunito', sans-serif;
            line-height: 1;
        }

        .icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
        }

        .row-item {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .bar-wrap {
            background: #e2e8f0;
            border-radius: 99px;
            height: 10px;
            overflow: hidden;
        }

        .bar-fill {
            background: #1d4ed8;
            border-radius: 99px;
            height: 10px;
        }

        .tip-card {
            background: #eff6ff;
            border-left: 5px solid #1d4ed8;
            border-radius: 14px;
            padding: 16px;
        }

        .divider {
            border: none;
            border-top: 1.5px solid #e2e8f0;
            margin: 0;
        }

        .scroll-area {
            max-height: 320px;
            overflow-y: auto;
            padding-right: 6px;
        }

        .scroll-area::-webkit-scrollbar {
            width: 6px;
        }

        .scroll-area::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 10px;
        }

        .scroll-area::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .scroll-area::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>

    {{-- TOP HEADER --}}
    <div class="bg-white/90 backdrop-blur-md sticky top-0 lg:top-[72px] z-30 px-4 py-4 md:px-8 md:py-6 mb-6 md:mb-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-slate-400 leading-tight">
                {{ auth()->user()->warung_name ?? 'Warung Saya' }}
            </p>
            <h1 class="font-display text-2xl md:text-3xl font-black text-slate-900 leading-tight">
                Selamat Pagi, {{ explode(' ', auth()->user()->name)[0] }}
            </h1>
        </div>
        <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-4">
            {{-- Notif --}}
            <livewire:notification-panel />

                {{-- Avatar Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="focus:outline-none">
                        @if(auth()->user()->profile_photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                class="w-11 h-11 rounded-full object-cover border-2 border-blue-100">
                        @else
                            <div class="w-11 h-11 rounded-full bg-blue-700 flex items-center justify-center text-white font-black text-lg shadow-lg shadow-blue-200"
                                style="font-family:'Nunito',sans-serif;">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 overflow-hidden"
                        style="display: none;">

                        <div class="px-4 py-3 border-bottom border-slate-50">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Menu Akun</p>
                            <p class="text-sm font-black text-slate-800 truncate">{{ auth()->user()->name }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            Profil Saya
                        </a>



                        <hr class="border-slate-100 my-1">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 transition-colors">
                                <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
                                    <path
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
    </div>

    {{-- MAIN SCROLL --}}
    <div class="px-4 pt-5 space-y-6">

        {{-- ====== 1. QRIS ====== --}}
        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="section-title">🏦 QRIS Pembayaran</h2>
                <span class="badge">Aktif</span>
            </div>
            <livewire:qris-manager />
        </section>

        <livewire:dashboard-stats />

        <livewire:financial-report />

    </div>{{-- end scroll --}}





    <script>
        const DATA_WARUNG = {
            tanggal: "Sabtu, 2 Mei 2025",
            omzet_hari: 1240000,
            total_transaksi: 48,
            rata_transaksi: 25800,
            menu_terlaris: [
                { nama: "Nasi Goreng", terjual: 24, pendapatan: 288000 },
                { nama: "Mie Ayam", terjual: 18, pendapatan: 216000 },
                { nama: "Es Teh Manis", terjual: 15, pendapatan: 45000 },
                { nama: "Ayam Bakar", terjual: 10, pendapatan: 180000 },
                { nama: "Air Mineral", terjual: 12, pendapatan: 24000 },
            ],
            jam_ramai: "11.00–13.00 (18 transaksi, 39%)",
            jam_sepi: "17.00–19.00 (2 transaksi, 4%)",
            metode_bayar: { tunai: "63%", qris: "29%", transfer: "8%" },
            omzet_kemarin: 1107143,
            tren: "+12% dibanding kemarin",
        };

        const IKON_SARAN = ["💡", "📈", "⏰", "💳", "🎯", "🔥", "📢", "🛒"];

        async function loadAISaran() {
            document.getElementById('ai-loading').classList.remove('hidden');
            document.getElementById('ai-tips').classList.add('hidden');
            document.getElementById('btn-refresh-ai').classList.add('hidden');

            const prompt = `Kamu adalah konsultan bisnis warung makan sederhana di Indonesia.
Berikan TEPAT 4 saran bisnis praktis berdasarkan data penjualan berikut:

${JSON.stringify(DATA_WARUNG, null, 2)}

Format respons HANYA JSON array seperti ini (tanpa teks lain, tanpa markdown):
[
  {"judul": "Judul singkat max 5 kata", "isi": "Saran praktis 1-2 kalimat sederhana, mudah dipahami orang tua."},
  ...
]

Saran harus spesifik berdasarkan data, bahasa Indonesia, mudah dipahami, dan actionable.`;

            try {
                const res = await fetch("https://api.anthropic.com/v1/messages", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        model: "claude-sonnet-4-20250514",
                        max_tokens: 1000,
                        messages: [{ role: "user", content: prompt }]
                    })
                });
                const data = await res.json();
                const raw = data.content.map(b => b.text || "").join("");
                const clean = raw.replace(/```json|```/g, "").trim();
                const sarans = JSON.parse(clean);
                tampilkanSaran(sarans);
            } catch (e) {
                tampilkanSaran([
                    { judul: "Gagal memuat saran", isi: "Pastikan koneksi internet Anda stabil lalu coba lagi." }
                ]);
            }
        }



        // Load otomatis saat halaman dibuka
        window.addEventListener('DOMContentLoaded', loadAISaran);
    </script>
</x-warung-layout>