<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Header Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        IVR & Keypad Response Filter
                    </h3>
                    <p class="text-xs text-gray-500">Track customer order confirmation, feedback survey ratings, and DTMF keypress actions.</p>
                </div>

                {{-- Action Export --}}
                <div class="flex items-center gap-3">
                    <button wire:click="exportCsv" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-xs text-white shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export Responses CSV
                    </button>
                </div>
            </div>

            {{-- Filter Inputs Row --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">IVR Campaign</label>
                    <select wire:model.live="ivr_campaign_id" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="all">All IVR Campaigns</option>
                        @foreach($campaigns as $id => $title)
                            <option value="{{ $id }}">{{ $title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Time Preset</label>
                    <select wire:model.live="date_range" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="this_week">This Week</option>
                        <option value="last_7_days">Last 7 Days</option>
                        <option value="this_month">This Month</option>
                        <option value="last_month">Last Month</option>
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
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Response Filter</label>
                    <select wire:model.live="key_filter" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="all">All Calls</option>
                        <option value="responded">Key Pressed (Any Key)</option>
                        <option value="1">Key 1 (Confirmed)</option>
                        <option value="2">Key 2 (Cancelled)</option>
                        <option value="none">No Key Pressed (Ignored)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Search Phone</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search customer number..." class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                </div>
            </div>
        </div>

        {{-- Executive KPI Metrics Cards --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            {{-- Total IVR Dispatched --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Total Dispatched</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/60 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 font-mono">{{ number_format($summary['total_calls']) }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">{{ number_format($summary['answered_calls']) }} Answered ({{ $summary['total_calls'] > 0 ? round(($summary['answered_calls'] / $summary['total_calls']) * 100, 1) : 0 }}%)</span>
            </div>

            {{-- Keypad Response Rate --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Response Rate</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 flex items-center justify-center text-indigo-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-indigo-600 dark:text-indigo-400 font-mono">{{ $summary['response_rate'] }}%</span>
                </div>
                <span class="text-[11px] text-indigo-600 mt-2 font-medium">{{ number_format($summary['total_responses']) }} customers pressed a key</span>
            </div>

            {{-- Key 1 (Confirmed) --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold text-emerald-600">Confirmed (Key 1)</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 flex items-center justify-center text-emerald-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 font-mono">{{ number_format($summary['key_1_count']) }}</span>
                </div>
                <span class="text-[11px] text-emerald-600 mt-2 font-medium">{{ $summary['key_1_rate'] }}% of responses</span>
            </div>

            {{-- Key 2 (Cancelled) --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold text-rose-500">Cancelled (Key 2)</span>
                    <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/60 flex items-center justify-center text-rose-500">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-rose-500 font-mono">{{ number_format($summary['key_2_count']) }}</span>
                </div>
                <span class="text-[11px] text-rose-500 mt-2 font-medium">{{ $summary['key_2_rate'] }}% of responses</span>
            </div>

            {{-- Webhook Deliveries --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Webhooks Pushed</span>
                    <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-950/60 flex items-center justify-center text-teal-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-teal-600 dark:text-teal-400 font-mono">{{ number_format($summary['webhooks_delivered']) }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Real-time CRM callbacks sent</span>
            </div>
        </div>

        {{-- Dynamic DTMF Key Breakdown Progress Bar --}}
        @php $breakdown = $breakdown ?? []; @endphp
        @if(!empty($breakdown))
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm">Keypad Distribution Breakdown</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($breakdown as $item)
                        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-gray-900 dark:text-gray-100 flex items-center gap-1.5">
                                    <span class="w-5 h-5 rounded bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 font-mono text-xs flex items-center justify-center font-bold">
                                        {{ $item['digit'] }}
                                    </span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="font-mono text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ $item['percentage'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full overflow-hidden">
                                <div class="bg-indigo-600 h-2 rounded-full transition-all" style="width: {{ $item['percentage'] }}%;"></div>
                            </div>
                            <span class="text-[11px] text-gray-500 block">{{ number_format($item['count']) }} customers</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Detailed Respondent Logs Table --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base">Customer Response Logs</h4>
                    <span class="text-xs text-gray-500">Live feed of caller keypresses and webhook delivery outcomes</span>
                </div>
            </div>

            {{-- Desktop Table View (md and up) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3">Call ID</th>
                            <th class="px-4 py-3">Date & Time</th>
                            <th class="px-4 py-3">Campaign</th>
                            <th class="px-4 py-3">Customer Phone</th>
                            <th class="px-4 py-3">Key Pressed</th>
                            <th class="px-4 py-3">Action Label</th>
                            <th class="px-4 py-3">Duration</th>
                            <th class="px-4 py-3">Webhook Delivery</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                        @forelse($calls as $call)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                <td class="px-4 py-3 font-mono font-medium text-gray-500">#{{ $call->id }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-500">
                                    {{ $call->created_at?->format('d M Y, h:i A') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100">
                                    {{ $call->ivrCampaign?->title ?? 'IVR Call' }}
                                </td>
                                <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">
                                    {{ $call->phone_number }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($call->dtmf_digit)
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-xs font-black bg-indigo-600 text-white font-mono shadow-sm">
                                            {{ $call->dtmf_digit }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic">No Key</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold">
                                    @if($call->dtmf_label)
                                        @if(str_contains(strtolower($call->dtmf_label), 'confirm'))
                                            <span class="text-emerald-600 font-bold flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                {{ $call->dtmf_label }}
                                            </span>
                                        @elseif(str_contains(strtolower($call->dtmf_label), 'cancel'))
                                            <span class="text-rose-500 font-bold flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                {{ $call->dtmf_label }}
                                            </span>
                                        @else
                                            <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $call->dtmf_label }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono">
                                    {{ (int) $call->duration > 0 ? ((int)$call->duration . 's') : '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($call->webhook_sent_at)
                                        @if($call->webhook_response_code >= 200 && $call->webhook_response_code < 300)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                HTTP {{ $call->webhook_response_code }} OK
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-500">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                HTTP {{ $call->webhook_response_code ?: 'ERR' }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 text-[11px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                                    No IVR responses found matching the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards View (< md) --}}
            <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($calls as $call)
                    <div class="p-3.5 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-mono font-bold text-gray-900 dark:text-white text-xs sm:text-sm">
                                {{ $call->phone_number }}
                            </div>
                            @if(!empty($call->dtmf_digit))
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300 border border-purple-300 dark:border-purple-700">
                                    <x-heroicon-m-key class="w-3 h-3" />
                                    Key {{ $call->dtmf_digit }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[9px] bg-gray-100 text-gray-500">No Key</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-gray-500">
                            <span>{{ $call->ivrCampaign?->title ?? 'IVR Campaign' }}</span>
                            <span class="text-[10px] text-gray-400">
                                {{ $call->created_at?->format('d M, h:i A') ?? '-' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 border-t border-gray-50 dark:border-gray-800/60 text-[11px]">
                            <span class="text-gray-500 font-mono">
                                Duration: <strong class="text-gray-800 dark:text-gray-200">{{ (int)$call->duration }}s</strong>
                            </span>
                            @if($call->webhook_response_code)
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded {{ $call->webhook_response_code >= 200 && $call->webhook_response_code < 300 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    Webhook: {{ $call->webhook_response_code }}
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-gray-400">No IVR respondent calls found</div>
                @endforelse
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                {{ $calls->links() }}
            </div>
        </div>

    </div>
</x-filament-panels::page>
