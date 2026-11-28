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
    </style>

    <div class="space-y-4 sm:space-y-5">

        {{-- 1. Softcents Filter Bar --}}
        <div class="dashboard-filter-bar">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Daily Telecom CDR &amp; Billing Reconciliation
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            দৈনিক ভয়েস পালস খরচ, বিলিং হিসাব এবং অডিট রিপোর্ট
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

                <div>
                    <button wire:click="resetFilters" type="button" class="text-xs text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 underline">
                        Reset Filters
                    </button>
                </div>
            </div>
        </div>

        {{-- Executive Billing KPI Cards (Softcents Style) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            {{-- Card 1: Total Telecom Cost --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/credit.svg" alt="Cost">
                </div>
                <div class="content-side">
                    <h5 class="text-rose-600">৳{{ number_format($kpis['total_spend'], 2) }}</h5>
                    <p>Total Telecom Spend</p>
                    <div class="sub-label">Billed in selected period</div>
                </div>
            </div>

            {{-- Card 2: Total Pulses Billed --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Pulses">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($kpis['total_pulses']) }}</h5>
                    <p>Billable Pulses</p>
                    <div class="sub-label">Airtime pulses consumed</div>
                </div>
            </div>

            {{-- Card 3: Connected Calls & ASR --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="Connected">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600">{{ number_format($kpis['total_completed']) }}</h5>
                    <p>Connected Calls</p>
                    <div class="sub-label">{{ $kpis['overall_asr'] }}% ASR (of {{ number_format($kpis['total_attempts']) }})</div>
                </div>
            </div>

            {{-- Card 4: Avg Cost per Completed Call --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Avg Cost">
                </div>
                <div class="content-side">
                    <h5>৳{{ number_format($kpis['avg_cost_per_completed'], 4) }}</h5>
                    <p>Avg Cost / Answered</p>
                    <div class="sub-label">Duration: {{ $kpis['total_duration'] }}</div>
                </div>
            </div>
        </div>

        {{-- Daily Usage Table (Softcents Style) --}}
        <div class="new-card">
            <div class="card-header subscription-header flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Day-by-Day Usage &amp; Billing Breakdown</h3>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 font-bold">
                        {{ $records->total() }} active days
                    </span>
                </div>
            </div>

            {{-- Desktop Table View (md and up) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50/75 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-800">
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4 text-center">Dialed Attempts</th>
                            <th class="py-3 px-4 text-center">Connected</th>
                            <th class="py-3 px-4 text-center">Failed / Unanswered</th>
                            <th class="py-3 px-4">ASR % Delivery</th>
                            <th class="py-3 px-4 text-center">Talk Time</th>
                            <th class="py-3 px-4 text-center">Pulses</th>
                            <th class="py-3 px-4 text-center">Avg Duration</th>
                            <th class="py-3 px-4 text-right">Avg Cost / Call</th>
                            <th class="py-3 px-4 text-right">Total Cost (BDT)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($records as $rec)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40 transition-colors">
                                {{-- Date --}}
                                <td class="py-3.5 px-4 font-bold text-gray-900 dark:text-white whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($rec->call_date)->format('d M Y') }}
                                    <span class="text-[10px] text-gray-400 font-normal ml-1">({{ \Carbon\Carbon::parse($rec->call_date)->format('D') }})</span>
                                </td>

                                {{-- Attempts --}}
                                <td class="py-3.5 px-4 text-center font-bold text-gray-800 dark:text-gray-200">
                                    {{ number_format($rec->total_attempts) }}
                                </td>

                                {{-- Connected --}}
                                <td class="py-3.5 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ number_format($rec->completed_calls) }}
                                </td>

                                {{-- Failed --}}
                                <td class="py-3.5 px-4 text-center font-medium text-rose-500 dark:text-rose-400">
                                    {{ number_format($rec->failed_calls) }}
                                </td>

                                {{-- ASR Progress Bar --}}
                                <td class="py-3.5 px-4 min-w-[130px]">
                                    <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                        <span class="{{ $rec->asr_rate >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($rec->asr_rate >= 45 ? 'text-amber-500' : 'text-rose-500') }}">
                                            {{ $rec->asr_rate }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                        <div
                                            class="h-full rounded-full {{ $rec->asr_rate >= 70 ? 'bg-emerald-500' : ($rec->asr_rate >= 45 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                            style="width: {{ min(100, $rec->asr_rate) }}%"
                                        ></div>
                                    </div>
                                </td>

                                {{-- Talk Time --}}
                                <td class="py-3.5 px-4 text-center font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                    {{ $rec->formatted_duration }}
                                </td>

                                {{-- Pulses --}}
                                <td class="py-3.5 px-4 text-center font-bold text-blue-600 dark:text-blue-400">
                                    {{ number_format($rec->total_pulses) }}
                                </td>

                                {{-- Avg Duration --}}
                                <td class="py-3.5 px-4 text-center text-gray-600 dark:text-gray-400">
                                    {{ $rec->avg_duration }}s
                                </td>

                                {{-- Avg Cost --}}
                                <td class="py-3.5 px-4 text-right font-mono text-gray-700 dark:text-gray-300">
                                    ৳{{ number_format($rec->avg_cost, 4) }}
                                </td>

                                {{-- Total Cost --}}
                                <td class="py-3.5 px-4 text-right font-bold text-gray-900 dark:text-white whitespace-nowrap">
                                    ৳{{ number_format($rec->total_cost, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto text-gray-400">
                                            <x-heroicon-o-receipt-refund class="w-6 h-6" />
                                        </div>
                                        <div class="text-sm font-semibold text-gray-700 dark:text-gray-300">No usage records found</div>
                                        <p class="text-xs text-gray-400">No calls were billed in the selected timeframe.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards View (< md) --}}
            <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($records as $rec)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-bold text-gray-900 dark:text-white text-xs sm:text-sm">
                                {{ \Carbon\Carbon::parse($rec->call_date)->format('d M Y') }}
                                <span class="text-[10px] text-gray-400 font-normal ml-1">({{ \Carbon\Carbon::parse($rec->call_date)->format('D') }})</span>
                            </div>
                            <div class="text-right font-black text-gray-900 dark:text-white text-sm">
                                ৳{{ number_format($rec->total_cost, 2) }}
                            </div>
                        </div>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-4 gap-2 p-2 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-[10px]">
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Attempts</div>
                                <div class="font-bold text-gray-800 dark:text-gray-200">{{ number_format($rec->total_attempts) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Connected</div>
                                <div class="font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($rec->completed_calls) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Talk Time</div>
                                <div class="font-bold text-gray-700 dark:text-gray-300 truncate">{{ $rec->formatted_duration }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-gray-400 uppercase text-[9px]">Pulses</div>
                                <div class="font-bold text-blue-600 dark:text-blue-400">{{ number_format($rec->total_pulses) }}</div>
                            </div>
                        </div>

                        {{-- ASR Bar --}}
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                                <span class="text-gray-500">ASR Success Rate</span>
                                <span class="{{ $rec->asr_rate >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($rec->asr_rate >= 45 ? 'text-amber-500' : 'text-rose-500') }}">
                                    {{ $rec->asr_rate }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                <div
                                    class="h-full rounded-full {{ $rec->asr_rate >= 70 ? 'bg-emerald-500' : ($rec->asr_rate >= 45 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                    style="width: {{ min(100, $rec->asr_rate) }}%"
                                ></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[10px] text-gray-400 pt-0.5">
                            <span>Avg Duration: {{ $rec->avg_duration }}s</span>
                            <span>Avg Cost/Call: ৳{{ number_format($rec->avg_cost, 4) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-gray-400">No usage records found</div>
                @endforelse
            </div>

            @if($records->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                    {{ $records->links() }}
                </div>
            @endif
        </div>

    </div>
</x-filament-panels::page>
