<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Header Card --}}
        <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-heroicon-m-calendar-days class="w-5 h-5 text-primary-500" />
                        <span>Daily Telecom CDR & Billing Period</span>
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Audit period: <span class="font-medium text-primary-600 dark:text-primary-400">{{ $dateLabel }}</span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <x-filament::button
                        wire:click="exportCsv"
                        color="success"
                        icon="heroicon-m-arrow-down-tray"
                        size="sm"
                    >
                        Export Daily CSV
                    </x-filament::button>

                    <x-filament::button
                        wire:click="resetFilters"
                        color="gray"
                        icon="heroicon-m-arrow-path"
                        size="sm"
                        outlined
                    >
                        Reset
                    </x-filament::button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Timeframe Preset</label>
                    <select
                        wire:model.live="date_range"
                        class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500"
                    >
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
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">From Date</label>
                        <input
                            type="date"
                            wire:model.live="from_date"
                            class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">To Date</label>
                        <input
                            type="date"
                            wire:model.live="to_date"
                            class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500"
                        />
                    </div>
                @endif
            </div>
        </div>

        {{-- Executive Billing KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
            {{-- Card 1: Total Telecom Cost --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Telecom Spend</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <x-heroicon-m-banknotes class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-rose-600 dark:text-rose-400">৳{{ number_format($kpis['total_spend'], 2) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Billed in selected period</div>
                </div>
            </div>

            {{-- Card 2: Total Pulses Billed --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Billable Pulses</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <x-heroicon-m-clock class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-gray-900 dark:text-white">{{ number_format($kpis['total_pulses']) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Airtime pulses consumed</div>
                </div>
            </div>

            {{-- Card 3: Completed Calls & ASR --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Connected Calls</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <x-heroicon-m-phone-arrow-up-right class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ number_format($kpis['total_completed']) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">{{ $kpis['overall_asr'] }}% overall ASR (of {{ number_format($kpis['total_attempts']) }})</div>
                </div>
            </div>

            {{-- Card 4: Avg Cost per Completed Call --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Avg Cost / Answered</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <x-heroicon-m-calculator class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-gray-900 dark:text-white">৳{{ number_format($kpis['avg_cost_per_completed'], 4) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Total duration: {{ $kpis['total_duration'] }}</div>
                </div>
            </div>
        </div>

        {{-- Daily Usage Table --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <x-heroicon-m-table-cells class="w-5 h-5 text-gray-400" />
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Day-by-Day Usage & Billing Breakdown</h3>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-medium">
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
