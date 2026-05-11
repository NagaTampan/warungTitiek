<section wire:poll.60s="loadReport">
    <div class="flex items-center justify-between mb-3">
        <h2 class="section-title">📋 Laporan Keuangan</h2>
    </div>

    {{-- Tab bulan (Disederhanakan untuk demo) --}}
    <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
        <button class="flex-shrink-0 px-5 py-2 rounded-full font-black text-sm bg-blue-700 text-white" style="font-family:'Nunito',sans-serif;">
            {{ $currentMonthName }} ✓
        </button>
    </div>

    {{-- Ringkasan P&L --}}
    <div class="card p-5 mb-3">
        <p class="label mb-3">{{ $currentMonthName }} — Ringkasan</p>
        <div class="space-y-3">
            <div class="flex justify-between items-center py-2">
                <span class="text-slate-700 font-bold text-lg">💰 Pemasukan</span>
                <span class="font-black text-green-600 text-xl" style="font-family:'Nunito',sans-serif;">
                    Rp {{ number_format($report['pemasukan'], 0, ',', '.') }}
                </span>
            </div>
            <hr class="divider">
            <div class="flex justify-between items-center py-2">
                <span class="text-slate-700 font-bold text-lg">🛒 Pengeluaran</span>
                <span class="font-black text-red-500 text-xl" style="font-family:'Nunito',sans-serif;">
                    Rp {{ number_format($report['pengeluaran'], 0, ',', '.') }}
                </span>
            </div>
            <hr class="divider">
            <div class="flex justify-between items-center pt-2">
                <span class="text-slate-900 font-black text-lg">📈 Laba Bersih</span>
                <span class="font-black text-blue-700 text-2xl" style="font-family:'Nunito',sans-serif;">
                    Rp {{ number_format($report['laba_bersih'], 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Metode Pembayaran --}}
    <div class="card p-4 mb-3">
        <p class="label mb-3">Metode Pembayaran (Bulan Ini)</p>
        <div class="space-y-2">
            @foreach($paymentMethods as $m)
                <div class="row-item">
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="font-bold text-slate-800 text-base">{{ $m['name'] }}</span>
                            <span class="font-black text-slate-900 text-sm" style="font-family:'Nunito',sans-serif;">
                                Rp {{ number_format($m['total'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="bar-wrap">
                            <div class="bar-fill" style="width:{{ $m['pct'] }}%; background:{{ $m['color'] }};"></div>
                        </div>
                    </div>
                    <span style="background:{{ $m['bg'] }};color:{{ $m['tc'] }};font-size:13px;font-weight:800;padding:4px 10px;border-radius:99px;font-family:'Nunito',sans-serif;flex-shrink:0;">
                        {{ $m['trx'] }}x
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Transaksi Terakhir --}}
    <div class="card p-4 mb-4">
        <p class="label mb-3">Transaksi Terakhir</p>
        <div class="scroll-area space-y-2">
            @forelse($recentTransactions as $tx)
                <div class="flex items-center gap-3 py-2" style="border-bottom:1px solid #f1f5f9;">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-blue-700 font-black text-xs">{{ $tx['id'] }}</span>
                            <span class="text-slate-400 font-semibold text-xs">{{ $tx['waktu'] }}</span>
                        </div>
                        <p class="text-slate-800 font-bold text-sm truncate">{{ $tx['item'] }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="font-black text-slate-900 text-sm" style="font-family:'Nunito',sans-serif;">
                            Rp {{ number_format($tx['total'], 0, ',', '.') }}
                        </p>
                        <span style="background:{{ $tx['mc'] }};color:{{ $tx['mtc'] }};font-size:10px;font-weight:800;padding:1px 7px;border-radius:99px;">
                            {{ $tx['metode'] }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-slate-400 text-sm italic">Belum ada transaksi</div>
            @endforelse
        </div>
    </div>

    {{-- Tombol unduh laporan --}}
    <button class="btn-primary w-full py-5 text-xl flex items-center justify-center gap-3">
        <svg width="26" height="26" fill="none" viewBox="0 0 24 24">
            <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Unduh Laporan PDF
    </button>
</section>
