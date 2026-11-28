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

    <div class="space-y-4 sm:space-y-5">

        {{-- 1. Softcents Filter Bar --}}
        <div class="dashboard-filter-bar">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Reseller Telecom Monitor &amp; Call Analytics
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            লাইভ চ্যানেল মনিটর, ক্লায়েন্ট কল ট্রাফিক এবং মার্জিন বিশ্লেষণ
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

            {{-- Filter Row --}}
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

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full lg:w-auto">
                    <select wire:model.live="customer_id" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Clients ({{ count($customers ?? []) }})</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>

                    <select wire:model.live="status_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Statuses</option>
                        <option value="processing">In-Call Active</option>
                        <option value="completed">Answered</option>
                        <option value="failed">Failed / No Answer</option>
                    </select>

                    <select wire:model.live="call_type" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Channels</option>
                        <option value="marketing">Broadcast</option>
                        <option value="ivr">IVR Campaign</option>
                        <option value="quick">Quick Call</option>
                    </select>

                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search number..." class="w-full text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 pl-7 pr-2 py-1 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Softcents 6-Counter Metric Boxes (Grid-6) --}}
        @php $summary = $summary ?? []; @endphp
        <div class="gpt-dashboard-card grid-6">
            {{-- 1. Total Calls --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Calls">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($summary['total_calls'] ?? 0) }}</h5>
                    <p>Total Calls</p>
                    <div class="sub-label">Answered: {{ $summary['completed_calls'] ?? 0 }}</div>
                </div>
            </div>

            {{-- 2. Answer Rate (ASR) --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="ASR">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600">{{ $summary['asr'] ?? 0 }}%</h5>
                    <p>Answer Rate (ASR)</p>
                    <div class="sub-label">Telecom delivery</div>
                </div>
            </div>

            {{-- 3. In-Call Active --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Active">
                </div>
                <div class="content-side">
                    <h5 class="text-amber-500">{{ number_format($summary['processing_calls'] ?? 0) }}</h5>
                    <p>In-Call Active</p>
                    <div class="sub-label">Live channels talking</div>
                </div>
            </div>

            {{-- 4. Client Revenue --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #e1dfff;">
                    <img src="/assets/img/icon/credit.svg" alt="Revenue">
                </div>
                <div class="content-side">
                    <h5 class="text-indigo-600">৳{{ number_format((float) ($summary['total_retail_cost'] ?? 0), 2) }}</h5>
                    <p>Client Revenue</p>
                    <div class="sub-label">Billed to clients</div>
                </div>
            </div>

            {{-- 5. SP Base Cost --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/banner.svg" alt="Cost">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format((float) ($summary['total_wholesale_cost'] ?? 0), 2) }}</h5>
                    <p>SP Base Cost</p>
                    <div class="sub-label">Paid to Super Admin</div>
                </div>
            </div>

            {{-- 6. Reseller Profit --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #fde7fc;">
                    <img src="/assets/img/icon/suggestions.svg" alt="Profit">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600 dark:text-emerald-400">+৳{{ number_format((float) ($summary['total_profit'] ?? 0), 2) }}</h5>
                    <p class="font-bold text-emerald-600 dark:text-emerald-400">Reseller Profit</p>
                    <div class="sub-label">Direct gross margin</div>
                </div>
            </div>
        </div>

        {{-- 3. Live Active Call & Channel Monitor Card --}}
        @php 
            $activeCount = $active_processing_count ?? 0;
            $processingCount = (int) ($summary['processing_calls'] ?? 0);
            $totalCallsCount = (int) ($summary['total_calls'] ?? 0);
        @endphp
        <div class="new-card">
            <div class="card-header overview-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                    </span>
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2 mb-0">
                            Active Call &amp; Channel Monitor
                            <span class="px-2 py-0.5 rounded-full text-xs font-mono font-bold bg-emerald-600 text-white">
                                {{ $activeCount }} {{ \Illuminate\Support\Str::plural('Channel', $activeCount) }} Connected
                            </span>
                        </h4>
                        <span class="text-xs text-gray-500">Live active connected calls across all originating clients</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-emerald-500 transition-colors">
                        <input type="checkbox" wire:model.live="auto_refresh" class="rounded text-emerald-600 focus:ring-emerald-500">
                        <span>Auto-Refresh Monitor</span>
                    </label>
                </div>
            </div>

            <div class="p-3 sm:p-4">
                <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-2">Telecom Trunk Gateway</th>
                                <th class="px-4 py-2 text-center">Total Dialed Today</th>
                                <th class="px-4 py-2 text-center">Connected Talking</th>
                                <th class="px-4 py-2 text-center">Pending Ringing</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300 font-mono">
                            <tr>
                                <td class="px-4 py-2 font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    138.252.124.48 (Primary Switch)
                                </td>
                                <td class="px-4 py-2 text-center">{{ $totalCallsCount }}</td>
                                <td class="px-4 py-2 text-center text-emerald-600 font-bold">{{ $activeCount }}</td>
                                <td class="px-4 py-2 text-center text-amber-500 font-bold">{{ $processingCount }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 4. Client Call Ledger & Profit Breakdown Table Card --}}
        <div @if($poll_interval !== 'off') wire:poll.{{ $poll_interval }} @endif class="new-card">
            <div class="card-header subscription-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0 flex items-center gap-2">
                        @if($status_filter === 'processing')
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                            </span>
                            Live Telecom Monitor (Client Active Calls)
                        @else
                            Client Call Ledger &amp; Profit Breakdown
                        @endif
                    </h4>
                    <span class="text-xs text-gray-500">Originating clients, telecom destinations, live duration ticker, and reseller margin</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="font-semibold text-gray-600 dark:text-gray-400">Refresh:</span>
                        <select wire:model.live="poll_interval" class="text-xs rounded-lg py-1 px-2 border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 font-medium">
                            <option value="2s">2s</option>
                            <option value="3s">3s</option>
                            <option value="5s">5s</option>
                            <option value="off">Off</option>
                        </select>
                    </div>

                    @if($status_filter === 'processing')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $calls->total() }} Active
                        </span>
                    @endif
                </div>
            </div>

            {{-- Table with touch scrolling --}}
            <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-600 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                        <tr>
                            <th class="px-3.5 py-3">Sl.</th>
                            <th class="px-3.5 py-3">Originating Client</th>
                            <th class="px-3.5 py-3">Reseller ID</th>
                            <th class="px-3.5 py-3">Destination</th>
                            <th class="px-3.5 py-3">Caller In</th>
                            <th class="px-3.5 py-3">Caller Out</th>
                            <th class="px-3.5 py-3">Dialed Number</th>
                            <th class="px-3.5 py-3">Connect Time</th>
                            <th class="px-3.5 py-3">Dur</th>
                            <th class="px-3.5 py-3 text-center">Status</th>
                            <th class="px-3.5 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Profit (BDT)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                        @forelse($calls as $index => $call)
                            @php
                                $statusVal = $call->status instanceof \App\Enums\CallStatus ? $call->status->value : (string) $call->status;
                                $isProcessing = in_array($statusVal, ['processing', 'initiated'], true);
                                $op = $this->getDestinationOperator($call->phone_number);
                                $connectTime = $call->initiated_at ?? $call->created_at;
                                $elapsedSec = $connectTime ? (int) abs(now()->diffInSeconds($connectTime)) : 0;
                                $margin = $this->calculateCallMargin($call);
                            @endphp
                            <tr wire:key="sp-call-row-{{ $call->id }}-{{ $statusVal }}" class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors @if($isProcessing) bg-emerald-500/5 @endif font-mono">
                                <td class="px-3.5 py-2.5 font-mono text-gray-500">
                                    {{ $calls->firstItem() + $index }}
                                    <span class="text-[10px] text-gray-400 block font-normal">#{{ $call->id }}</span>
                                </td>
                                <td class="px-3.5 py-2.5 font-sans">
                                    <span class="font-bold text-gray-900 dark:text-gray-100 block">{{ $call->user?->name ?? 'Client' }}</span>
                                    <span class="text-[11px] text-gray-500 font-mono">{{ $call->user?->phone ?? '-' }}</span>
                                </td>
                                <td class="px-3.5 py-2.5 font-mono text-[11px] text-gray-500">
                                    {{ Auth::user()->phone ?? ('SP#' . Auth::id()) }}
                                </td>
                                <td class="px-3.5 py-2.5 font-sans">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $op['color'] }}">
                                        {{ $op['name'] }}
                                    </span>
                                </td>
                                <td class="px-3.5 py-2.5 font-mono text-gray-600 dark:text-gray-400">
                                    {{ $call->user?->phone ?? $call->caller?->caller_number ?? '-' }}
                                </td>
                                <td class="px-3.5 py-2.5 font-mono text-gray-600 dark:text-gray-400">
                                    {{ $call->caller?->caller_number ?? '-' }}
                                </td>
                                <td class="px-3.5 py-2.5 font-mono font-bold text-gray-900 dark:text-gray-100">
                                    {{ $call->phone_number }}
                                </td>
                                <td class="px-3.5 py-2.5 whitespace-nowrap font-mono text-[11px] text-gray-600 dark:text-gray-400">
                                    {{ $connectTime ? $connectTime->format('y-m-d H:i:s') : '-' }}
                                </td>
                                <td class="px-3.5 py-2.5">
                                    @if($isProcessing)
                                        <div 
                                            wire:ignore
                                            x-data="{
                                                start: Date.now() - ({{ $elapsedSec }} * 1000),
                                                sec: {{ $elapsedSec }},
                                                timer: null,
                                                tick() {
                                                    this.sec = Math.max(0, Math.floor((Date.now() - this.start) / 1000));
                                                },
                                                format(s) {
                                                    let m = Math.floor(s / 60);
                                                    let r = Math.floor(s % 60);
                                                    return m + ':' + (r < 10 ? '0' : '') + r;
                                                }
                                            }" 
                                            x-init="timer = setInterval(() => tick(), 1000); $cleanup(() => { if (timer) clearInterval(timer); })"
                                        >
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 shadow-2xs">
                                                <span class="relative flex h-2 w-2">
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                                </span>
                                                <span x-text="format(sec)">{{ $this->formatSeconds($elapsedSec) }}</span>
                                            </span>
                                        </div>
                                    @elseif($call->status === \App\Enums\CallStatus::Completed || $statusVal === 'completed')
                                        <span class="font-mono font-bold text-gray-900 dark:text-gray-100">
                                            {{ $this->formatSeconds((float) $call->duration) }}
                                            <span class="text-[10px] text-gray-400 font-normal">({{ (int) $call->duration }}s)</span>
                                        </span>
                                    @else
                                        <span class="text-gray-400 font-mono">-</span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-2.5 text-center font-sans">
                                    @if($isProcessing)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 border border-blue-300">
                                            In-Call
                                        </span>
                                    @elseif($call->status === \App\Enums\CallStatus::Completed || $statusVal === 'completed')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-300">
                                            Answered
                                        </span>
                                    @elseif($call->status === \App\Enums\CallStatus::Failed || $statusVal === 'failed')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border border-rose-300">
                                            Failed
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-800 border">
                                            {{ ucfirst($statusVal) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-2.5 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">
                                    +৳{{ number_format((float) $margin['profit'], 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-gray-400 font-medium">
                                    No client calls found matching the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3.5 sm:p-4 border-t border-gray-100 dark:border-gray-800">
                {{ $calls->links() }}
            </div>
        </div>

    </div>
</x-filament-panels::page>
