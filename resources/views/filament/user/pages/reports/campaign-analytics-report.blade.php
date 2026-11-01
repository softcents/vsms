<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Header Card --}}
        <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-heroicon-m-funnel class="w-5 h-5 text-primary-500" />
                        <span>Campaign Filters & Date Range</span>
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Viewing performance for: <span class="font-medium text-primary-600 dark:text-primary-400">{{ $dateLabel }}</span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <x-filament::button
                        wire:click="exportCsv"
                        color="success"
                        icon="heroicon-m-arrow-down-tray"
                        size="sm"
                    >
                        Export CSV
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 pt-2">
                {{-- Date Range Preset --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Timeframe</label>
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

                {{-- Campaign Type --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Campaign Type</label>
                    <select
                        wire:model.live="campaign_type"
                        class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500"
                    >
                        <option value="all">All Types (Broadcast & IVR)</option>
                        <option value="broadcast">Bulk Broadcast</option>
                        <option value="ivr">Interactive IVR</option>
                    </select>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select
                        wire:model.live="status_filter"
                        class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500"
                    >
                        <option value="all">All Statuses</option>
                        <option value="completed">Completed</option>
                        <option value="in_progress">In Progress</option>
                        <option value="processing">Processing</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="paused">Paused</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Search Campaign Title</label>
                    <div class="relative">
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Type campaign title..."
                            class="w-full text-xs rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:border-primary-500 focus:ring-primary-500 pl-8"
                        />
                        <x-heroicon-m-magnifying-glass class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" />
                    </div>
                </div>
            </div>

            @if($date_range === 'custom')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-gray-100 dark:border-gray-800">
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
                </div>
            @endif
        </div>

        {{-- Executive KPI Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-4">
            {{-- Card 1: Total Campaigns --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Campaigns</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <x-heroicon-m-megaphone class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-gray-900 dark:text-white">{{ number_format($kpis['total_campaigns']) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Executed campaigns</div>
                </div>
            </div>

            {{-- Card 2: Total Audience Contacts --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Contacts</span>
                    <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                        <x-heroicon-m-users class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-gray-900 dark:text-white">{{ number_format($kpis['total_contacts']) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Total recipients</div>
                </div>
            </div>

            {{-- Card 3: Answered Calls --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Connected</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <x-heroicon-m-phone-arrow-up-right class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ number_format($kpis['total_answered']) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Calls picked up</div>
                </div>
            </div>

            {{-- Card 4: Answer Rate ASR % --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Average ASR</span>
                    <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                        <x-heroicon-m-chart-pie class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black {{ $kpis['asr_rate'] >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($kpis['asr_rate'] >= 45 ? 'text-amber-500' : 'text-rose-500') }}">
                        {{ $kpis['asr_rate'] }}%
                    </div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Answer Seizure Rate</div>
                </div>
            </div>

            {{-- Card 5: Talk-Time --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Talk Time</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <x-heroicon-m-clock class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-gray-900 dark:text-white">{{ $kpis['total_duration'] }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Total audio delivered</div>
                </div>
            </div>

            {{-- Card 6: Total Spend --}}
            <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Spend</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <x-heroicon-m-banknotes class="w-4 h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-2xl font-black text-rose-600 dark:text-rose-400">৳{{ number_format($kpis['total_spend'], 2) }}</div>
                    <div class="text-[11px] text-gray-400 mt-0.5">Campaign cost (BDT)</div>
                </div>
            </div>
        </div>

        {{-- Campaign Performance Table --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <x-heroicon-m-table-cells class="w-5 h-5 text-gray-400" />
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Campaign Performance Ledger</h3>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-medium">
                        {{ $campaigns->total() }} total
                    </span>
                </div>
            </div>

            {{-- Desktop Table View (md and up) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50/75 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-800">
                            <th class="py-3 px-4">Campaign Title & Type</th>
                            <th class="py-3 px-4">Caller ID / Audio</th>
                            <th class="py-3 px-4 text-center">Contacts</th>
                            <th class="py-3 px-4 text-center">Answered</th>
                            <th class="py-3 px-4">ASR % Progress</th>
                            <th class="py-3 px-4 text-center">Talk Time</th>
                            <th class="py-3 px-4 text-right">Cost (BDT)</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4">Created</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($campaigns as $camp)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40 transition-colors">
                                {{-- Title & Type --}}
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-gray-900 dark:text-white text-sm">
                                        {{ $camp->title }}
                                    </div>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        @if($camp->type === 'broadcast')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                                <x-heroicon-m-megaphone class="w-3 h-3" />
                                                Broadcast
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                                <x-heroicon-m-phone-arrow-down-left class="w-3 h-3" />
                                                Interactive IVR
                                            </span>
                                            @if(!empty($camp->dtmf_count))
                                                <span class="text-[10px] font-medium text-purple-600 dark:text-purple-400">
                                                    ({{ $camp->dtmf_count }} responses)
                                                </span>
                                            @endif
                                        @endif
                                        <span class="text-[10px] text-gray-400">#{{ $camp->id }}</span>
                                    </div>
                                </td>

                                {{-- Caller ID / Audio --}}
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-gray-800 dark:text-gray-200 font-mono">
                                        {{ $camp->caller }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400 truncate max-w-[140px]" title="{{ $camp->audio }}">
                                        {{ $camp->audio }}
                                    </div>
                                </td>

                                {{-- Total Contacts --}}
                                <td class="py-3.5 px-4 text-center font-bold text-gray-800 dark:text-gray-200">
                                    {{ number_format($camp->total_calls) }}
                                </td>

                                {{-- Answered --}}
                                <td class="py-3.5 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ number_format($camp->completed_calls) }}
                                </td>

                                {{-- ASR % with visual bar --}}
                                <td class="py-3.5 px-4 min-w-[140px]">
                                    <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                        <span class="{{ $camp->asr_rate >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($camp->asr_rate >= 45 ? 'text-amber-500' : 'text-rose-500') }}">
                                            {{ $camp->asr_rate }}%
                                        </span>
                                        <span class="text-gray-400 text-[10px]">{{ $camp->completed_calls }}/{{ $camp->total_calls }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                        <div
                                            class="h-full rounded-full {{ $camp->asr_rate >= 70 ? 'bg-emerald-500' : ($camp->asr_rate >= 45 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                            style="width: {{ min(100, $camp->asr_rate) }}%"
                                        ></div>
                                    </div>
                                </td>

                                {{-- Talk Time --}}
                                <td class="py-3.5 px-4 text-center font-medium text-gray-700 dark:text-gray-300">
                                    {{ $camp->formatted_duration }}
                                </td>

                                {{-- Cost --}}
                                <td class="py-3.5 px-4 text-right font-bold text-gray-900 dark:text-white">
                                    ৳{{ number_format($camp->cost, 2) }}
                                </td>

                                {{-- Status --}}
                                <td class="py-3.5 px-4 text-center">
                                    @php
                                        $s = strtolower((string)$camp->status);
                                        $statusClass = match($s) {
                                            'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                            'in_progress', 'running', 'processing' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                            'scheduled' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-purple-200 dark:border-purple-800',
                                            'paused' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                            default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border-gray-200 dark:border-gray-700',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $statusClass }}">
                                        {{ ucfirst($s) }}
                                    </span>
                                </td>

                                {{-- Created At --}}
                                <td class="py-3.5 px-4 text-gray-500 dark:text-gray-400 whitespace-nowrap text-[11px]">
                                    <div>{{ $camp->created_at ? \Carbon\Carbon::parse($camp->created_at)->format('d M Y') : 'N/A' }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $camp->created_at ? \Carbon\Carbon::parse($camp->created_at)->format('h:i A') : '' }}</div>
                                </td>

                                {{-- Actions --}}
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ $camp->calls_report_url }}"
                                            class="inline-flex items-center gap-1 px-2 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 transition"
                                            title="View Call Logs"
                                        >
                                            <x-heroicon-m-phone class="w-3.5 h-3.5 text-gray-500" />
                                            <span>Calls</span>
                                        </a>

                                        @if($camp->responses_url)
                                            <a
                                                href="{{ $camp->responses_url }}"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded text-[11px] font-medium bg-purple-50 hover:bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:hover:bg-purple-900/50 dark:text-purple-300 transition"
                                                title="View Keypad Responses"
                                            >
                                                <x-heroicon-m-key class="w-3.5 h-3.5" />
                                                <span>Responses</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto text-gray-400">
                                            <x-heroicon-o-megaphone class="w-6 h-6" />
                                        </div>
                                        <div class="text-sm font-semibold text-gray-700 dark:text-gray-300">No campaigns found</div>
                                        <p class="text-xs text-gray-400">No broadcast or IVR campaigns match the selected date range and filter criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards View (< md) --}}
            <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($campaigns as $camp)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h4 class="font-bold text-gray-900 dark:text-white text-xs sm:text-sm truncate">
                                    {{ $camp->title }}
                                </h4>
                                <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                    @if($camp->type === 'broadcast')
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                            Broadcast
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                            IVR
                                        </span>
                                    @endif
                                    <span class="text-[10px] text-gray-400">
                                        {{ $camp->created_at ? \Carbon\Carbon::parse($camp->created_at)->format('d M Y') : 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            @php
                                $s = strtolower((string)$camp->status);
                                $statusClass = match($s) {
                                    'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                    'in_progress', 'running', 'processing' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                    'scheduled' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-purple-200 dark:border-purple-800',
                                    'paused' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                    default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border-gray-200 dark:border-gray-700',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-semibold border {{ $statusClass }} flex-shrink-0">
                                {{ ucfirst($s) }}
                            </span>
                        </div>

                        {{-- Stats Row --}}
                        <div class="grid grid-cols-4 gap-2 p-2 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-[10px]">
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Contacts</div>
                                <div class="font-bold text-gray-800 dark:text-gray-200">{{ number_format($camp->total_calls) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Answered</div>
                                <div class="font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($camp->completed_calls) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-400 uppercase text-[9px]">Talk Time</div>
                                <div class="font-bold text-gray-700 dark:text-gray-300 truncate">{{ $camp->formatted_duration }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-gray-400 uppercase text-[9px]">Cost</div>
                                <div class="font-bold text-gray-900 dark:text-white">৳{{ number_format($camp->cost, 2) }}</div>
                            </div>
                        </div>

                        {{-- ASR Bar --}}
                        <div>
                            <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                                <span class="text-gray-500">ASR Answer Rate</span>
                                <span class="{{ $camp->asr_rate >= 70 ? 'text-emerald-600 dark:text-emerald-400' : ($camp->asr_rate >= 45 ? 'text-amber-500' : 'text-rose-500') }}">
                                    {{ $camp->asr_rate }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                <div
                                    class="h-full rounded-full {{ $camp->asr_rate >= 70 ? 'bg-emerald-500' : ($camp->asr_rate >= 45 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                    style="width: {{ min(100, $camp->asr_rate) }}%"
                                ></div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a
                                href="{{ $camp->calls_report_url }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-200"
                            >
                                <x-heroicon-m-phone class="w-3.5 h-3.5 text-gray-500" />
                                <span>Calls</span>
                            </a>
                            @if($camp->responses_url)
                                <a
                                    href="{{ $camp->responses_url }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[11px] font-medium bg-purple-50 hover:bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300"
                                >
                                    <x-heroicon-m-key class="w-3.5 h-3.5" />
                                    <span>Responses</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-gray-400">No campaigns found</div>
                @endforelse
            </div>

            @if($campaigns->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                    {{ $campaigns->links() }}
                </div>
            @endif
        </div>

    </div>
</x-filament-panels::page>
