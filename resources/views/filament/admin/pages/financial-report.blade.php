<x-filament-panels::page>
    <style>
        /* Exact styles from sms.softcents.com + Pixel-perfect Mobile & PC Responsiveness */
        .dashboard-filter-bar {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 2px 10px 0px rgba(195, 208, 228, 0.25);
            border: 1px solid #eef2f6;
            padding: 12px 16px;
        }
        @media (max-width: 640px) {
            .dashboard-filter-bar {
                padding: 10px 12px;
                border-radius: 10px;
            }
        }
        .dark .dashboard-filter-bar {
            background: #111827;
            border-color: #1f2937;
            box-shadow: none;
        }

        .filter-btn-group-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
            max-width: 100%;
        }
        .filter-btn-group-wrapper::-webkit-scrollbar {
            display: none;
        }
        .filter-btn-group {
            display: inline-flex;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #4876FF;
            flex-shrink: 0;
            white-space: nowrap;
        }
        .filter-btn {
            background: transparent;
            color: #4876FF;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border: none;
            border-right: 1px solid #4876FF;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }
        @media (max-width: 640px) {
            .filter-btn {
                padding: 5px 9px;
                font-size: 11px;
            }
        }
        .filter-btn:last-child {
            border-right: none;
        }
        .filter-btn.active, .filter-btn:hover {
            background: #4876FF;
            color: #ffffff;
        }

        .gpt-dashboard-card.grid-6 {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1400px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
        }
        @media (max-width: 768px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }
        @media (max-width: 380px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(1, minmax(0, 1fr));
                gap: 8px;
            }
        }

        .couter-box {
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0px 4px 18px 0px rgba(195, 208, 228, 0.28);
            border: 1px solid #f1f5f9;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
            min-width: 0;
        }
        @media (max-width: 768px) {
            .couter-box {
                padding: 10px 12px;
                gap: 10px;
                border-radius: 10px;
            }
        }
        .dark .couter-box {
            background: #111827;
            border-color: #1f2937;
            box-shadow: none;
        }
        .couter-box:hover {
            transform: translateY(-2px);
            box-shadow: 0px 8px 24px 0px rgba(195, 208, 228, 0.4);
        }

        .couter-box .icons {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (max-width: 768px) {
            .couter-box .icons {
                width: 36px;
                height: 36px;
                border-radius: 8px;
            }
            .couter-box .icons img {
                width: 20px !important;
                height: 20px !important;
            }
        }
        .couter-box .icons img {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .couter-box .content-side {
            min-width: 0;
            flex: 1;
            overflow: hidden;
        }
        .couter-box h5 {
            color: #101828;
            font-size: 18px;
            line-height: 24px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (max-width: 768px) {
            .couter-box h5 {
                font-size: 15px;
                line-height: 20px;
            }
        }
        .dark .couter-box h5 {
            color: #f9fafb;
        }
        .couter-box p {
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            line-height: 16px;
            margin: 2px 0 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (max-width: 768px) {
            .couter-box p {
                font-size: 11px;
                margin-top: 1px;
            }
        }
        .dark .couter-box p {
            color: #94a3b8;
        }
        .couter-box .sub-label {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .new-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 4px 20px 0px rgba(195, 208, 228, 0.25);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }
        .dark .new-card {
            background: #111827;
            border-color: #1f2937;
            box-shadow: none;
        }
        .new-card .card-header {
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f1f5f9;
        }
        @media (max-width: 640px) {
            .new-card .card-header {
                padding: 10px 14px;
            }
        }
        .dark .new-card .card-header {
            border-color: #1f2937;
        }
        .subscription-header {
            background-color: #f0f4ff;
        }
        .dark .subscription-header {
            background-color: #1e293b;
        }
        .overview-header {
            background-color: #ecfdf5;
        }
        .dark .overview-header {
            background-color: #064e3b;
        }
        .users-header {
            background-color: #faf5ff;
        }
        .dark .users-header {
            background-color: #3b0764;
        }
    </style>

    <div class="space-y-4 sm:space-y-5 w-full min-w-0">

        {{-- 1. Softcents Filter Bar --}}
        <div class="dashboard-filter-bar">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Voice SMS Financial Profit &amp; Loss Statement
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            ব্যবহারকৃত ভয়েস এসএমএস (Used Calls) থেকে সুপারঅ্যাডমিন ও রিসেলার রেভিনিউ হিসাব
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-950 dark:text-blue-300 dark:border-blue-800">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $this->filter_label }}
                    </span>

                    <button wire:click="exportCsv" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-all shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Export CSV</span>
                    </button>
                </div>
            </div>

            {{-- Filter Presets & Inputs --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-3">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 flex-wrap">
                    <div class="filter-btn-group-wrapper">
                        <div class="filter-btn-group shadow-2xs">
                            <button type="button" wire:click="setFilter('today')" class="filter-btn {{ $date_range === 'today' ? 'active' : '' }}">Today</button>
                            <button type="button" wire:click="setFilter('yesterday')" class="filter-btn {{ $date_range === 'yesterday' ? 'active' : '' }}">Yesterday</button>
                            <button type="button" wire:click="setFilter('last_7_days')" class="filter-btn {{ $date_range === 'last_7_days' ? 'active' : '' }}">7 Days</button>
                            <button type="button" wire:click="setFilter('this_month')" class="filter-btn {{ $date_range === 'this_month' ? 'active' : '' }}">This Month</button>
                            <button type="button" wire:click="setFilter('last_month')" class="filter-btn {{ $date_range === 'last_month' ? 'active' : '' }}">Last Month</button>
                            <button type="button" wire:click="setFilter('all_time')" class="filter-btn {{ $date_range === 'all_time' ? 'active' : '' }}">All Time</button>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 w-full sm:w-auto">
                        <input type="date" wire:model.live="from_date" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                        <span class="text-gray-400 text-xs font-bold">-</span>
                        <input type="date" wire:model.live="to_date" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                        <button type="button" wire:click="applyCustomDate" class="px-2.5 py-1 text-xs rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold transition-all shadow-2xs flex items-center justify-center flex-shrink-0" style="height: 30px;" title="Apply Date Range">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 w-full lg:w-auto">
                    <select wire:model.live="user_id" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="">All Customers</option>
                        @foreach($usersList as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>

                    <button 
                        wire:click="resetFilters" 
                        type="button" 
                        class="inline-flex items-center justify-center gap-1.5 py-1 px-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 hover:bg-gray-100 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs font-semibold shadow-2xs transition" style="height: 30px;">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Reset Filters</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- 2. Softcents 6-Counter Metric Boxes (Grid-6) --}}
        <div class="gpt-dashboard-card grid-6">
            {{-- Box 1: Period Revenue --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #e1dfff;">
                    <img src="/assets/img/icon/credit.svg" alt="Revenue">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format($summary['total_sales'], 2) }}</h5>
                    <p>Period Revenue</p>
                    <div class="sub-label">{{ number_format($summary['completed_calls']) }} calls completed</div>
                </div>
            </div>

            {{-- Box 2: Period Vendor Cost --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/banner.svg" alt="Cost">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format($summary['total_purchase_cost'], 2) }}</h5>
                    <p>Gateway Vendor Cost</p>
                    <div class="sub-label">{{ $summary['total_pulses'] }} pulses billed</div>
                </div>
            </div>

            {{-- Box 3: Period Profit --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Profit">
                </div>
                <div class="content-side">
                    <h5 class="{{ $summary['is_profit'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600' }}">{{ $summary['is_profit'] ? '+' : '' }}৳{{ number_format($summary['net_profit'], 2) }}</h5>
                    <p class="font-bold {{ $summary['is_profit'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600' }}">Period Net Profit</p>
                    <div class="sub-label">Margin: {{ $summary['profit_margin'] }}%</div>
                </div>
            </div>

            {{-- Box 4: All-Time Revenue --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="All Time Revenue">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format($allTimeSummary['total_revenue'], 2) }}</h5>
                    <p>All-Time Revenue</p>
                    <div class="sub-label">Lifetime billing</div>
                </div>
            </div>

            {{-- Box 5: All-Time Vendor Cost --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="All Time Cost">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format($allTimeSummary['total_cost'], 2) }}</h5>
                    <p>All-Time Vendor Cost</p>
                    <div class="sub-label">Lifetime gateway fee</div>
                </div>
            </div>

            {{-- Box 6: All-Time Net Profit --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #fde7fc;">
                    <img src="/assets/img/icon/suggestions.svg" alt="All Time Profit">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600 dark:text-emerald-400">+৳{{ number_format($allTimeSummary['total_profit'], 2) }}</h5>
                    <p class="font-bold text-emerald-600 dark:text-emerald-400">All-Time Net Profit</p>
                    <div class="sub-label">Margin: {{ $allTimeSummary['margin'] }}%</div>
                </div>
            </div>
        </div>

        {{-- Profit Trend Line Chart --}}
        <div 
            wire:ignore
            id="financial-chart-card"
            x-data="{
                chart: null,
                chartData: @js($chartData),
                init() {
                    this.loadChart();
                    this.$watch('$wire.chartData', (newData) => {
                        if (newData) {
                            this.chartData = newData;
                            this.update();
                        }
                    });
                },
                loadChart() {
                    if (typeof Chart === 'undefined') {
                        const s = document.createElement('script');
                        s.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                        s.onload = () => this.draw();
                        document.head.appendChild(s);
                    } else {
                        this.draw();
                    }
                },
                draw() {
                    const ctx = this.$refs.canvas;
                    if (!ctx) return;
                    if (this.chart) {
                        this.chart.destroy();
                    }
                    const isDark = document.documentElement.classList.contains('dark');
                    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.05)';
                    const textColor = isDark ? '#9ca3af' : '#6b7280';

                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.chartData.labels || [],
                            datasets: [
                                {
                                    label: 'Revenue (BDT)',
                                    data: this.chartData.sales || [],
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                                    fill: true,
                                    tension: 0.35,
                                    borderWidth: 2,
                                    pointRadius: 2,
                                    pointHoverRadius: 5,
                                },
                                {
                                    label: 'Vendor Cost (BDT)',
                                    data: this.chartData.cost || [],
                                    borderColor: '#ef4444',
                                    backgroundColor: 'rgba(239, 68, 68, 0.08)',
                                    fill: true,
                                    tension: 0.35,
                                    borderWidth: 2,
                                    pointRadius: 2,
                                    pointHoverRadius: 5,
                                },
                                {
                                    label: 'Net Profit (BDT)',
                                    data: this.chartData.profit || [],
                                    borderColor: '#3b82f6',
                                    backgroundColor: 'transparent',
                                    tension: 0.35,
                                    borderWidth: 2.5,
                                    pointRadius: 3,
                                    pointHoverRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        boxWidth: 12,
                                        font: { size: 11, weight: 'bold' },
                                        color: textColor
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.dataset.label + ': ' + Number(context.parsed.y).toFixed(2) + ' BDT';
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: 10 }, color: textColor }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: { color: gridColor },
                                    ticks: {
                                        callback: function(val) { return val + ' ৳'; },
                                        font: { size: 10 },
                                        color: textColor
                                    }
                                }
                            }
                        }
                    });
                },
                update() {
                    if (!this.chart) {
                        this.draw();
                        return;
                    }
                    this.chart.data.labels = this.chartData.labels || [];
                    this.chart.data.datasets[0].data = this.chartData.sales || [];
                    this.chart.data.datasets[1].data = this.chartData.cost || [];
                    this.chart.data.datasets[2].data = this.chartData.profit || [];
                    this.chart.update();
                }
            }"
            class="bg-white dark:bg-gray-900 rounded-xl p-5 border border-gray-200 dark:border-white/10 shadow-sm space-y-4"
        >
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Daily Profit &amp; Cost Trend</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Timeline of Revenue, Vendor Cost, and Net Profit across selected dates</p>
                </div>
            </div>

            <div class="relative w-full h-72 sm:h-80">
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>

        {{-- Unified Tabs & Table Card --}}
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-white/10 overflow-hidden w-full min-w-0">
            {{-- Tabs Header Bar --}}
            <div class="border-b border-gray-200 dark:border-white/10 px-3 sm:px-4 pt-2 bg-gray-50/50 dark:bg-white/[0.02]">
                <nav class="flex items-center gap-1 sm:gap-2 overflow-x-auto whitespace-nowrap pb-2 -mb-px">
                    {{-- Tab 1: Calls Detailed Ledger --}}
                    <button 
                        wire:click="setTab('calls')"
                        type="button" 
                        class="flex-shrink-0 inline-flex items-center gap-1.5 py-2 px-3 text-xs sm:text-sm font-semibold border-b-2 transition {{ $active_tab === 'calls' ? 'border-primary-500 text-primary-600 dark:text-primary-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Calls Detailed Ledger</span>
                        <span class="ml-1 px-1.5 py-0.5 text-[11px] rounded-full {{ $active_tab === 'calls' ? 'bg-primary-100 text-primary-800 dark:bg-primary-950 dark:text-primary-300 font-bold' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ $ledger['total'] }}
                        </span>
                    </button>

                    {{-- Tab 2: Customer Profitability --}}
                    <button 
                        wire:click="setTab('customers')"
                        type="button" 
                        class="flex-shrink-0 inline-flex items-center gap-1.5 py-2 px-3 text-xs sm:text-sm font-semibold border-b-2 transition {{ $active_tab === 'customers' ? 'border-primary-500 text-primary-600 dark:text-primary-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Customer Profitability</span>
                        <span class="ml-1 px-1.5 py-0.5 text-[11px] rounded-full {{ $active_tab === 'customers' ? 'bg-primary-100 text-primary-800 dark:bg-primary-950 dark:text-primary-300 font-bold' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ count($customers) }}
                        </span>
                    </button>

                    {{-- Tab 3: Daily Breakdown --}}
                    <button 
                        wire:click="setTab('daily')"
                        type="button" 
                        class="flex-shrink-0 inline-flex items-center gap-1.5 py-2 px-3 text-xs sm:text-sm font-semibold border-b-2 transition {{ $active_tab === 'daily' ? 'border-primary-500 text-primary-600 dark:text-primary-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Daily Breakdown</span>
                        <span class="ml-1 px-1.5 py-0.5 text-[11px] rounded-full {{ $active_tab === 'daily' ? 'bg-primary-100 text-primary-800 dark:bg-primary-950 dark:text-primary-300 font-bold' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ count($daily) }}
                        </span>
                    </button>

                    {{-- Tab 4: Gateway & Trunk --}}
                    <button 
                        wire:click="setTab('trunks')"
                        type="button" 
                        class="flex-shrink-0 inline-flex items-center gap-1.5 py-2 px-3 text-xs sm:text-sm font-semibold border-b-2 transition {{ $active_tab === 'trunks' ? 'border-primary-500 text-primary-600 dark:text-primary-400 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                        <span>Gateway &amp; Trunk</span>
                        <span class="ml-1 px-1.5 py-0.5 text-[11px] rounded-full {{ $active_tab === 'trunks' ? 'bg-primary-100 text-primary-800 dark:bg-primary-950 dark:text-primary-300 font-bold' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ count($trunks) }}
                        </span>
                    </button>
                </nav>
            </div>

            {{-- Controls Toolbar (Search, Filter, Export) --}}
            <div class="p-3.5 sm:p-4 bg-gray-50/60 dark:bg-white/[0.01] border-b border-gray-200 dark:border-white/10 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="w-full md:max-w-md">
                    @if($active_tab === 'calls')
                        <div class="relative">
                            <input 
                                type="text" 
                                wire:model.live.debounce.300ms="search" 
                                placeholder="Search Phone, Call ID, Customer..."
                                class="w-full text-xs sm:text-sm pl-9 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                            >
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5 sm:top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    @else
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            Showing aggregated profitability statistics for the selected timeframe.
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-between sm:justify-end gap-2.5 sm:gap-3 w-full md:w-auto">
                    @if($active_tab === 'calls')
                        <select wire:model.live="status_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white py-1.5 px-2.5 shadow-sm">
                            <option value="all">All Status</option>
                            <option value="completed">Completed</option>
                            <option value="failed">Failed</option>
                            <option value="initiated">Initiated</option>
                            <option value="processing">Processing</option>
                        </select>

                        <select wire:model.live="per_page" class="text-xs rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white py-1.5 px-2.5 shadow-sm">
                            <option value="10">10 / page</option>
                            <option value="25">25 / page</option>
                            <option value="50">50 / page</option>
                            <option value="100">100 / page</option>
                        </select>
                    @endif

                    <button 
                        wire:click="exportCsv"
                        type="button" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Export CSV</span>
                    </button>
                </div>
            </div>

            {{-- TAB 1: CALLS DETAILED LEDGER --}}
            @if($active_tab === 'calls')
                <div class="w-full overflow-x-auto min-w-0">
                    <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-white/[0.03] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-white/10">
                                <th class="py-3 px-3 text-center"># Call ID</th>
                                <th class="py-3 px-3">Date &amp; Time</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Destination</th>
                                <th class="py-3 px-3">Caller ID / Trunk</th>
                                <th class="py-3 px-3 text-center">Duration &amp; Pulse</th>
                                <th class="py-3 px-3 text-right">Purchase Rate</th>
                                <th class="py-3 px-3 text-right">Vendor Cost (৳)</th>
                                <th class="py-3 px-3 text-right">Selling Rate</th>
                                <th class="py-3 px-3 text-right">Sale Revenue (৳)</th>
                                <th class="py-3 px-3 text-right">Net Profit (৳)</th>
                                <th class="py-3 px-3 text-center">Margin %</th>
                                <th class="py-3 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse($ledger['items'] as $c)
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition">
                                    <td class="py-3 px-3 text-center font-mono font-bold text-gray-500 dark:text-gray-400">
                                        #{{ $c['id'] }}
                                    </td>
                                    <td class="py-3 px-3 text-gray-700 dark:text-gray-300 font-medium">
                                        {{ $c['datetime'] }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $c['customer_name'] }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $c['customer_email'] }}</div>
                                        <span class="inline-block mt-0.5 px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 rounded text-[10px]">
                                            {{ $c['plan_name'] }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-gray-900 dark:text-white">
                                        {{ $c['destination'] }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">{{ $c['caller_name'] }}</div>
                                        <div class="text-[11px] font-mono text-gray-400">{{ $c['caller_number'] }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="font-bold text-gray-800 dark:text-gray-200">{{ $c['duration_formatted'] }}</span>
                                        <div class="text-[10px] text-gray-400">({{ $c['pulses'] }} Pulse)</div>
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono text-gray-600 dark:text-gray-400">
                                        ৳ {{ number_format($c['purchase_rate'], 4) }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
                                        ৳ {{ number_format($c['purchase_cost'], 4) }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono text-gray-600 dark:text-gray-400">
                                        ৳ {{ number_format($c['selling_rate'], 4) }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono font-bold text-blue-600 dark:text-blue-400">
                                        ৳ {{ number_format($c['sale_amount'], 4) }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono font-bold {{ $c['is_profit'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $c['is_profit'] ? '+' : '' }}৳ {{ number_format($c['profit'], 4) }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $c['is_profit'] ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                            {{ $c['margin'] }}%
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if($c['status'] === 'completed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400">
                                                Completed
                                            </span>
                                        @elseif($c['status'] === 'failed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400">
                                                Failed
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                {{ ucfirst($c['status']) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="py-12 text-center text-sm text-gray-400">
                                        No call records found matching your filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if(count($ledger['items']) > 0)
                            <tfoot>
                                <tr class="bg-gray-50 dark:bg-white/[0.03] font-bold text-xs text-gray-900 dark:text-white border-t-2 border-gray-200 dark:border-white/10">
                                    <td colspan="7" class="py-3 px-3 text-right uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Page Subtotals:
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono text-rose-600 dark:text-rose-400">
                                        ৳ {{ number_format($ledger['page_cost'], 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-right"></td>
                                    <td class="py-3 px-3 text-right font-mono text-blue-600 dark:text-blue-400">
                                        ৳ {{ number_format($ledger['page_sales'], 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-mono font-bold {{ $ledger['page_profit'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $ledger['page_profit'] >= 0 ? '+' : '' }}৳ {{ number_format($ledger['page_profit'], 2) }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $ledger['page_profit'] >= 0 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                            {{ $ledger['page_margin'] }}%
                                        </span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                {{-- Pagination Controls --}}
                <div class="p-3.5 sm:p-4 border-t border-gray-200 dark:border-white/10 bg-gray-50/40 dark:bg-white/[0.01] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-gray-500 dark:text-gray-400">
                    <div>
                        Showing <span class="font-bold text-gray-700 dark:text-gray-200">{{ $ledger['from'] }}</span> to <span class="font-bold text-gray-700 dark:text-gray-200">{{ $ledger['to'] }}</span> of <span class="font-bold text-gray-700 dark:text-gray-200">{{ $ledger['total'] }}</span> calls
                    </div>

                    @if($ledger['last_page'] > 1)
                        <div class="flex items-center gap-1.5 self-center sm:self-auto">
                            <button 
                                wire:click="previousPage" 
                                type="button" 
                                @if($ledger['current_page'] <= 1) disabled @endif
                                class="px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 font-medium disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                &larr; Previous
                            </button>

                            <span class="px-2.5 py-1 font-bold text-gray-700 dark:text-gray-200">
                                {{ $ledger['current_page'] }} / {{ $ledger['last_page'] }}
                            </span>

                            <button 
                                wire:click="nextPage" 
                                type="button" 
                                @if($ledger['current_page'] >= $ledger['last_page']) disabled @endif
                                class="px-2.5 py-1.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 font-medium disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-750 transition">
                                Next &rarr;
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- TAB 2: CUSTOMER PROFITABILITY --}}
            @if($active_tab === 'customers')
                <div class="w-full overflow-x-auto min-w-0">
                    <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-white/[0.03] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-white/10">
                                <th class="py-3 px-4">Customer Name &amp; Contact</th>
                                <th class="py-3 px-4">Tariff Plan</th>
                                <th class="py-3 px-4 text-center">Calls (Success / Total)</th>
                                <th class="py-3 px-4 text-center">ASR %</th>
                                <th class="py-3 px-4 text-center">Talktime &amp; Pulses</th>
                                <th class="py-3 px-4 text-right">Vendor Cost (৳)</th>
                                <th class="py-3 px-4 text-right">Client Revenue (৳)</th>
                                <th class="py-3 px-4 text-right">Net Profit (৳)</th>
                                <th class="py-3 px-4 text-center">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse($customers as $c)
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition">
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $c['name'] }}</div>
                                        <div class="text-xs text-gray-400 font-mono">{{ $c['email'] }} | {{ $c['phone'] }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                            {{ $c['plan_name'] }}
                                        </span>
                                        <div class="text-[10px] text-gray-400 mt-0.5">
                                            Buy: ৳{{ $c['purchase_rate'] }} | Sell: ৳{{ $c['selling_rate'] }} ({{ $c['pulse_duration'] }}s)
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-center font-medium text-gray-700 dark:text-gray-300">
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $c['completed_calls'] }}</span>
                                        <span class="text-xs text-gray-400">/ {{ $c['total_calls'] }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold text-purple-600 dark:text-purple-400">
                                        {{ $c['asr'] }}%
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <div class="font-semibold text-gray-800 dark:text-gray-200">{{ $c['total_duration'] }}</div>
                                        <div class="text-xs text-gray-400">{{ number_format($c['total_pulses']) }} pulses</div>
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
                                        ৳ {{ number_format($c['cost'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-blue-600 dark:text-blue-400">
                                        ৳ {{ number_format($c['sales'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold {{ $c['is_profit'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $c['is_profit'] ? '+' : '' }}৳ {{ number_format($c['profit'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $c['is_profit'] ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                            {{ $c['margin'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-sm text-gray-400">
                                        No customer call activity recorded for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- TAB 3: DAILY BREAKDOWN --}}
            @if($active_tab === 'daily')
                <div class="w-full overflow-x-auto min-w-0">
                    <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-white/[0.03] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-white/10">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4 text-center">Calls (Success / Total)</th>
                                <th class="py-3 px-4 text-center">ASR %</th>
                                <th class="py-3 px-4 text-center">Total Talktime</th>
                                <th class="py-3 px-4 text-center">Billable Pulses</th>
                                <th class="py-3 px-4 text-right">Vendor Cost (৳)</th>
                                <th class="py-3 px-4 text-right">Sales Revenue (৳)</th>
                                <th class="py-3 px-4 text-right">Net Profit (৳)</th>
                                <th class="py-3 px-4 text-center">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse($daily as $d)
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition">
                                    <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">
                                        {{ $d['date_formatted'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-medium text-gray-700 dark:text-gray-300">
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $d['completed_calls'] }}</span>
                                        <span class="text-xs text-gray-400">/ {{ $d['total_calls'] }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold text-purple-600 dark:text-purple-400">
                                        {{ $d['asr'] }}%
                                    </td>
                                    <td class="py-3 px-4 text-center font-medium text-gray-700 dark:text-gray-300">
                                        {{ $d['duration'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono text-gray-700 dark:text-gray-300">
                                        {{ number_format($d['pulses']) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
                                        ৳ {{ number_format($d['cost'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-blue-600 dark:text-blue-400">
                                        ৳ {{ number_format($d['sales'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold {{ $d['is_profit'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $d['is_profit'] ? '+' : '' }}৳ {{ number_format($d['profit'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $d['is_profit'] ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                            {{ $d['margin'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-sm text-gray-400">
                                        No call traffic found for the chosen date range.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- TAB 4: GATEWAY & TRUNK --}}
            @if($active_tab === 'trunks')
                <div class="w-full overflow-x-auto min-w-0">
                    <table class="w-full text-left text-xs whitespace-nowrap border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-white/[0.03] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-white/10">
                                <th class="py-3 px-4">Caller ID / Gateway Name</th>
                                <th class="py-3 px-4">SIP Trunk</th>
                                <th class="py-3 px-4 text-center">Calls (Success / Total)</th>
                                <th class="py-3 px-4 text-center">Total Talktime</th>
                                <th class="py-3 px-4 text-center">Total Pulses</th>
                                <th class="py-3 px-4 text-right">Vendor Cost (৳)</th>
                                <th class="py-3 px-4 text-right">Client Revenue (৳)</th>
                                <th class="py-3 px-4 text-right">Net Profit (৳)</th>
                                <th class="py-3 px-4 text-center">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse($trunks as $t)
                                <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition">
                                    <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">
                                        {{ $t['name'] }}
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs text-gray-600 dark:text-gray-400">
                                        {{ $t['trunk'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-medium text-gray-700 dark:text-gray-300">
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $t['completed_calls'] }}</span>
                                        <span class="text-xs text-gray-400">/ {{ $t['total_calls'] }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono text-xs text-gray-600 dark:text-gray-400">
                                        {{ $t['duration'] }}
                                    </td>
                                    <td class="py-3 px-4 text-center font-mono text-xs text-gray-600 dark:text-gray-400">
                                        {{ number_format($t['pulses']) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
                                        ৳ {{ number_format($t['cost'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-blue-600 dark:text-blue-400">
                                        ৳ {{ number_format($t['sales'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                        +৳ {{ number_format($t['profit'], 2) }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            {{ $t['margin'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-sm text-gray-400">
                                        No trunk usage recorded during this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</x-filament-panels::page>
