<div class="bg-[#FBFBFC] min-h-screen pb-32">
    <!-- Header -->
    <div class="max-w-6xl mx-auto px-4 pt-10 pb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('keuangan') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100 text-slate-400">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Analitik</h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">30 Hari Terakhir</p>
            </div>
        </div>
        <button class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-slate-100 text-slate-400">
            <i data-lucide="printer" class="w-5 h-5"></i>
        </button>
    </div>

    <div class="max-w-6xl mx-auto px-4 space-y-6">
        <!-- Main Stats: 2x2 on Mobile -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Income</span>
                    <div class="w-7 h-7 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </div>
                </div>
                <span class="text-sm md:text-xl font-black text-emerald-600 tracking-tighter truncate">Rp {{ number_format($stats['totalIncome'], 0, ',', '.') }}</span>
            </div>
            
            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Expense</span>
                    <div class="w-7 h-7 bg-red-50 rounded-xl flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform">
                        <i data-lucide="trending-down" class="w-4 h-4"></i>
                    </div>
                </div>
                <span class="text-sm md:text-xl font-black text-red-600 tracking-tighter truncate">Rp {{ number_format($stats['totalExpense'], 0, ',', '.') }}</span>
            </div>

            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Profit</span>
                    <div class="w-7 h-7 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </div>
                </div>
                <span class="text-sm md:text-xl font-black text-primary tracking-tighter truncate">Rp {{ number_format($stats['totalProfit'], 0, ',', '.') }}</span>
            </div>

            <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Daily</span>
                    <div class="w-7 h-7 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 group-hover:scale-110 transition-transform">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                    </div>
                </div>
                <span class="text-sm md:text-xl font-black text-slate-600 tracking-tighter truncate">Rp {{ number_format($stats['avgDailyIncome'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Cash Flow Trend Chart -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4 text-primary"></i> Tren Arus Kas
                    </h3>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <span class="text-[8px] font-black text-slate-400 uppercase">In</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                        <span class="text-[8px] font-black text-slate-400 uppercase">Out</span>
                    </div>
                </div>
            </div>
            <div id="cashFlowChart" style="min-height: 250px;"></div>
        </div>

        <!-- Best Sellers & Payments Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Best Sellers -->
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight mb-4 flex items-center gap-2">
                    <i data-lucide="crown" class="w-4 h-4 text-yellow-500"></i> Best Seller
                </h3>
                <div class="space-y-3">
                    @foreach($bestSellers as $menu => $qty)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="text-[10px] font-black text-slate-300 w-4">{{ $loop->iteration }}</span>
                                <span class="text-[10px] font-bold text-slate-600 uppercase tracking-tight truncate max-w-[120px]">{{ $menu }}</span>
                            </div>
                            <span class="text-[10px] font-black text-gray-900 bg-slate-50 px-2 py-1 rounded-lg">{{ $qty }} porsi</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-base font-black text-gray-900 tracking-tight mb-4 flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-4 h-4 text-blue-500"></i> Pembayaran
                </h3>
                <div class="space-y-4">
                    @foreach($paymentMethods as $method => $amount)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest">
                                <span class="text-slate-400">{{ $method }}</span>
                                <span class="text-gray-900">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full h-1 bg-slate-50 rounded-full overflow-hidden">
                                @php 
                                    $percent = ($stats['totalIncome'] > 0) ? ($amount / $stats['totalIncome'] * 100) : 0;
                                    $colorClass = match($method) {
                                        'Tunai' => 'bg-emerald-500',
                                        'QRIS' => 'bg-blue-500',
                                        'Transfer' => 'bg-purple-500',
                                        default => 'bg-slate-400'
                                    };
                                @endphp
                                <div class="h-full {{ $colorClass }} rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Expense Allocation -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-base font-black text-gray-900 tracking-tight mb-6 flex items-center gap-2">
                <i data-lucide="pie-chart" class="w-4 h-4 text-red-500"></i> Alokasi Pengeluaran
            </h3>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div id="expenseCategoryChart" class="w-full md:w-1/2" style="min-height: 200px;"></div>
                <div class="w-full md:w-1/2 space-y-3">
                    @foreach($categories as $cat)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $cat->category }}</span>
                            <span class="text-[9px] font-black text-gray-900">Rp {{ number_format($cat->total, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        
    
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const commonChartOptions = {
                chart: {
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                dataLabels: { enabled: false },
                grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
                legend: { show: false }
            };

            // Cash Flow Chart
            const cashFlowChart = new ApexCharts(document.querySelector("#cashFlowChart"), {
                ...commonChartOptions,
                series: [{
                    name: 'Pemasukan',
                    data: @json($chartData['income'])
                }, {
                    name: 'Pengeluaran',
                    data: @json($chartData['expense'])
                }],
                type: 'area',
                height: 280,
                stroke: { 
                    curve: 'smooth', 
                    width: 4,
                    lineCap: 'round'
                },
                colors: ['#059669', '#e11d48'], // Emerald-600 and Rose-600 for high contrast
                fill: {
                    type: 'gradient',
                    gradient: { 
                        shadeIntensity: 1,
                        opacityFrom: 0.45, 
                        opacityTo: 0.05,
                        stops: [0, 100]
                    }
                },
                markers: {
                    size: 0,
                    hover: { size: 6 }
                },
                xaxis: {
                    categories: @json($chartData['labels']),
                    labels: { style: { colors: '#94a3b8', fontSize: '8px', fontWeight: 600 }, offsetLine: -5 },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: (val) => val >= 1000000 ? (val/1000000).toFixed(1) + 'M' : (val/1000).toFixed(0) + 'K',
                        style: { colors: '#94a3b8', fontSize: '8px', fontWeight: 600 }
                    }
                }
            });
            cashFlowChart.render();

            // Expense Category Chart
            const categoryChart = new ApexCharts(document.querySelector("#expenseCategoryChart"), {
                ...commonChartOptions,
                series: @json($categories->pluck('total')),
                type: 'donut',
                height: 220,
                labels: @json($categories->pluck('category')),
                colors: ['#6366f1', '#f43f5e', '#10b981', '#f59e0b', '#8b5cf6'],
                stroke: { width: 0 },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    fontSize: '10px',
                                    fontWeight: 900,
                                    formatter: (w) => 'Rp' + (w.globals.seriesTotals.reduce((a, b) => a + b, 0) / 1000).toFixed(0) + 'K'
                                }
                            }
                        }
                    }
                }
            });
            categoryChart.render();

            Livewire.hook('morph.updated', (el, component) => {
                lucide.createIcons();
            });
        });
    </script>
    @endpush
</div>
