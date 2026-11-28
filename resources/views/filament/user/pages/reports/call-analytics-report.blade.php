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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Voice SMS Call Analytics &amp; CDR Log
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            রিয়েল-টাইম লাইভ কল মনিটরিং, ডেলিভারি স্ট্যাটাস ও ভয়েস পালস খরচ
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

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 w-full lg:w-auto">
                    <select wire:model.live="call_type" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Channels</option>
                        <option value="marketing">Bulk Broadcast</option>
                        <option value="ivr">Interactive IVR</option>
                        <option value="quick">Quick Call</option>
                        <option value="otp">OTP Call</option>
                    </select>

                    <select wire:model.live="status_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500 font-semibold" style="height: 30px;">
                        <option value="all">All Statuses</option>
                        <option value="processing">In-Call Active</option>
                        <option value="completed">Answered</option>
                        <option value="failed">Failed / Busy / No-Answer</option>
                    </select>

                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search number..." class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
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
                            <button wire:click="$set('status_filter', 'processing')" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all">
                                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                View Only In-Call Active &rarr;
                            </button>
                        @else
                            <button wire:click="$set('status_filter', 'all')" type="button" class="text-xs text-gray-500 hover:text-gray-700 underline">
                                Show All Statuses
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Executive KPI Metrics Cards (Softcents Style) --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            {{-- 1. Total Dispatched --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Calls">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($summary["total_calls"] ?? 0) }}</h5>
                    <p>Total Dispatched</p>
                    <div class="sub-label">Voice SMS dialed</div>
                </div>
            </div>

            {{-- 2. Answer Rate (ASR) --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="ASR">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600">{{ $summary["asr"] ?? 0 }}%</h5>
                    <p>Answer Rate (ASR)</p>
                    <div class="sub-label">{{ number_format($summary["completed_calls"] ?? 0) }} answered</div>
                </div>
            </div>

            {{-- 3. In-Call Active --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Active">
                </div>
                <div class="content-side">
                    <h5 class="text-amber-500">{{ number_format($summary["processing_calls"] ?? 0) }}</h5>
                    <p>In-Call Active</p>
                    <div class="sub-label">Talking on channels</div>
                </div>
            </div>

            {{-- 4. Total Duration --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/banner.svg" alt="Duration">
                </div>
                <div class="content-side">
                    <h5>{{ $summary["total_duration_formatted"] ?? "0s" }}</h5>
                    <p>Total Duration</p>
                    <div class="sub-label">Avg: {{ $summary["avg_duration"] ?? 0 }}s / call</div>
                </div>
            </div>

            {{-- 5. Total Cost --}}
            <div class="couter-box col-span-2 sm:col-span-1">
                <div class="icons" style="background-color: #e1dfff;">
                    <img src="/assets/img/icon/credit.svg" alt="Cost">
                </div>
                <div class="content-side">
                    <h5 class="text-indigo-600">৳{{ number_format((float) ($summary["total_cost"] ?? 0), 2) }}</h5>
                    <p>Total Ledger Cost</p>
                    <div class="sub-label">Avg: ৳{{ number_format((float) ($summary["cost_per_call"] ?? 0), 3) }} / call</div>
                </div>
            </div>
        </div>

        {{-- Detailed Call Ledger Table --}}
        <div @if($poll_interval !== "off") wire:poll.{{ $poll_interval }} @endif class="new-card">
            <div class="card-header subscription-header flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
