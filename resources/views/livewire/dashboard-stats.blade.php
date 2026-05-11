<section wire:poll.30s="loadStats">
    <div class="flex items-center justify-between mb-3">
        <h2 class="section-title">📊 Statistik Hari Ini</h2>
        <span class="text-sm font-bold text-blue-700">{{ $stats['date_str'] }}</span>
    </div>

    {{-- Omzet besar --}}
    <div class="stat-blue p-5 mb-3">
        <p class="text-blue-200 font-bold text-sm uppercase tracking-wide mb-1">Total Omzet</p>
        <p class="big-num-white mb-1">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</p>
        <div class="flex items-center gap-2 mt-2">
            @if($stats['trend'] >= 0)
                <span class="bg-green-400 text-green-900 text-xs font-black px-3 py-1 rounded-full">▲
                    +{{ number_format($stats['trend'], 0) }}%</span>
            @else
                <span class="bg-red-400 text-red-900 text-xs font-black px-3 py-1 rounded-full">▼
                    {{ number_format(abs($stats['trend']), 0) }}%</span>
            @endif
            <span class="text-blue-200 text-sm font-semibold">dibandingkan kemarin</span>
        </div>
    </div>

    {{-- Grid 2 kolom --}}
    <div class="grid grid-cols-2 gap-3">
        <div class="stat-white p-4">
            <p class="label mb-1">Transaksi</p>
            <p class="big-num" style="font-size:28px;">{{ $stats['total_trx'] }}</p>
            <p class="text-xs text-slate-400 font-semibold mt-1">pembayaran</p>
        </div>
        <div class="stat-white p-4">
            <p class="label mb-1">Rata-rata</p>
            <p class="big-num" style="font-size:20px;">Rp {{ number_format($stats['avg_trx'] / 1000, 1) }}K</p>
            <p class="text-xs text-slate-400 font-semibold mt-1">per transaksi</p>
        </div>
        <div class="stat-white p-4">
            <p class="label mb-1">Tunai</p>
            <p class="big-num" style="font-size:24px; color:#16a34a;">Rp
                {{ number_format($stats['cash_total'] / 1000, 0) }}K</p>
            <p class="text-xs text-slate-400 font-semibold mt-1">{{ number_format($stats['cash_pct'], 0) }}%</p>
        </div>
        <div class="stat-white p-4">
            <p class="label mb-1">QRIS</p>
            <p class="big-num" style="font-size:24px; color:#1d4ed8;">Rp
                {{ number_format($stats['qris_total'] / 1000, 0) }}K</p>
            <p class="text-xs text-slate-400 font-semibold mt-1">{{ number_format($stats['qris_pct'], 0) }}%</p>
        </div>
    </div>

    {{-- Best Seller --}}
    <div class="card p-4 mb-3 mt-4">
        <p class="label mb-3">🔥 Best Seller Hari Ini</p>
        <div class="space-y-2">
            @forelse($bestSellers as $item)
                <div class="row-item flex-col items-start gap-1 !p-3">
                    <div class="flex w-full items-center gap-2">
                        <span style="font-size:20px;">{{ $item['icon'] }}</span>
                        <span class="text-slate-800 font-bold text-base flex-1">{{ $item['name'] }}</span>
                        <span class="text-blue-700 font-black text-sm"
                            style="font-family:'Nunito',sans-serif;">{{ $item['qty'] }}x</span>
                        <span class="text-slate-900 font-black text-sm" style="font-family:'Nunito',sans-serif;">Rp
                            {{ number_format($item['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="bar-wrap w-full mt-1">
                        <div class="bar-fill" style="width:{{ $item['pct'] }}%"></div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <div class="text-4xl mb-2">📊</div>
                    <div class="text-slate-400 text-sm font-semibold italic">Belum ada data penjualan hari ini</div>
                </div>
            @endforelse
        </div>
    </div>
</section>