<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Header Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Reseller Advance Profit & Loss (P&L) Statement
                    </h3>
                    <p class="text-xs text-gray-500">Comprehensive gross margin analysis, wholesale purchase cost, retail sales, and client-by-client profitability.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button wire:click="exportCsv" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-xs text-white shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export P&L Statement (CSV)
                    </button>
                </div>
            </div>

            {{-- Filter Inputs Row --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Time Preset</label>
                    <select wire:model.live="date_range" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="this_week">This Week</option>
                        <option value="last_7_days">Last 7 Days</option>
                        <option value="this_month">This Month</option>
                        <option value="last_month">Last Month</option>
                        <option value="this_year">This Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>

                @if($date_range === 'custom')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">From Date</label>
                        <input type="date" wire:model.live="from_date" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">To Date</label>
                        <input type="date" wire:model.live="to_date" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Filter Client</label>
                    <select wire:model.live="customer_id" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                        <option value="all">All Managed Clients ({{ count($customers ?? []) }})</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Telecom Operator</label>
                    <select wire:model.live="operator_filter" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                        <option value="all">All Operators</option>
                        <option value="gp">Grameenphone (017, 013)</option>
                        <option value="robi">Robi (018)</option>
                        <option value="banglalink">Banglalink (019, 014)</option>
                        <option value="teletalk">Teletalk (015)</option>
                        <option value="airtel">Airtel (016)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Channel / Type</label>
                    <select wire:model.live="call_type" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="all">All Types</option>
                        <option value="marketing">Bulk Broadcast</option>
                        <option value="ivr">Interactive IVR</option>
                        <option value="quick">Quick Call</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Search Destination</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search phone..." class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                </div>
            </div>
        </div>

        {{-- 6 Executive Financial KPI Cards --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            {{-- Card 1: Gross Sales --}}
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Gross Retail Sales</span>
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 flex items-center justify-center text-indigo-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-2xl font-mono font-extrabold text-indigo-600 dark:text-indigo-400">৳{{ number_format((float) ($summary['total_sales'] ?? 0), 2) }}</span>
                </div>
                <span class="text-[10px] text-gray-400 mt-1">Total revenue from clients</span>
            </div>

            {{-- Card 2: Wholesale Purchase Cost --}}
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Wholesale Cost</span>
                    <div class="w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-950/60 flex items-center justify-center text-rose-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-2xl font-mono font-extrabold text-gray-800 dark:text-gray-200">৳{{ number_format((float) ($summary['wholesale_cost'] ?? 0), 2) }}</span>
                </div>
                <span class="text-[10px] text-gray-400 mt-1">Paid to Super Admin</span>
            </div>

            {{-- Card 3: Net Gross Profit --}}
            <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-500/10 via-teal-500/10 to-green-500/10 border border-emerald-500/30 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-emerald-700 dark:text-emerald-300">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Net Gross Profit</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-2xl font-mono font-extrabold text-emerald-600 dark:text-emerald-400">+৳{{ number_format((float) ($summary['gross_profit'] ?? 0), 2) }}</span>
                </div>
                <span class="text-[10px] text-emerald-700 dark:text-emerald-300 font-semibold mt-1">Direct Reseller Earning</span>
            </div>

            {{-- Card 4: Profit Margin % --}}
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Gross Margin %</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-50 dark:bg-amber-950/60 flex items-center justify-center text-amber-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-2xl font-mono font-extrabold text-amber-500">{{ $summary['profit_margin'] ?? 0 }}%</span>
                </div>
                <span class="text-[10px] text-gray-400 mt-1">Margin on sales</span>
            </div>

            {{-- Card 5: Billable Time & Pulses --}}
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Total Billable Time</span>
                    <div class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/60 flex items-center justify-center text-blue-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-2xl font-mono font-extrabold text-gray-900 dark:text-gray-100">{{ $summary['total_duration_formatted'] ?? '0s' }}</span>
                </div>
                <span class="text-[10px] text-gray-400 mt-1">{{ number_format($summary['total_pulses'] ?? 0) }} pulses billed</span>
            </div>

            {{-- Card 6: Active Clients & ARPU --}}
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-[11px] font-bold uppercase tracking-wider">Clients Active / ARPU</span>
                    <div class="w-7 h-7 rounded-lg bg-purple-50 dark:bg-purple-950/60 flex items-center justify-center text-purple-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2 flex items-baseline gap-1">
                    <span class="text-2xl font-mono font-extrabold text-gray-900 dark:text-gray-100">{{ $summary['active_clients'] ?? 0 }}</span>
                    <span class="text-xs text-gray-400 font-mono">/ ৳{{ $summary['arpu'] ?? 0 }}</span>
                </div>
                <span class="text-[10px] text-gray-400 mt-1">Avg profit per active client</span>
            </div>
        </div>

        {{-- Tab Navigation Bar --}}
        <div class="flex items-center gap-2 border-b border-gray-200 dark:border-gray-800 overflow-x-auto pb-1">
            <button 
                wire:click="$set('active_tab', 'clients')" 
                type="button" 
                class="px-4 py-2 text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap @if($active_tab === 'clients') bg-emerald-600 text-white shadow-sm @else text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 @endif">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Client P&L Breakdown ({{ count($clients_breakdown ?? []) }})
            </button>

            <button 
                wire:click="$set('active_tab', 'operators')" 
                type="button" 
                class="px-4 py-2 text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap @if($active_tab === 'operators') bg-emerald-600 text-white shadow-sm @else text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 @endif">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Telecom Operators (GP, Robi, BL, etc.)
            </button>

            <button 
                wire:click="$set('active_tab', 'trend')" 
                type="button" 
                class="px-4 py-2 text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap @if($active_tab === 'trend') bg-emerald-600 text-white shadow-sm @else text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 @endif">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Daily Profit Timeline
            </button>

            <button 
                wire:click="$set('active_tab', 'ledger')" 
                type="button" 
                class="px-4 py-2 text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap @if($active_tab === 'ledger') bg-emerald-600 text-white shadow-sm @else text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 @endif">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Itemized Calls Ledger
            </button>
        </div>

        {{-- TAB 1: Client-by-Client P&L Breakdown --}}
        @if($active_tab === 'clients')
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base">Client Profitability & Margin Performance</h4>
                        <p class="text-xs text-gray-500">Retail price billed to client vs wholesale cost paid to Super Admin per client.</p>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                        {{ count($clients_breakdown) }} Clients Active
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">Client</th>
                                <th class="px-4 py-3">Current Balance</th>
                                <th class="px-4 py-3">Client Rate</th>
                                <th class="px-4 py-3">Calls (ASR)</th>
                                <th class="px-4 py-3">Duration (Pulses)</th>
                                <th class="px-4 py-3 text-right">Retail Revenue</th>
                                <th class="px-4 py-3 text-right">Wholesale Cost</th>
                                <th class="px-4 py-3 text-right">Net Profit (BDT)</th>
                                <th class="px-4 py-3 text-right">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($clients_breakdown as $cb)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors @if($cb['is_low_margin']) bg-amber-500/5 @endif">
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
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400">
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
                            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-4 shadow-sm flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full {{ $ob['color'] }}"></span>
                                        <span class="font-bold text-xs text-gray-900 dark:text-gray-100">{{ $ob['name'] }}</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-gray-400">{{ $ob['code'] }}</span>
                                </div>

                                <div class="mt-3">
                                    <span class="text-xl font-extrabold font-mono text-emerald-600 dark:text-emerald-400">+৳{{ number_format($ob['profit'], 2) }}</span>
                                    <span class="text-[10px] text-gray-400 block font-semibold mt-0.5">Profit (Margin {{ $ob['margin_pct'] }}%)</span>
                                </div>

                                <div class="mt-3 pt-2 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-[11px] font-mono">
                                    <span class="text-gray-500">Sales: ৳{{ number_format($ob['revenue'], 2) }}</span>
                                    <span class="text-gray-400">{{ $ob['calls'] }} calls</span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Full Operator Table --}}
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                        <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base">Operator Performance Ledger</h4>
                        <p class="text-xs text-gray-500">Breakdown across mobile networks in Bangladesh.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                <tr>
                                    <th class="px-4 py-3">Operator</th>
                                    <th class="px-4 py-3">Prefix</th>
                                    <th class="px-4 py-3">Answered Calls</th>
                                    <th class="px-4 py-3">Duration</th>
                                    <th class="px-4 py-3 text-right">Revenue (BDT)</th>
                                    <th class="px-4 py-3 text-right">Wholesale (BDT)</th>
                                    <th class="px-4 py-3 text-right">Net Profit (BDT)</th>
                                    <th class="px-4 py-3 text-right">Margin %</th>
                                    <th class="px-4 py-3 text-right">Share %</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                                @foreach($operators_breakdown as $ob)
                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                        <td class="px-4 py-3 font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $ob['color'] }}"></span>
                                            {{ $ob['name'] }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-gray-500">{{ $ob['code'] }}</td>
                                        <td class="px-4 py-3 font-mono">{{ number_format($ob['calls']) }}</td>
                                        <td class="px-4 py-3 font-mono">{{ $ob['duration_formatted'] }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-semibold text-indigo-600">৳{{ number_format($ob['revenue'], 4) }}</td>
                                        <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format($ob['wholesale'], 4) }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400">+৳{{ number_format($ob['profit'], 4) }}</td>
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
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base">Day-by-Day Financial Statement</h4>
                    <p class="text-xs text-gray-500">Daily turnover, Super Admin costs, and reseller profits.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Completed Calls</th>
                                <th class="px-4 py-3">Duration</th>
                                <th class="px-4 py-3 text-right">Gross Sales (BDT)</th>
                                <th class="px-4 py-3 text-right">Wholesale Cost (BDT)</th>
                                <th class="px-4 py-3 text-right">Net Profit (BDT)</th>
                                <th class="px-4 py-3 text-right">Margin %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($daily_trend as $dt)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">{{ $dt['date'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ number_format($dt['calls']) }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $dt['duration_formatted'] }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold text-indigo-600">৳{{ number_format($dt['revenue'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format($dt['wholesale'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400">+৳{{ number_format($dt['profit'], 4) }}</td>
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
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base">Call-by-Call Profit Audit</h4>
                    <p class="text-xs text-gray-500">Detailed itemized ledger showing individual call margins.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="px-4 py-3">Connect Time</th>
                                <th class="px-4 py-3">Client</th>
                                <th class="px-4 py-3">Dialed Destination</th>
                                <th class="px-4 py-3">Dialed Number</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Duration</th>
                                <th class="px-4 py-3 text-right">Client Billed</th>
                                <th class="px-4 py-3 text-right">SP Base Cost</th>
                                <th class="px-4 py-3 text-right">Profit (BDT)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($calls_ledger as $call)
                                @php
                                    $op = $this->getDestinationOperator($call->phone_number);
                                    $connectTime = $call->initiated_at ?? $call->created_at;
                                    $margin = $this->calculateCallMargin($call);
                                @endphp
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-4 py-3 font-mono text-gray-400">#{{ $call->id }}</td>
                                    <td class="px-4 py-3 font-mono text-gray-500 whitespace-nowrap">{{ $connectTime ? $connectTime->format('d-m-y H:i:s') : '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-gray-900 dark:text-gray-100 block">{{ $call->user?->name ?? 'Client' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $op['color'] }}">{{ $op['name'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">{{ $call->phone_number }}</td>
                                    <td class="px-4 py-3">
                                        @if($call->status === \App\Enums\CallStatus::Completed || $call->status?->value === 'completed')
                                            <span class="text-emerald-600 font-bold">Answered</span>
                                        @else
                                            <span class="text-rose-500 font-medium">Failed</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-mono font-semibold">{{ $this->formatSeconds((float) $call->duration) }} <span class="text-[10px] text-gray-400 font-normal">({{ (int) $call->duration }}s)</span></td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-indigo-600">৳{{ number_format((float) $call->cost, 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-500">৳{{ number_format((float) $margin['wholesale'], 4) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-extrabold text-emerald-600 dark:text-emerald-400">+৳{{ number_format((float) $margin['profit'], 4) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-8 text-center text-gray-400">No calls matching the filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                    {{ $calls_ledger->links() }}
                </div>
            </div>
        @endif

    </div>
</x-filament-panels::page>
