<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 w-full">
                {{-- Left: Icon, Title & Date Badge --}}
                <div class="flex items-start sm:items-center gap-3">
                    <span class="p-2 sm:p-2.5 rounded-xl bg-primary-500/10 text-primary-600 dark:text-primary-400 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 21l18 0" />
                            <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" />
                            <path d="M5 21l0 -10.15" />
                            <path d="M19 21l0 -10.15" />
                            <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-white leading-tight">
                                Reseller &amp; Sub-Reseller Profit Ledger
                            </h3>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-primary-50 text-primary-700 border border-primary-200 dark:bg-primary-950/60 dark:text-primary-300 dark:border-primary-800">
                                📅 {{ $dateLabel }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            রিসেলার ও সাব-রিসেলারের তারিখভিত্তিক ও মোট প্রফিট রিপোর্ট (Usage / Call Based)
                        </p>
                    </div>
                </div>

                {{-- Right: Tab Switcher & Search Bar --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    {{-- Search Input --}}
                    <div class="relative w-full sm:w-48 lg:w-56">
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search" 
                            placeholder="Search reseller or date..."
                            class="w-full text-xs pl-8 pr-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 shadow-2xs"
                        >
                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Segmented Tabs --}}
                    <div class="inline-flex rounded-lg bg-gray-100 dark:bg-white/5 p-1 text-xs font-semibold flex-shrink-0 shadow-2xs">
                        <button 
                            type="button" 
                            wire:click="setTab('datewise')"
                            class="px-3 py-1.5 rounded-md transition-all flex items-center justify-center gap-1.5 {{ $activeTab === 'datewise' ? 'bg-white dark:bg-gray-800 shadow-xs text-primary-600 dark:text-primary-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                            <span>📅 Date-wise</span>
                            <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ $activeTab === 'datewise' ? 'bg-primary-100 dark:bg-primary-950 text-primary-700 dark:text-primary-300' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300' }}">
                                {{ count($dailyRows) }}
                            </span>
                        </button>
                        <button 
                            type="button" 
                            wire:click="setTab('summary')"
                            class="px-3 py-1.5 rounded-md transition-all flex items-center justify-center gap-1.5 {{ $activeTab === 'summary' ? 'bg-white dark:bg-gray-800 shadow-xs text-primary-600 dark:text-primary-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                            <span>👥 Reseller Summary</span>
                            <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ $activeTab === 'summary' ? 'bg-primary-100 dark:bg-primary-950 text-primary-700 dark:text-primary-300' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300' }}">
                                {{ count($summaryRows) }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </x-slot>

        {{-- Top Summary Metric Pills (Responsive Grid: 2 cols on mobile, 4 on desktop) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 mb-4">
            {{-- Metric 1: Reseller Profit --}}
            <div class="p-3 rounded-xl bg-emerald-500/5 dark:bg-emerald-500/10 border border-emerald-500/20 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Total Reseller Profit</span>
                <div class="text-base sm:text-xl font-black font-mono text-emerald-600 dark:text-emerald-400 mt-1">
                    ৳{{ number_format($totals['reseller_profit'], 2) }}
                </div>
                <span class="text-[11px] text-emerald-600/80 dark:text-emerald-400/80 font-medium mt-0.5">Margin: {{ $totals['margin'] }}%</span>
            </div>

            {{-- Metric 2: Superadmin Profit --}}
            <div class="p-3 rounded-xl bg-primary-500/5 dark:bg-primary-500/10 border border-primary-500/20 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-700 dark:text-primary-400">Admin Net Profit</span>
                <div class="text-base sm:text-xl font-black font-mono text-primary-600 dark:text-primary-400 mt-1">
                    ৳{{ number_format($totals['admin_profit'], 2) }}
                </div>
                <span class="text-[11px] text-primary-600/80 dark:text-primary-400/80 font-medium mt-0.5">Wholesale - Carrier Cost</span>
            </div>

            {{-- Metric 3: Retail Client Paid --}}
            <div class="p-3 rounded-xl bg-purple-500/5 dark:bg-purple-500/10 border border-purple-500/20 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-700 dark:text-purple-400">Retail Sales (Turnover)</span>
                <div class="text-base sm:text-xl font-black font-mono text-purple-600 dark:text-purple-400 mt-1">
                    ৳{{ number_format($totals['retail'], 2) }}
                </div>
                <span class="text-[11px] text-purple-600/80 dark:text-purple-400/80 font-medium mt-0.5">Paid by Client End-Users</span>
            </div>

            {{-- Metric 4: Total Calls & Pulses --}}
            <div class="p-3 rounded-xl bg-blue-500/5 dark:bg-blue-500/10 border border-blue-500/20 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-400">Calls &amp; Pulses</span>
                <div class="text-base sm:text-xl font-black font-mono text-blue-600 dark:text-blue-400 mt-1">
                    {{ number_format($totals['calls']) }} <span class="text-xs font-normal text-gray-500">calls</span>
                </div>
                <span class="text-[11px] text-blue-600/80 dark:text-blue-400/80 font-medium mt-0.5">{{ number_format($totals['pulses']) }} billable pulses</span>
            </div>
        </div>

        {{-- TAB 1: DATE-WISE REPORT --}}
        @if($activeTab === 'datewise')
            {{-- Mobile Cards View (Visible on screens < 768px) --}}
            <div class="block md:hidden space-y-3">
                @forelse($dailyRows as $row)
                    @php
                        $rowMargin = $row['retail_sales'] > 0 ? round(($row['reseller_profit'] / $row['retail_sales']) * 100, 1) : 0;
                    @endphp
                    <div class="p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 shadow-2xs space-y-3">
                        {{-- Top Header Row: Date & Reseller --}}
                        <div class="flex items-start justify-between gap-2 border-b border-gray-100 dark:border-white/5 pb-2.5">
                            <div>
                                <div class="font-bold text-sm text-gray-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-primary-500"></span>
                                    {{ $row['reseller_name'] }}
                                </div>
                                <div class="text-[11px] text-gray-500 font-mono">
                                    {{ '@' . ($row['reseller_username'] ?: 'sp-' . $row['reseller_id']) }}
                                    @if($row['sub_reseller_name'])
                                        &bull; <span class="text-purple-600 dark:text-purple-400 font-bold">SSP: {{ $row['sub_reseller_name'] }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                📅 {{ $row['date_formatted'] }}
                            </span>
                        </div>

                        {{-- 2x2 Financial Metrics Grid --}}
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                <span class="text-[10px] text-gray-500 uppercase font-semibold">Client Paid</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-gray-200">
                                    ৳{{ number_format($row['retail_sales'], 2) }}
                                </div>
                            </div>
                            <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                <span class="text-[10px] text-gray-500 uppercase font-semibold">Paid to Admin</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-gray-200">
                                    ৳{{ number_format($row['wholesale_to_admin'], 2) }}
                                </div>
                            </div>
                            <div class="bg-emerald-500/10 p-2 rounded-lg border border-emerald-500/20">
                                <span class="text-[10px] text-emerald-700 dark:text-emerald-400 uppercase font-bold">Reseller Profit</span>
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400">
                                    +৳{{ number_format($row['reseller_profit'], 2) }}
                                </div>
                            </div>
                            <div class="bg-primary-500/10 p-2 rounded-lg border border-primary-500/20">
                                <span class="text-[10px] text-primary-700 dark:text-primary-400 uppercase font-bold">Admin Profit</span>
                                <div class="font-mono font-black text-primary-600 dark:text-primary-400">
                                    +৳{{ number_format($row['admin_profit'], 2) }}
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Row: Calls, Pulses & Margin --}}
                        <div class="flex items-center justify-between text-xs pt-1 text-gray-500 border-t border-gray-100 dark:border-white/5">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-semibold">{{ number_format($row['calls_count']) }} calls</span>
                                <span>&bull;</span>
                                <span class="font-mono">{{ number_format($row['pulses']) }} pulses</span>
                            </div>
                            @if($rowMargin > 0)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                    {{ $rowMargin }}% Margin
                                </span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400 bg-gray-50/50 dark:bg-white/[0.01] rounded-xl border border-dashed border-gray-200 dark:border-white/10">
                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        No reseller call activity recorded for the selected date range.
                    </div>
                @endforelse
            </div>

            {{-- Desktop Full Responsive Table (Visible on screens >= 768px) --}}
            <div class="hidden md:block overflow-x-auto -mx-6 -mb-6 border-t border-gray-200 dark:border-white/10">
                <table class="w-full text-left text-xs whitespace-nowrap divide-y divide-gray-200 dark:divide-white/10">
                    <thead class="bg-gray-50/80 dark:bg-white/[0.02] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-3 px-4">Date (তারিখ)</th>
                            <th class="py-3 px-3">Reseller (SP)</th>
                            <th class="py-3 px-3">Sub-Reseller (SSP)</th>
                            <th class="py-3 px-3 text-center">Calls</th>
                            <th class="py-3 px-3 text-center">Pulses</th>
                            <th class="py-3 px-3 text-right">Client Paid (৳)</th>
                            <th class="py-3 px-3 text-right">Paid to Admin (৳)</th>
                            <th class="py-3 px-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Reseller Profit (৳)</th>
                            <th class="py-3 px-3 text-right font-bold text-primary-600 dark:text-primary-400">Admin Profit (৳)</th>
                            <th class="py-3 px-4 text-center">SP Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5 font-medium">
                        @forelse($dailyRows as $row)
                            @php
                                $rowMargin = $row['retail_sales'] > 0 ? round(($row['reseller_profit'] / $row['retail_sales']) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-gray-900 dark:text-white flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-primary-500"></span>
                                        {{ $row['date_formatted'] }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-mono">{{ $row['date'] }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="font-bold text-gray-900 dark:text-white">
                                        {{ $row['reseller_name'] }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 font-mono">
                                        {{ '@' . ($row['reseller_username'] ?: 'sp-' . $row['reseller_id']) }}
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($row['sub_reseller_name'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/20">
                                            {{ $row['sub_reseller_name'] }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center font-mono font-semibold">
                                    {{ number_format($row['calls_count']) }}
                                </td>
                                <td class="py-3 px-3 text-center font-mono text-gray-500">
                                    {{ number_format($row['pulses']) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-gray-700 dark:text-gray-300">
                                    ৳{{ number_format($row['retail_sales'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-gray-700 dark:text-gray-300">
                                    ৳{{ number_format($row['wholesale_to_admin'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">
                                    +৳{{ number_format($row['reseller_profit'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-primary-600 dark:text-primary-400 bg-primary-500/5">
                                    +৳{{ number_format($row['admin_profit'], 2) }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($rowMargin > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                            {{ $rowMargin }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                    No reseller call activity recorded for the selected date range.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($dailyRows) > 0)
                        <tfoot class="bg-gray-50/90 dark:bg-white/[0.04] font-bold text-[11px] uppercase tracking-wider text-gray-900 dark:text-white border-t border-gray-200 dark:border-white/10">
                            <tr>
                                <td colspan="3" class="py-3.5 px-4 text-left">
                                    Total ({{ count($dailyRows) }} active days)
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono">{{ number_format($totals['calls']) }}</td>
                                <td class="py-3.5 px-3 text-center font-mono">{{ number_format($totals['pulses']) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono">৳{{ number_format($totals['retail'], 2) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono">৳{{ number_format($totals['wholesale'], 2) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono text-emerald-600 dark:text-emerald-400 bg-emerald-500/10">
                                    +৳{{ number_format($totals['reseller_profit'], 2) }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono text-primary-600 dark:text-primary-400 bg-primary-500/10">
                                    +৳{{ number_format($totals['admin_profit'], 2) }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-emerald-600 dark:text-emerald-400">
                                    {{ $totals['margin'] }}%
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        @else
            {{-- TAB 2: RESELLER SUMMARY REPORT --}}
            {{-- Mobile Cards View (Visible on screens < 768px) --}}
            <div class="block md:hidden space-y-3">
                @forelse($summaryRows as $row)
                    @php
                        $rowMargin = $row['retail_sales'] > 0 ? round(($row['reseller_profit'] / $row['retail_sales']) * 100, 1) : 0;
                    @endphp
                    <div class="p-3.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 shadow-2xs space-y-3">
                        {{-- Top Header Row: Reseller & Role --}}
                        <div class="flex items-start justify-between gap-2 border-b border-gray-100 dark:border-white/5 pb-2.5">
                            <div>
                                <div class="font-bold text-sm text-gray-900 dark:text-white">
                                    <a href="{{ url('/superadmin/service-providers/' . $row['reseller_id'] . '/edit') }}" class="hover:underline hover:text-primary-600">
                                        {{ $row['reseller_name'] }}
                                    </a>
                                </div>
                                <div class="text-[11px] text-gray-500 font-mono">
                                    {{ '@' . ($row['reseller_username'] ?: 'sp-' . $row['reseller_id']) }}
                                    @if($row['sub_reseller_name'])
                                        &bull; <span class="text-purple-600 dark:text-purple-400 font-bold">SSP: {{ $row['sub_reseller_name'] }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 uppercase">
                                {{ $row['reseller_type'] }}
                            </span>
                        </div>

                        {{-- 2x2 Financial Metrics Grid --}}
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                <span class="text-[10px] text-gray-500 uppercase font-semibold">Client Paid</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-gray-200">
                                    ৳{{ number_format($row['retail_sales'], 2) }}
                                </div>
                            </div>
                            <div class="bg-gray-50 dark:bg-white/[0.02] p-2 rounded-lg">
                                <span class="text-[10px] text-gray-500 uppercase font-semibold">Paid to Admin</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-gray-200">
                                    ৳{{ number_format($row['wholesale_to_admin'], 2) }}
                                </div>
                            </div>
                            <div class="bg-emerald-500/10 p-2 rounded-lg border border-emerald-500/20">
                                <span class="text-[10px] text-emerald-700 dark:text-emerald-400 uppercase font-bold">Reseller Profit</span>
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400">
                                    +৳{{ number_format($row['reseller_profit'], 2) }}
                                </div>
                            </div>
                            <div class="bg-primary-500/10 p-2 rounded-lg border border-primary-500/20">
                                <span class="text-[10px] text-primary-700 dark:text-primary-400 uppercase font-bold">Admin Profit</span>
                                <div class="font-mono font-black text-primary-600 dark:text-primary-400">
                                    +৳{{ number_format($row['admin_profit'], 2) }}
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Row: Calls, Pulses & Margin --}}
                        <div class="flex items-center justify-between text-xs pt-1 text-gray-500 border-t border-gray-100 dark:border-white/5">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-semibold">{{ number_format($row['calls_count']) }} calls</span>
                                <span>&bull;</span>
                                <span class="font-mono">{{ number_format($row['pulses']) }} pulses</span>
                            </div>
                            @if($rowMargin > 0)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                    {{ $rowMargin }}% Margin
                                </span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400 bg-gray-50/50 dark:bg-white/[0.01] rounded-xl border border-dashed border-gray-200 dark:border-white/10">
                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        No reseller activity found.
                    </div>
                @endforelse
            </div>

            {{-- Desktop Full Responsive Table (Visible on screens >= 768px) --}}
            <div class="hidden md:block overflow-x-auto -mx-6 -mb-6 border-t border-gray-200 dark:border-white/10">
                <table class="w-full text-left text-xs whitespace-nowrap divide-y divide-gray-200 dark:divide-white/10">
                    <thead class="bg-gray-50/80 dark:bg-white/[0.02] text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="py-3 px-4">Reseller (SP)</th>
                            <th class="py-3 px-3">Sub-Reseller (SSP)</th>
                            <th class="py-3 px-3 text-center">Role</th>
                            <th class="py-3 px-3 text-center">Calls</th>
                            <th class="py-3 px-3 text-center">Pulses</th>
                            <th class="py-3 px-3 text-right">Client Paid (৳)</th>
                            <th class="py-3 px-3 text-right">Paid to Admin (৳)</th>
                            <th class="py-3 px-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Reseller Profit (৳)</th>
                            <th class="py-3 px-3 text-right font-bold text-primary-600 dark:text-primary-400">Admin Profit (৳)</th>
                            <th class="py-3 px-4 text-center">SP Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5 font-medium">
                        @forelse($summaryRows as $row)
                            @php
                                $rowMargin = $row['retail_sales'] > 0 ? round(($row['reseller_profit'] / $row['retail_sales']) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-gray-900 dark:text-white">
                                        <a href="{{ url('/superadmin/service-providers/' . $row['reseller_id'] . '/edit') }}" class="hover:underline hover:text-primary-600">
                                            {{ $row['reseller_name'] }}
                                        </a>
                                    </div>
                                    <div class="text-[11px] text-gray-500 font-mono">
                                        {{ '@' . ($row['reseller_username'] ?: 'sp-' . $row['reseller_id']) }}
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($row['sub_reseller_name'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-500/20">
                                            {{ $row['sub_reseller_name'] }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 uppercase">
                                        {{ $row['reseller_type'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center font-mono font-semibold">
                                    {{ number_format($row['calls_count']) }}
                                </td>
                                <td class="py-3 px-3 text-center font-mono text-gray-500">
                                    {{ number_format($row['pulses']) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-gray-700 dark:text-gray-300">
                                    ৳{{ number_format($row['retail_sales'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-gray-700 dark:text-gray-300">
                                    ৳{{ number_format($row['wholesale_to_admin'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/5">
                                    +৳{{ number_format($row['reseller_profit'], 2) }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-primary-600 dark:text-primary-400 bg-primary-500/5">
                                    +৳{{ number_format($row['admin_profit'], 2) }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($rowMargin > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                            {{ $rowMargin }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                    No reseller activity found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($summaryRows) > 0)
                        <tfoot class="bg-gray-50/90 dark:bg-white/[0.04] font-bold text-[11px] uppercase tracking-wider text-gray-900 dark:text-white border-t border-gray-200 dark:border-white/10">
                            <tr>
                                <td colspan="3" class="py-3.5 px-4 text-left">
                                    Total Reseller Network Summary
                                </td>
                                <td class="py-3.5 px-3 text-center font-mono">{{ number_format($totals['calls']) }}</td>
                                <td class="py-3.5 px-3 text-center font-mono">{{ number_format($totals['pulses']) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono">৳{{ number_format($totals['retail'], 2) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono">৳{{ number_format($totals['wholesale'], 2) }}</td>
                                <td class="py-3.5 px-3 text-right font-mono text-emerald-600 dark:text-emerald-400 bg-emerald-500/10">
                                    +৳{{ number_format($totals['reseller_profit'], 2) }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-mono text-primary-600 dark:text-primary-400 bg-primary-500/10">
                                    +৳{{ number_format($totals['admin_profit'], 2) }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-emerald-600 dark:text-emerald-400">
                                    {{ $totals['margin'] }}%
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
