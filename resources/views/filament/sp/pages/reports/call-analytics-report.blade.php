<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Reseller Telecom Monitor & Margins
                    </h3>
                    <p class="text-xs text-gray-500">Live in-call channels, client billing, telecom destinations, and gross profit margins.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button wire:click="exportCsv" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-xs text-white shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export CSV Ledger
                    </button>
                </div>
            </div>

            {{-- Filter Row --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Time Preset</label>
                    <select wire:model.live="date_range" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="this_week">This Week</option>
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
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Select Client</label>
                    <select wire:model.live="customer_id" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                        <option value="all">All Clients ({{ count($customers ?? []) }})</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Call Status</label>
                    <select wire:model.live="status_filter" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                        <option value="all">All Statuses</option>
                        <option value="processing" class="text-amber-600 font-bold">In-Call Active</option>
                        <option value="completed" class="text-emerald-600">Answered</option>
                        <option value="failed" class="text-rose-600">Failed / No Answer</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Channel Type</label>
                    <select wire:model.live="call_type" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="all">All Channels</option>
                        <option value="marketing">Broadcast</option>
                        <option value="ivr">IVR Campaign</option>
                        <option value="quick">Quick Call</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Search Phone</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search number..." class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                </div>
            </div>
        </div>

        {{-- Active In-Call Channels Banner & Telecom Switch Summary --}}
        @php 
            $activeCount = $active_processing_count ?? 0;
            $processingCount = (int) ($summary['processing_calls'] ?? 0);
            $totalCallsCount = (int) ($summary['total_calls'] ?? 0);
        @endphp
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-emerald-500/30 p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            Active Call & Channel Monitor
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-emerald-600 text-white">
                                {{ $activeCount }} {{ \Illuminate\Support\Str::plural('Channel', $activeCount) }} Connected
                            </span>
                        </h3>
                        <p class="text-xs text-gray-500">Live active connected calls across all originating clients with real-time live duration counter.</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-emerald-500 transition-colors">
                        <input type="checkbox" wire:click="toggleConnectedOnly" @checked($status_filter === 'processing') class="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                        <span>Show only connected calls</span>
                    </label>

                    <div class="flex items-center gap-1.5 text-xs text-gray-500 font-semibold">
                        <span>Refresh:</span>
                        <select wire:model.live="poll_interval" class="text-xs rounded-lg py-1 px-2 border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 font-medium">
                            <option value="2s">2s</option>
                            <option value="3s">3s</option>
                            <option value="5s">5s</option>
                            <option value="off">Off</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Telecom Switch Node Summary Table --}}
            <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/40">
                <table class="w-full text-left text-xs font-mono">
                    <thead class="bg-gray-100/70 dark:bg-gray-800 uppercase text-[10px] text-gray-500 font-bold border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-2">Switch / Originating Node</th>
                            <th class="px-4 py-2 text-center">Calls</th>
                            <th class="px-4 py-2 text-center text-emerald-600 dark:text-emerald-400">Connected Calls</th>
                            <th class="px-4 py-2 text-center text-amber-600 dark:text-amber-400">On-processing Calls</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-xs">
                        <tr class="font-bold text-gray-900 dark:text-gray-100">
                            <td class="px-4 py-2 font-sans font-bold flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Total Calls (All Clients)
                            </td>
                            <td class="px-4 py-2 text-center font-bold">{{ $totalCallsCount }}</td>
                            <td class="px-4 py-2 text-center font-bold text-emerald-600 dark:text-emerald-400">{{ $activeCount }}</td>
                            <td class="px-4 py-2 text-center font-bold text-amber-500">{{ $processingCount }}</td>
                        </tr>
                        <tr class="text-gray-600 dark:text-gray-400 text-[11px]">
                            <td class="px-4 py-1.5 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                138.252.124.48 (Primary Switch)
                            </td>
                            <td class="px-4 py-1.5 text-center">{{ $totalCallsCount }}</td>
                            <td class="px-4 py-1.5 text-center text-emerald-600 font-semibold">{{ $activeCount }}</td>
                            <td class="px-4 py-1.5 text-center text-amber-500">{{ $processingCount }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KPI Summary Cards --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Calls</span>
                <span class="text-2xl font-mono font-extrabold text-gray-900 dark:text-gray-100 mt-2">{{ number_format($summary['total_calls'] ?? 0) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Answered: {{ $summary['completed_calls'] ?? 0 }}</span>
            </div>

            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Answer Rate (ASR)</span>
                <span class="text-2xl font-mono font-extrabold text-emerald-600 mt-2">{{ $summary['asr'] ?? 0 }}%</span>
                <span class="text-[10px] text-gray-400 mt-1">Telecom delivery</span>
            </div>

            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">In-Call Active</span>
                <span class="text-2xl font-mono font-extrabold text-amber-500 mt-2">{{ number_format($summary['processing_calls'] ?? 0) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Talking channels</span>
            </div>

            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Client Revenue</span>
                <span class="text-2xl font-mono font-extrabold text-indigo-600 mt-2">৳{{ number_format((float) ($summary['total_retail_cost'] ?? 0), 2) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Billed to clients</span>
            </div>

            <div class="p-4 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">SP Base Cost</span>
                <span class="text-2xl font-mono font-extrabold text-gray-700 dark:text-gray-300 mt-2">৳{{ number_format((float) ($summary['total_wholesale_cost'] ?? 0), 2) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Paid to Super Admin</span>
            </div>

            <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-500/10 to-teal-500/10 border border-emerald-500/30 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">Reseller Profit</span>
                <span class="text-2xl font-mono font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">৳{{ number_format((float) ($summary['total_profit'] ?? 0), 2) }}</span>
                <span class="text-[10px] text-emerald-600/80 mt-1">Gross Margin (BDT)</span>
            </div>
        </div>

        {{-- Detailed Ledger Table --}}
        <div @if($poll_interval !== 'off') wire:poll.{{ $poll_interval }} @endif class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base flex items-center gap-2">
                        @if($status_filter === 'processing')
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </span>
                            Live Telecom Monitor (Client Active Calls)
                        @else
                            Client Call Ledger & Profit Breakdown
                        @endif
                    </h4>
                    <span class="text-xs text-gray-500">Originating clients, telecom destinations, live duration ticker, and reseller margin</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="font-semibold text-gray-600 dark:text-gray-400">Refresh:</span>
                        <select wire:model.live="poll_interval" class="text-xs rounded-lg py-1 px-2 border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 font-medium">
                            <option value="2s">2s</option>
                            <option value="3s">3s</option>
                            <option value="5s">5s</option>
                            <option value="off">Off</option>
                        </select>
                    </div>

                    @if($status_filter === 'processing')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $calls->total() }} Active
                        </span>
                    @endif
                </div>
            </div>

            {{-- Desktop Table View --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800 text-[11px]">
                        <tr>
                            <th class="px-3 py-3">Sl. No.</th>
                            <th class="px-3 py-3">Originating Client</th>
                            <th class="px-3 py-3">Reseller ID</th>
                            <th class="px-3 py-3">Dialed Destination</th>
                            <th class="px-3 py-3">Caller ID In</th>
                            <th class="px-3 py-3">Caller ID Out</th>
                            <th class="px-3 py-3">Dialed Number</th>
                            <th class="px-3 py-3">Connect Time</th>
                            <th class="px-3 py-3">Dur</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3 text-right">Profit (BDT)</th>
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
                            <tr wire:key="sp-call-row-{{ $call->id }}-{{ $statusVal }}" class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors @if($isProcessing) bg-emerald-500/5 @endif font-mono">
                                <td class="px-3 py-3 font-mono font-medium text-gray-500">
                                    {{ $calls->firstItem() + $index }}
                                    <span class="text-[10px] text-gray-400 block font-normal">#{{ $call->id }}</span>
                                </td>
                                <td class="px-3 py-3 font-sans">
                                    <span class="font-bold text-gray-900 dark:text-gray-100 block">{{ $call->user?->name ?? 'Client' }}</span>
                                    <span class="text-[11px] text-gray-500 font-mono">{{ $call->user?->phone ?? '-' }}</span>
                                </td>
                                <td class="px-3 py-3 font-mono text-[11px] text-gray-500">
                                    {{ Auth::user()->phone ?? ('SP#' . Auth::id()) }}
                                </td>
                                <td class="px-3 py-3 font-sans">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold border {{ $op['color'] }}">
                                        {{ $op['name'] }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 font-mono text-gray-600 dark:text-gray-400">
                                    {{ $call->user?->phone ?? $call->caller?->caller_number ?? '-' }}
                                </td>
                                <td class="px-3 py-3 font-mono text-gray-600 dark:text-gray-400">
                                    {{ $call->caller?->caller_number ?? '-' }}
                                </td>
                                <td class="px-3 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">
                                    {{ $call->phone_number }}
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap font-mono text-[11px] text-gray-600 dark:text-gray-400">
                                    {{ $connectTime ? $connectTime->format('y-m-d H:i:s') : '-' }}
                                </td>
                                <td class="px-3 py-3">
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
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 shadow-sm">
                                                <span class="relative flex h-2 w-2">
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                                </span>
                                                <span x-text="format(sec)">{{ $this->formatSeconds($elapsedSec) }}</span>
                                                <span class="text-[9px] uppercase tracking-wider font-semibold text-emerald-600 dark:text-emerald-400">Live</span>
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
                                <td class="px-3 py-3 font-sans">
                                    @if($isProcessing)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                            </span>
                                            In-Call
                                        </span>
                                    @elseif($call->status === \App\Enums\CallStatus::Completed || $statusVal === 'completed')
                                        <span class="inline-flex items-center gap-1 text-emerald-600 font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Answered
                                        </span>
                                    @elseif($call->status === \App\Enums\CallStatus::Failed || $statusVal === 'failed')
                                        <span class="inline-flex items-center gap-1 text-rose-500 font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Failed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-gray-500 font-medium">
                                            {{ ucfirst($statusVal) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                    +৳{{ number_format((float) $margin['profit'], 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-gray-400">
                                    No client calls found matching the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                {{ $calls->links() }}
            </div>
        </div>

    </div>
</x-filament-panels::page>
