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

        /* Filter Presets Group (Scrollable on small mobile screens) */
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

        /* Responsive 6-Counter Grid */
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

        /* Counter Boxes */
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

        /* Card Styles */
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

    <div class="space-y-4 sm:space-y-5">

        {{-- 1. Exact Softcents Style Filter Bar (Mobile & PC Responsive) --}}
        <div class="dashboard-filter-bar">
            {{-- Top Header Row: Title, Date Pill & Export Button --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Reseller Advance Profit &amp; Loss (P&amp;L) Statement
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            ব্যবহৃত ভয়েস এসএমএস (Used Call) এর ভিত্তিতে মার্জিন ও প্রফিট বিশ্লেষণ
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

            {{-- Filter Row: Preset Switchers & Custom Inputs --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-3">
                {{-- Date Presets --}}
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

                    {{-- Custom Date Inputs --}}
                    <div class="flex items-center gap-1.5 w-full sm:w-auto">
                        <input type="date" wire:model.live="from_date" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                        <span class="text-gray-400 text-xs font-bold">-</span>
                        <input type="date" wire:model.live="to_date" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                        <button type="button" wire:click="applyCustomDate" class="px-2.5 py-1 text-xs rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold transition-all shadow-2xs flex items-center justify-center flex-shrink-0" style="height: 30px;" title="Apply Date Range">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Secondary Filters Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full lg:w-auto">
                    {{-- Client Dropdown --}}
                    <select wire:model.live="customer_id" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Managed Clients</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>

                    {{-- Operator Dropdown --}}
                    <select wire:model.live="operator_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Operators</option>
                        <option value="gp">Grameenphone (017, 013)</option>
                        <option value="robi">Robi (018)</option>
                        <option value="banglalink">Banglalink (019, 014)</option>
                        <option value="teletalk">Teletalk (015)</option>
                        <option value="airtel">Airtel (016)</option>
                    </select>

                    {{-- Channel Type --}}
                    <select wire:model.live="call_type" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Channels</option>
                        <option value="marketing">Broadcast</option>
                        <option value="ivr">IVR Campaign</option>
                        <option value="quick">Quick Call</option>
                    </select>

                    {{-- Search Input --}}
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search phone..." class="w-full text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 pl-7 pr-2 py-1 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Exact Softcents Style 6-Counter Metric Boxes (Grid-6) --}}
        @php $summary = $summary ?? []; @endphp
        <div class="gpt-dashboard-card grid-6">
            {{-- 1. Gross Retail Sales --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #e1dfff;">
                    <img src="/assets/img/icon/credit.svg" alt="Retail Sales" onerror="this.src='/assets/images/icons/currencies.svg'">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format((float) ($summary['total_sales'] ?? 0), 2) }}</h5>
                    <p>Gross Retail Sales</p>
                    <div class="sub-label">Client end-user billing</div>
                </div>
            </div>

            {{-- 2. Wholesale Cost --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/banner.svg" alt="Wholesale Cost">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format((float) ($summary['wholesale_cost'] ?? 0), 2) }}</h5>
                    <p>Wholesale Cost</p>
                    <div class="sub-label">Paid to Super Admin</div>
                </div>
            </div>

            {{-- 3. Net Gross Profit --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Profit">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600 dark:text-emerald-400">+৳{{ number_format((float) ($summary['gross_profit'] ?? 0), 2) }}</h5>
                    <p class="font-bold text-emerald-600 dark:text-emerald-400">Net Gross Profit</p>
                    <div class="sub-label">Direct Reseller Earning</div>
                </div>
            </div>

            {{-- 4. Gross Margin % --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="Margin">
                </div>
                <div class="content-side">
                    <h5 class="text-amber-500">{{ $summary['profit_margin'] ?? 0 }}%</h5>
                    <p>Gross Margin %</p>
                    <div class="sub-label">Margin on retail sales</div>
                </div>
            </div>

            {{-- 5. Total Voice SMS (কয়টা Voice SMS) --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Voice SMS">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($summary['total_calls'] ?? 0) }}</h5>
                    <p>Total Voice SMS</p>
                    <div class="sub-label">{{ number_format($summary['completed_calls'] ?? 0) }} answered / {{ number_format($summary['total_pulses'] ?? 0) }} pulses</div>
                </div>
            </div>

            {{-- 6. Active Clients & ARPU --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #fde7fc;">
                    <img src="/assets/img/icon/user1.png" alt="Clients">
                </div>
                <div class="content-side">
                    <h5>{{ $summary['active_clients'] ?? 0 }} <span class="text-xs font-normal text-gray-500">/ ৳{{ $summary['arpu'] ?? 0 }}</span></h5>
                    <p>Active Clients &amp; ARPU</p>
                    <div class="sub-label">Avg profit per client</div>
                </div>
            </div>
        </div>

        {{-- 3. Segmented Pill Tab Bar (Softcents Primary Blue Styling) --}}
        <div class="filter-btn-group-wrapper">
            <div class="inline-flex rounded-xl bg-gray-100 dark:bg-white/5 p-1 text-xs font-semibold gap-1">
                <button 
                    wire:click="$set('active_tab', 'clients')" 
                    type="button" 
                    class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 whitespace-nowrap {{ $active_tab === 'clients' ? 'bg-white dark:bg-gray-800 shadow-xs text-blue-600 dark:text-blue-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Client P&amp;L Breakdown</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ $active_tab === 'clients' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300' }}">
                        {{ count($clients_breakdown ?? []) }}
                    </span>
                </button>

                <button 
                    wire:click="$set('active_tab', 'operators')" 
                    type="button" 
                    class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 whitespace-nowrap {{ $active_tab === 'operators' ? 'bg-white dark:bg-gray-800 shadow-xs text-blue-600 dark:text-blue-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Telecom Operators</span>
                </button>

                <button 
                    wire:click="$set('active_tab', 'trend')" 
                    type="button" 
                    class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 whitespace-nowrap {{ $active_tab === 'trend' ? 'bg-white dark:bg-gray-800 shadow-xs text-blue-600 dark:text-blue-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Daily Profit Timeline</span>
                </button>

                <button 
                    wire:click="$set('active_tab', 'ledger')" 
                    type="button" 
                    class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 whitespace-nowrap {{ $active_tab === 'ledger' ? 'bg-white dark:bg-gray-800 shadow-xs text-blue-600 dark:text-blue-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Itemized Calls Ledger</span>
                </button>
            </div>
        </div>

        {{-- 4. Content Cards (Exact Softcents .new-card with .card-header) --}}

        {{-- TAB 1: Client-by-Client P&L Breakdown --}}
        @if($active_tab === 'clients')
            <div class="new-card">
                <div class="card-header subscription-header flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Client Profitability &amp; Margin Performance</h4>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            {{ count($clients_breakdown) }} Clients Active
                        </span>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">
                        {{ $this->filter_label }}
                    </span>
                </div>

                {{-- Mobile Card View (< 768px) --}}
                <div class="block md:hidden p-3 space-y-3">
                    @forelse($clients_breakdown as $cb)
                        <div class="p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 shadow-2xs space-y-2.5">
                            <div class="flex items-start justify-between gap-2 border-b border-gray-100 dark:border-white/5 pb-2">
                                <div>
                                    <div class="font-bold text-sm text-gray-900 dark:text-white">{{ $cb['name'] }}</div>
                                    <div class="text-[11px] text-gray-500 font-mono">{{ $cb['phone'] }} &bull; {{ $cb['company'] }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold @if($cb['margin_pct'] >= 20) bg-emerald-500/10 text-emerald-600 @else bg-blue-500/10 text-blue-600 @endif">
                                    {{ $cb['margin_pct'] }}% Margin
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                    <span class="text-[10px] text-gray-500 uppercase font-semibold">Client Revenue</span>
                                    <div class="font-mono font-bold text-indigo-600 dark:text-indigo-400">৳{{ number_format($cb['revenue'], 2) }}</div>
                                </div>
                                <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                    <span class="text-[10px] text-gray-500 uppercase font-semibold">Wholesale Cost</span>
                                    <div class="font-mono font-bold text-gray-700 dark:text-gray-300">৳{{ number_format($cb['wholesale'], 2) }}</div>
                                </div>
                                <div class="bg-emerald-500/10 p-2 rounded-lg border border-emerald-500/20 col-span-2">
                                    <span class="text-[10px] text-emerald-700 dark:text-emerald-400 uppercase font-bold">Reseller Net Profit</span>
                                    <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base">+৳{{ number_format($cb['profit'], 2) }}</div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1 text-gray-500 border-t border-gray-100 dark:border-white/5 font-mono">
                                <span>{{ number_format($cb['total_calls']) }} calls ({{ $cb['asr'] }}% ans)</span>
                                <span>{{ $cb['duration_formatted'] }} ({{ number_format($cb['pulses']) }}p)</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-gray-400 font-medium">No client call activity found for this period.</div>
                    @endforelse
                </div>

                {{-- Desktop Full Responsive Table (>= 768px) --}}
                <div class="hidden md:block overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">Client</th>
                                <th class="px-4 py-3">Current Balance</th>
                                <th class="px-4 py-3">Client Rate</th>
                                <th class="px-4 py-3">Calls (ASR)</th>
                                <th class="px-4 py-3">Duration (Pulses)</th>
                                <th class="px-4 py-3 text-right">Retail Revenue</th>
                                <th class="px-4 py-3 text-right">Wholesale Cost</th>
                                <th class="px-4 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Net Profit (৳)</th>
                                <th class="px-4 py-3 text-right">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($clients_breakdown as $cb)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors @if($cb['is_low_margin']) bg-amber-500/5 @endif">
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-gray-900 dark:text-gray-100 block">{{ $cb['name'] }}</span>
                                        <span class="text-[10px] text-gray-400 font-mono">{{ $cb['phone'] }} &bull; {{ $cb['company'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-semibold text-emerald-600">
                                        ৳{{ number_format($cb['balance'], 2) }}
                                    </td>
                                    <td class="px-4 py-3 font-mono text-[11px] text-gray-600 dark:text-gray-400">
                                        ৳{{ number_format($cb['client_rate'], 4) }} / {{ $cb['client_pulse'] }}s
                                    </td>
                                    <td class="px-4 py-3 font-mono">
                                        <span class="font-bold text-gray-800 dark:text-gray-200">{{ number_format($cb['total_calls']) }}</span>
                                        <span class="text-[10px] text-gray-400 block">({{ $cb['asr'] }}% ans)</span>
                                    </td>
                                    <td class="px-4 py-3 font-mono">
                                        <span class="font-bold text-gray-800 dark:text-gray-200">{{ $cb['duration_formatted'] }}</span>
                                        <span class="text-[10px] text-gray-400 block">{{ number_format($cb['pulses']) }} pulses</span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-indigo-600">
                                        ৳{{ number_format($cb['revenue'], 4) }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-500">
                                        ৳{{ number_format($cb['wholesale'], 4) }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">
                                        +৳{{ number_format($cb['profit'], 4) }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-mono font-bold @if($cb['margin_pct'] >= 20) bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 @elseif($cb['margin_pct'] >= 10) bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 @else bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 @endif">
                                            {{ $cb['margin_pct'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-gray-400">
                                        No client call activity found in this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- TAB 2: Operators Breakdown --}}
        @if($active_tab === 'operators')
            <div class="space-y-4">
                {{-- Operator Cards Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    @foreach($operators_breakdown as $ob)
                        @if($ob['key'] !== 'Other')
                            <div class="couter-box">
                                <div class="icons" style="background-color: #f0f4ff;">
                                    <span class="w-4 h-4 rounded-full {{ $ob['color'] }}"></span>
                                </div>
                                <div class="content-side">
                                    <h5 class="text-emerald-600 dark:text-emerald-400">+৳{{ number_format($ob['profit'], 2) }}</h5>
                                    <p class="font-bold">{{ $ob['name'] }} ({{ $ob['code'] }})</p>
                                    <div class="sub-label">{{ $ob['calls'] }} calls &bull; Margin {{ $ob['margin_pct'] }}%</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Full Operator Table --}}
                <div class="new-card">
                    <div class="card-header overview-header flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Operator Performance Ledger</h4>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                                Mobile Networks
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                        <table class="w-full text-left text-xs whitespace-nowrap">
                            <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                                <tr>
                                    <th class="px-4 py-3">Operator</th>
                                    <th class="px-4 py-3">Prefix</th>
                                    <th class="px-4 py-3">Answered Calls</th>
                                    <th class="px-4 py-3">Duration</th>
                                    <th class="px-4 py-3 text-right">Revenue (BDT)</th>
                                    <th class="px-4 py-3 text-right">Wholesale (BDT)</th>
                                    <th class="px-4 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Net Profit (BDT)</th>
                                    <th class="px-4 py-3 text-right">Margin %</th>
                                    <th class="px-4 py-3 text-right">Share %</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                                @foreach($operators_breakdown as $ob)
                                    <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3 font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $ob['color'] }}"></span>
                                            {{ $ob['name'] }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-gray-500">{{ $ob['code'] }}</td>
                                        <td class="px-4 py-3 font-mono">{{ number_format($ob['calls']) }}</td>
                                        <td class="px-4 py-3 font-mono">{{ $ob['duration_formatted'] }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-semibold text-indigo-600">৳{{ number_format($ob['revenue'], 4) }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format($ob['wholesale'], 4) }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">+৳{{ number_format($ob['profit'], 4) }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-bold">{{ $ob['margin_pct'] }}%</td>
                                        <td class="px-4 py-3 text-right font-mono font-semibold text-gray-500">{{ $ob['share_pct'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- TAB 3: Daily Timeline Trend --}}
        @if($active_tab === 'trend')
            <div class="new-card">
                <div class="card-header users-header flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Day-by-Day Financial Statement</h4>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                            Daily Trend
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Completed Calls</th>
                                <th class="px-4 py-3">Duration</th>
                                <th class="px-4 py-3 text-right">Gross Sales (BDT)</th>
                                <th class="px-4 py-3 text-right">Wholesale Cost (BDT)</th>
                                <th class="px-4 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Net Profit (BDT)</th>
                                <th class="px-4 py-3 text-right">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($daily_trend as $dt)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">{{ $dt['date'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ number_format($dt['calls']) }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $dt['duration_formatted'] }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold text-indigo-600">৳{{ number_format($dt['revenue'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format($dt['wholesale'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">+৳{{ number_format($dt['profit'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold">{{ $dt['margin_pct'] }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">No calls recorded for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- TAB 4: Itemized Calls Ledger --}}
        @if($active_tab === 'ledger')
            <div class="new-card">
                <div class="card-header subscription-header flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Call-by-Call Profit Audit</h4>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            Itemized Log
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="px-4 py-3">Connect Time</th>
                                <th class="px-4 py-3">Client</th>
                                <th class="px-4 py-3">Destination</th>
                                <th class="px-4 py-3">Dialed Number</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3">Duration</th>
                                <th class="px-4 py-3 text-right">Client Billed</th>
                                <th class="px-4 py-3 text-right">SP Wholesale Cost</th>
                                <th class="px-4 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Profit (BDT)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($calls_ledger as $call)
                                @php
                                    $op = $this->getDestinationOperator($call->phone_number);
                                    $connectTime = $call->initiated_at ?? $call->created_at;
                                    $margin = $this->calculateCallMargin($call);
                                @endphp
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                    <td class="px-4 py-3 font-mono text-gray-400 font-semibold">#{{ $call->id }}</td>
                                    <td class="px-4 py-3 font-mono text-gray-500 whitespace-nowrap">{{ $connectTime ? $connectTime->format('d M Y, h:i A') : '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-gray-900 dark:text-gray-100 block">{{ $call->user?->name ?? 'Client' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $op['color'] }}">{{ $op['name'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">{{ $call->phone_number }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($call->status === \App\Enums\CallStatus::Completed || $call->status?->value === 'completed')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-300">Answered</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border border-rose-300">Failed</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-mono font-semibold">{{ $this->formatSeconds((float) $call->duration) }} <span class="text-[10px] text-gray-400 font-normal">({{ (int) $call->duration }}s)</span></td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-indigo-600">৳{{ number_format((float) $call->cost, 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format((float) $margin['wholesale'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">+৳{{ number_format((float) $margin['profit'], 4) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-8 text-center text-gray-400">No calls matching the filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-3 sm:p-4 border-t border-gray-100 dark:border-gray-800">
                    {{ $calls_ledger->links() }}
                </div>
            </div>
        @endif

    </div>
</x-filament-panels::page>
