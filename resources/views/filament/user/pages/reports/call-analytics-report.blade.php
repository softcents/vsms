<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Filter Header Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter Call Analytics
                    </h3>
                    <p class="text-xs text-gray-500">Filter your call logs and metrics across any custom date range, status, or channel.</p>
                </div>

                {{-- Action Export --}}
                <div class="flex items-center gap-3">
                    <button wire:click="exportCsv" type="button" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-xs text-white shadow-sm transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Export CSV Report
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

                @if($date_range === "custom")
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
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Call Channel / Type</label>
                    <select wire:model.live="call_type" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                        <option value="all">All Channels</option>
                        <option value="marketing">Bulk Broadcast</option>
                        <option value="ivr">Interactive IVR</option>
                        <option value="quick">Quick Call</option>
                        <option value="otp">OTP Call</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Call Status</label>
                    <select wire:model.live="status_filter" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                        <option value="all">All Statuses</option>
                        <option value="processing" class="text-amber-600 font-bold">In-Call (Processing / Active)</option>
                        <option value="completed" class="text-emerald-600">Answered / Completed</option>
                        <option value="failed" class="text-rose-600">Failed / Busy / No-Answer</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Search Phone</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search destination number..." class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100">
                </div>
            </div>
        </div>

        {{-- Live Active Channels Banner --}}
        @php
            $activeCount = $active_processing_count ?? 0;
        @endphp
        @if($status_filter === "processing" || $activeCount > 0)
            <div class="rounded-2xl bg-gradient-to-r from-emerald-500/10 via-teal-500/10 to-blue-500/10 border border-emerald-500/30 p-4 sm:p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="relative flex h-3.5 w-3.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                        </span>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                Active In-Call Channels
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-emerald-600 text-white">
                                    {{ $activeCount }} {{ \Illuminate\Support\Str::plural("Channel", $activeCount) }} Connected
                                </span>
                            </h3>
                            <p class="text-xs text-gray-500">Real-time live call monitoring with active destination operator, connect time, and live talk duration</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($status_filter !== "processing")
                            <button wire:click="$set(\x27status_filter\x27, \x27processing\x27)" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all">
                                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                View Only In-Call Active &rarr;
                            </button>
                        @else
                            <button wire:click="$set(\x27status_filter\x27, \x27all\x27)" type="button" class="text-xs text-gray-500 hover:text-gray-700 underline">
                                Show All Statuses
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Executive KPI Metrics Cards --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-4">
            {{-- Total Calls --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Total Dispatched</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/60 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 font-mono">{{ number_format($summary["total_calls"] ?? 0) }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Placed in selected range</span>
            </div>

            {{-- Answered Rate (ASR) --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Answer Rate (ASR)</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 flex items-center justify-center text-emerald-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600 font-mono">{{ $summary["asr"] ?? 0 }}%</span>
                    <span class="text-xs text-gray-400">({{ number_format($summary["completed_calls"] ?? 0) }} answered)</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Overall telecom success</span>
            </div>

            {{-- In-Call Active --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">In-Call Active</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/60 flex items-center justify-center text-amber-600">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-amber-500 font-mono">{{ number_format($summary["processing_calls"] ?? 0) }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Currently talking on channels</span>
            </div>

            {{-- Total Duration --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Total Billable Time</span>
                    <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-950/60 flex items-center justify-center text-purple-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 font-mono">{{ $summary["total_duration_formatted"] ?? "0s" }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Avg {{ $summary["avg_duration"] ?? 0 }}s per answered call</span>
            </div>

            {{-- Total Cost --}}
            <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between text-gray-500">
                    <span class="text-xs uppercase tracking-wider font-bold">Total Ledger Cost</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 flex items-center justify-center text-indigo-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-3xl font-extrabold text-indigo-600 font-mono">৳{{ number_format((float) ($summary["total_cost"] ?? 0), 2) }}</span>
                </div>
                <span class="text-[11px] text-gray-500 mt-2">Avg ৳{{ number_format((float) ($summary["cost_per_call"] ?? 0), 3) }} / call</span>
            </div>
        </div>

        {{-- Detailed Call Ledger Table --}}
        <div @if($poll_interval !== "off") wire:poll.{{ $poll_interval }} @endif class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-base flex items-center gap-2">
                        @if($status_filter === "processing")
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </span>
                            Active Call Monitor (In-Flight Live Channels)
                        @else
                            Detailed Call-by-Call Ledger
                        @endif
                    </h4>
                    <span class="text-xs text-gray-500">
                        @if($status_filter === "processing")
                            Live connected channels, destination operators, connect timestamps, and live real-time talk duration
                        @else
                            Granular call attempts with telecom destinations, durations, DTMF responses, and billing
                        @endif
                    </span>
                </div>

                {{-- Live Auto-Refresh Control --}}
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1.5 text-xs text-gray-500">
                        <span class="font-semibold text-gray-600 dark:text-gray-400">Refresh Interval:</span>
                        <select wire:model.live="poll_interval" class="text-xs rounded-lg py-1 px-2 border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 font-medium">
                            <option value="2s">2s</option>
                            <option value="3s">3s</option>
                            <option value="5s">5s</option>
                            <option value="10s">10s</option>
                            <option value="off">Off</option>
                        </select>
                    </div>

                    @if($status_filter === "processing")
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ $calls->total() }} Active {{ \Illuminate\Support\Str::plural("Call", $calls->total()) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Desktop Table View (md and up) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3">Sl. No.</th>
                            <th class="px-4 py-3">Connect Time</th>
                            <th class="px-4 py-3">Dialed Destination</th>
                            <th class="px-4 py-3">Dialed Number</th>
                            <th class="px-4 py-3">Caller ID Out</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Dur (Duration)</th>
                            <th class="px-4 py-3">DTMF</th>
                            <th class="px-4 py-3 text-right">Cost (BDT)</th>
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
                            @endphp
                            <tr wire:key="call-row-{{ $call->id }}-{{ $statusVal }}" class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors @if($isProcessing) bg-emerald-500/5 @endif">
                                <td class="px-4 py-3 font-mono font-medium text-gray-500">
                                    {{ $calls->firstItem() + $index }}
                                    <span class="text-[10px] text-gray-400 block font-normal">#{{ $call->id }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-mono text-[11px] text-gray-600 dark:text-gray-400">
                                    {{ $connectTime ? $connectTime->format("d-m-y H:i:s") : "-" }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold border {{ $op['color'] }}">
                                        {{ $op['name'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono font-bold text-gray-900 dark:text-gray-100">
                                    {{ $call->phone_number }}
                                </td>
                                <td class="px-4 py-3 font-mono text-gray-600 dark:text-gray-400">
                                    {{ $call->caller?->caller_number ?? "-" }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($call->type === \App\Enums\CallType::IVR || $call->ivr_campaign_id)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                            IVR
                                        </span>
                                    @elseif($call->campaign_id)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-800">
                                            Broadcast
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                                            Quick
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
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
                                <td class="px-4 py-3">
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
                                <td class="px-4 py-3">
                                    @if($call->dtmf_digit)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                                            Key {{ $call->dtmf_digit }}: {{ $call->dtmf_label ?? "Pressed" }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-semibold">
                                    ৳ {{ number_format((float) $call->cost, 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-400">
                                    @if($status_filter === 'processing')
                                        <div class="flex flex-col items-center justify-center py-4 text-center">
                                            <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                            <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">No active calls in-flight at this moment</span>
                                            <span class="text-xs text-gray-400 mt-0.5">When calls are dialed and answered, they will appear here with real-time live duration.</span>
                                            <button wire:click="$set('status_filter', 'all')" type="button" class="mt-3 px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 transition-colors">
                                                Show All Call History
                                            </button>
                                        </div>
                                    @else
                                        No calls found matching the selected filters.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards View (< md) --}}
            <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
                @forelse($calls as $index => $call)
                    @php
                        $statusVal = $call->status instanceof \App\Enums\CallStatus ? $call->status->value : (string) $call->status;
                        $isProcessing = in_array($statusVal, ['processing', 'initiated'], true);
                        $op = $this->getDestinationOperator($call->phone_number);
                        $connectTime = $call->initiated_at ?? $call->created_at;
                        $elapsedSec = $connectTime ? (int) abs(now()->diffInSeconds($connectTime)) : 0;
                    @endphp
                    <div wire:key="call-card-{{ $call->id }}-{{ $statusVal }}" class="p-3.5 space-y-2 @if($isProcessing) bg-emerald-500/5 @endif">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-gray-900 dark:text-white text-xs sm:text-sm">
                                    {{ $call->phone_number }}
                                </span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $op['color'] }}">
                                    {{ $op['name'] }}
                                </span>
                            </div>

                            @if($isProcessing)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 border border-emerald-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                    In-Call
                                </span>
                            @elseif($call->status === \App\Enums\CallStatus::Completed || $statusVal === 'completed')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Answered
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                    Failed
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-gray-500 flex-wrap gap-1">
                            <div class="flex items-center gap-1.5">
                                <span class="font-mono text-[10px] text-gray-400">#{{ $call->id }}</span>
                                <span class="text-[10px] text-gray-500 font-mono">CID: {{ $call->caller?->caller_number ?? "-" }}</span>
                            </div>

                            <span class="text-[10px] text-gray-400 font-mono">
                                {{ $connectTime ? $connectTime->format("d-m-y H:i:s") : "-" }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 border-t border-gray-50 dark:border-gray-800/60 text-[11px]">
                            <div class="flex items-center gap-1.5">
                                <span class="text-gray-500">Duration:</span>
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
                                        class="inline-flex"
                                    >
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 font-mono font-bold text-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                            <span x-text="format(sec)">{{ $this->formatSeconds($elapsedSec) }}</span>
                                            <span class="text-[9px] uppercase font-semibold text-emerald-600 dark:text-emerald-400">Live</span>
                                        </span>
                                    </div>
                                @elseif($call->status === \App\Enums\CallStatus::Completed || $statusVal === 'completed')
                                    <strong class="font-mono text-gray-900 dark:text-gray-100">
                                        {{ $this->formatSeconds((float) $call->duration) }}
                                        <span class="text-[10px] text-gray-400 font-normal">({{ (int) $call->duration }}s)</span>
                                    </strong>
                                @else
                                    <span class="text-gray-400 font-mono">-</span>
                                @endif
                            </div>

                            <span class="font-bold text-gray-900 dark:text-white font-mono">
                                ৳{{ number_format((float) $call->cost, 4) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-gray-400">
                        @if($status_filter === 'processing')
                            No active calls in-flight at this moment.
                        @else
                            No calls found
                        @endif
                    </div>
                @endforelse
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                {{ $calls->links() }}
            </div>
        </div>

    </div>
</x-filament-panels::page>
