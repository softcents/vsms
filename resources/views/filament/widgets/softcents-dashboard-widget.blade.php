<div class="space-y-4 sm:space-y-5" x-data="softcentsDashboard({
    chartLabels: {{ json_encode($chartLabels) }},
    chartData: {{ json_encode($chartData) }},
    chartTitle: '{{ $chartTitle }}',
    overviewSuccess: {{ (int) $overviewSuccess }},
    overviewFailed: {{ (int) $overviewFailed }}
})" x-init="initCharts()">

    <style>
        /* Exact styles from sms.softcents.com + Pixel-perfect Mobile & PC Responsiveness */
        .dashboard-filter-bar {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 2px 10px 0px rgba(195, 208, 228, 0.25);
            border: 1px solid #eef2f6;
            padding: 10px 16px;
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

        /* Filter Presets Group (Scrollable on small mobile screens) */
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

        /* Responsive Counter Grid */
        .gpt-dashboard-card.grid-5 {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1400px) {
            .gpt-dashboard-card.grid-5 {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 12px;
            }
        }
        @media (max-width: 1100px) {
            .gpt-dashboard-card.grid-5 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
        }
        @media (max-width: 768px) {
            .gpt-dashboard-card.grid-5 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }
        @media (max-width: 360px) {
            .gpt-dashboard-card.grid-5 {
                grid-template-columns: repeat(1, minmax(0, 1fr));
                gap: 8px;
            }
        }

        /* Counter Boxes */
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
        @media (max-width: 480px) {
            .couter-box h5 {
                font-size: 14px;
                line-height: 19px;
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

        /* Chart & Card Styles */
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
        .messages-header {
            background-color: #fff8ec;
        }
        .dark .messages-header {
            background-color: #1e293b;
        }
    </style>

    {{-- 1. Date-wise Filter Bar (Mobile & PC Responsive) --}}
    <div class="dashboard-filter-bar">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            {{-- Left Title & Active Date Badge --}}
            <div class="flex items-center gap-2 flex-wrap justify-between sm:justify-start">
                <span class="font-bold text-gray-800 dark:text-gray-200 text-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"/></svg>
                    Filter Data:
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-950 dark:text-blue-300 dark:border-blue-800">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $filterLabel }}
                </span>
            </div>

            {{-- Right Filter Controls --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-wrap">
                {{-- Preset Buttons (Scrollable on small mobile) --}}
                <div class="filter-btn-group-wrapper">
                    <div class="filter-btn-group shadow-xs">
                        <button type="button" wire:click="setFilter('today')" class="filter-btn {{ $filter === 'today' ? 'active' : '' }}">Today</button>
                        <button type="button" wire:click="setFilter('yesterday')" class="filter-btn {{ $filter === 'yesterday' ? 'active' : '' }}">Yesterday</button>
                        <button type="button" wire:click="setFilter('last_7_days')" class="filter-btn {{ $filter === 'last_7_days' ? 'active' : '' }}">7 Days</button>
                        <button type="button" wire:click="setFilter('this_month')" class="filter-btn {{ $filter === 'this_month' ? 'active' : '' }}">This Month</button>
                        <button type="button" wire:click="setFilter('all_time')" class="filter-btn {{ $filter === 'all_time' ? 'active' : '' }}">All Time</button>
                    </div>
                </div>

                {{-- Custom Date Inputs --}}
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <input type="date" wire:model="startDate" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                    <span class="text-gray-400 text-xs font-bold">-</span>
                    <input type="date" wire:model="endDate" class="flex-1 sm:flex-initial px-2 py-1 text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500" style="height: 30px; min-width: 110px;">
                    <button type="button" wire:click="applyCustomDate" class="px-3 py-1 text-xs rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold transition-all shadow-xs flex items-center justify-center flex-shrink-0" style="height: 30px;" title="Apply Date Range">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. 10 Metric Counter Boxes (Grid-5 on PC, 2-Col on Mobile) --}}
    <div class="gpt-dashboard-card grid-5">
        {{-- 1. Balance --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #edd9ff;">
                <img src="/assets/images/icons/currencies.svg" alt="Balance">
            </div>
            <div class="content-side">
                <h5>৳{{ number_format((float) $balance, 2) }}</h5>
                <p>Your Balance</p>
            </div>
        </div>

        {{-- 2. Tariff Rate --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #e1dfff;">
                <img src="/assets/img/icon/crown-king.svg" alt="Tariff">
            </div>
            <div class="content-side">
                <h5>৳{{ number_format((float) $pulseRate, 2) }} / {{ $pulseDuration }}s</h5>
                <p>Voice Call Tariff</p>
            </div>
        </div>

        {{-- 3. Recharge Amount --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #ffe9de;">
                <img src="/assets/img/icon/banner.svg" alt="Recharge">
            </div>
            <div class="content-side">
                <h5>৳{{ number_format((float) $rechargeAmount, 2) }}</h5>
                <p>Recharge Amount</p>
            </div>
        </div>

        {{-- 4. Total Voice SMS --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #cbffeb;">
                <img src="/assets/img/icon/subscription.svg" alt="Total">
            </div>
            <div class="content-side">
                <h5>{{ number_format($totalCalls) }}</h5>
                <p>Total Voice SMS</p>
            </div>
        </div>

        {{-- 5. Pending Calls --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #ddecff;">
                <img src="/assets/img/icon/support-faq.svg" alt="Pending">
            </div>
            <div class="content-side">
                <h5>{{ number_format($pendingCalls) }}</h5>
                <p>Pending Calls</p>
            </div>
        </div>

        {{-- 6. Success / Answered --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #fde7fc;">
                <img src="/assets/img/icon/suggestions.svg" alt="Success">
            </div>
            <div class="content-side">
                <h5>{{ number_format($successCalls) }}</h5>
                <p>Success Calls</p>
            </div>
        </div>

        {{-- 7. Failed / Busy --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #ddecff;">
                <img src="/assets/img/icon/reward.svg" alt="Failed">
            </div>
            <div class="content-side">
                <h5>{{ number_format($failedCalls) }}</h5>
                <p>Failed Calls</p>
            </div>
        </div>

        {{-- 8. Total Groups --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #cbffeb;">
                <img src="/assets/img/icon/user1.png" alt="Groups">
            </div>
            <div class="content-side">
                <h5>{{ number_format($groupsCount) }}</h5>
                <p>Total Groups</p>
            </div>
        </div>

        {{-- 9. Total Contacts --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #edd9ff;">
                <img src="/assets/img/icon/user1.png" alt="Contacts">
            </div>
            <div class="content-side">
                <h5>{{ number_format($contactsCount) }}</h5>
                <p>Total Contacts</p>
            </div>
        </div>

        {{-- 10. Audio Clips --}}
        <div class="couter-box">
            <div class="icons" style="background-color: #ffe9de;">
                <img src="/assets/img/icon/suggestions.svg" alt="Audios">
            </div>
            <div class="content-side">
                <h5>{{ number_format($audiosCount) }}</h5>
                <p>Audio Voice Clips</p>
            </div>
        </div>
    </div>

    {{-- 3. Charts & Analytics Row (Col 8 & Col 4 on PC, Stacked on Mobile) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
        {{-- Left: Call history statistics (Col 8) --}}
        <div class="lg:col-span-8 new-card">
            <div class="card-header subscription-header flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Call history statistics</h4>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                        {{ $filterLabel }}
                    </span>
                </div>
                <div class="relative ml-auto sm:ml-0">
                    <select wire:change="updateYear($event.target.value)" class="text-xs font-semibold py-1 px-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 focus:outline-none cursor-pointer">
                        @for ($i = date('Y'); $i >= 2022; $i--)
                            <option value="{{ $i }}" @selected($i == ($selectedYear ?: date('Y')))>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="p-3 sm:p-4" wire:ignore>
                <div class="w-full relative" style="height: 250px; max-height: 280px;">
                    <canvas id="monthly-statistics"></canvas>
                </div>
            </div>
        </div>

        {{-- Right: Voice SMS Overview (Col 4) --}}
        <div class="lg:col-span-4 new-card flex flex-col">
            <div class="card-header overview-header flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 mb-0">Voice SMS Report</h4>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                        {{ $filterLabel }}
                    </span>
                </div>
            </div>
            <div class="p-4 flex-1 flex items-center justify-center" wire:ignore>
                <div class="relative flex items-center justify-center w-full" style="max-width: 240px; height: 230px;">
                    <canvas id="ShareProfit"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Recent Messages Table (Exact Softcents Software Design + Sent Time) --}}
    <div class="new-card">
        <div class="card-header messages-header flex items-center justify-between gap-2 border-b border-amber-100 dark:border-gray-800">
            <div class="flex items-center gap-2 flex-wrap">
                <h4 class="font-bold text-sm sm:text-base text-gray-900 dark:text-gray-100 mb-0">Recent Messages</h4>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-900 shadow-2xs">
                    {{ $filterLabel }}
                </span>
            </div>
            <a href="{{ \App\Filament\User\Resources\Calling\Calls\CallResource::getUrl('index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-500 whitespace-nowrap">
                View All &rarr;
            </a>
        </div>
        <div class="p-3 sm:p-4 overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
            <table class="w-full text-left text-xs border border-gray-200 dark:border-gray-800 border-collapse">
                <thead class="bg-[#f8f9fa] dark:bg-gray-800/80 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="py-3 px-3 sm:px-4 text-center border-r border-gray-200 dark:border-gray-700 w-12">SL.</th>
                        <th class="py-3 px-3 sm:px-4 border-r border-gray-200 dark:border-gray-700">Senderid ID</th>
                        <th class="py-3 px-3 sm:px-4 border-r border-gray-200 dark:border-gray-700">Number</th>
                        <th class="py-3 px-3 sm:px-4 text-center border-r border-gray-200 dark:border-gray-700">Source</th>
                        <th class="py-3 px-3 sm:px-4 border-r border-gray-200 dark:border-gray-700">Contents</th>
                        <th class="py-3 px-3 sm:px-4 border-r border-gray-200 dark:border-gray-700">Created At</th>
                        <th class="py-3 px-3 sm:px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-900">
                    @forelse($recentCalls as $index => $call)
                        @php
                            $statusVal = $call->status instanceof \App\Enums\CallStatus ? $call->status->value : (string) $call->status;
                            $senderId = $call->caller?->caller_number ?? '8809639189627';
                            $contentTitle = $call->content ?? $call->audio?->title ?? 'Voice SMS';
                            $interfaceVal = $call->interface instanceof \App\Enums\CallInterface ? $call->interface->value : (string) $call->interface;
                        @endphp
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                            <td class="py-3 px-3 sm:px-4 text-center font-mono font-medium text-gray-600 dark:text-gray-400 border-r border-gray-200 dark:border-gray-800">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-3 sm:px-4 font-mono text-gray-700 dark:text-gray-300 border-r border-gray-200 dark:border-gray-800">
                                {{ $senderId }}
                            </td>
                            <td class="py-3 px-3 sm:px-4 font-mono font-bold text-gray-900 dark:text-gray-100 border-r border-gray-200 dark:border-gray-800">
                                {{ $call->phone_number }}
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-center border-r border-gray-200 dark:border-gray-800">
                                @if($interfaceVal === 'api' || $call->type === 'otp')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[11px] font-bold bg-[#00c5dc] text-white shadow-2xs">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                        API
                                    </span>
                                @elseif($call->campaign_id)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-purple-600 text-white shadow-2xs">
                                        CAMPAIGN
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-blue-500 text-white shadow-2xs">
                                        WEB
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 sm:px-4 max-w-[240px] truncate border-r border-gray-200 dark:border-gray-800" title="{{ $contentTitle }}">
                                <div class="font-medium text-gray-900 dark:text-gray-100 truncate">{{ $contentTitle }}</div>
                                <div class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $call->duration ? (int)$call->duration . 's' : '0s' }} | ৳{{ number_format((float) $call->cost, 2) }}</div>
                            </td>
                            <td class="py-3 px-3 sm:px-4 border-r border-gray-200 dark:border-gray-800 whitespace-nowrap">
                                <div class="font-medium text-gray-900 dark:text-gray-100 text-xs">{{ $call->created_at->format('d M, Y') }}</div>
                                <div class="text-[11px] font-mono font-bold text-blue-600 dark:text-blue-400 flex items-center gap-1 mt-0.5" title="Sent Time (পাঠানোর সময়)">
                                    <svg class="w-3 h-3 flex-shrink-0 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ $call->created_at->format('h:i:s A') }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-center">
                                @if($statusVal === 'completed')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-bold bg-[#198754] text-white shadow-2xs">
                                        Success
                                    </span>
                                @elseif(in_array($statusVal, ['processing', 'initiated'], true))
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-bold bg-blue-500 text-white shadow-2xs">
                                        In-Call
                                    </span>
                                @elseif($statusVal === 'pending')
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-bold bg-amber-500 text-white shadow-2xs">
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-bold bg-rose-600 text-white shadow-2xs">
                                        Failed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400 font-medium">
                                No messages or voice calls found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="/assets/js/chart.min.js"></script>
<script>
    function softcentsDashboard(initialData) {
        return {
            lineChart: null,
            doughnutChart: null,
            initCharts() {
                const start = () => {
                    this.renderLineChart(initialData.chartLabels, initialData.chartData, initialData.chartTitle);
                    this.renderDoughnutChart(initialData.overviewSuccess, initialData.overviewFailed);
                };
                if (typeof window.Chart !== 'undefined') {
                    start();
                } else {
                    const timer = setInterval(() => {
                        if (typeof window.Chart !== 'undefined') {
                            clearInterval(timer);
                            start();
                        }
                    }, 50);
                }

                window.addEventListener('dashboard-updated', (event) => {
                    const data = event.detail.data || event.detail;
                    if (data && data.chart_labels) {
                        this.renderLineChart(data.chart_labels, data.chart_data, data.chart_title);
                    }
                });

                // Auto-adjust charts on screen resize (Mobile <-> Desktop)
                window.addEventListener('resize', () => {
                    if (this.lineChart) this.lineChart.resize();
                    if (this.doughnutChart) this.doughnutChart.resize();
                });
            },
            renderLineChart(labels, data, title) {
                const canvas = document.getElementById('monthly-statistics');
                if (!canvas) return;

                if (this.lineChart) {
                    this.lineChart.destroy();
                }

                const ctx = canvas.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 240);
                gradient.addColorStop(0, 'rgba(72, 118, 255, 0.45)');
                gradient.addColorStop(1, 'rgba(72, 118, 255, 0.0)');

                const isMobile = window.innerWidth < 640;

                this.lineChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: title || 'Calls Dialed',
                            backgroundColor: gradient,
                            fill: true,
                            borderWidth: isMobile ? 2 : 2.5,
                            borderColor: '#4876FF',
                            pointBackgroundColor: '#4876FF',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: isMobile ? 2.5 : 3.5,
                            tension: 0.35,
                            data: data,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    font: { size: isMobile ? 10 : 12, weight: 'bold' }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    font: { size: isMobile ? 9 : 11 },
                                    autoSkip: true,
                                    maxTicksLimit: isMobile ? 6 : 12,
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: { size: isMobile ? 9 : 11 }
                                }
                            }
                        }
                    }
                });
            },
            renderDoughnutChart(success, failed) {
                const canvas = document.getElementById('ShareProfit');
                if (!canvas) return;

                if (this.doughnutChart) {
                    this.doughnutChart.destroy();
                }

                const ctx = canvas.getContext('2d');
                const isMobile = window.innerWidth < 640;

                this.doughnutChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Delivered: ' + success, 'Failed / Busy: ' + failed],
                        datasets: [{
                            data: [success || (failed === 0 ? 1 : 0), failed],
                            backgroundColor: ['#2CE78D', '#4876FF'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    font: { size: isMobile ? 10 : 11, weight: '600' },
                                    padding: isMobile ? 8 : 12,
                                    boxWidth: 8
                                }
                            }
                        }
                    }
                });
            }
        };
    }
</script>
