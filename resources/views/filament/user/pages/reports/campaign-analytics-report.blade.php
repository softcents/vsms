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

        .gpt-dashboard-card.grid-6 {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 1400px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
        }
        @media (max-width: 768px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }
        @media (max-width: 380px) {
            .gpt-dashboard-card.grid-6 {
                grid-template-columns: repeat(1, minmax(0, 1fr));
                gap: 8px;
            }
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            Campaign Performance &amp; Delivery Analytics
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            ক্যাম্পেইন ডেলিভারি, এএসআর সাকসেস রেট ও বাজেট রিপোর্ট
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
                    <select wire:model.live="campaign_type" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Types (Broadcast &amp; IVR)</option>
                        <option value="broadcast">Bulk Broadcast</option>
                        <option value="ivr">Interactive IVR</option>
                    </select>

                    <select wire:model.live="status_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Statuses</option>
                        <option value="completed">Completed</option>
                        <option value="in_progress">In Progress</option>
                        <option value="processing">Processing</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="paused">Paused</option>
                        <option value="draft">Draft</option>
                    </select>

                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search campaign title..." class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                </div>
            </div>
        </div>

        {{-- Executive KPI Cards (Softcents Style) --}}
        <div class="gpt-dashboard-card grid-6">
            {{-- Card 1: Total Campaigns --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Campaigns">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($kpis['total_campaigns']) }}</h5>
                    <p>Total Campaigns</p>
                    <div class="sub-label">Executed campaigns</div>
                </div>
            </div>

            {{-- Card 2: Total Audience Contacts --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Contacts">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($kpis['total_contacts']) }}</h5>
                    <p>Total Contacts</p>
                    <div class="sub-label">Total recipients</div>
                </div>
            </div>

            {{-- Card 3: Answered Calls --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="Connected">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600">{{ number_format($kpis['total_answered']) }}</h5>
                    <p>Connected Calls</p>
                    <div class="sub-label">Calls picked up</div>
                </div>
            </div>

            {{-- Card 4: Answer Rate ASR % --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/banner.svg" alt="ASR">
                </div>
                <div class="content-side">
                    <h5 class="{{ $kpis['asr_rate'] >= 70 ? 'text-emerald-600' : ($kpis['asr_rate'] >= 45 ? 'text-amber-500' : 'text-rose-500') }}">{{ $kpis['asr_rate'] }}%</h5>
                    <p>Average ASR</p>
                    <div class="sub-label">Delivery rate</div>
                </div>
            </div>

            {{-- Card 5: Talk-Time --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/banner.svg" alt="Duration">
                </div>
                <div class="content-side">
                    <h5>{{ $kpis['total_duration'] }}</h5>
                    <p>Talk Time</p>
                    <div class="sub-label">Audio delivered</div>
                </div>
            </div>

            {{-- Card 6: Total Spend --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #e1dfff;">
                    <img src="/assets/img/icon/credit.svg" alt="Cost">
                </div>
                <div class="content-side">
                    <h5 class="text-rose-600">৳{{ number_format($kpis['total_spend'], 2) }}</h5>
                    <p>Total Spend</p>
                    <div class="sub-label">Campaign cost</div>
                </div>
            </div>
        </div>

        {{-- Campaign Performance Table (Softcents Style) --}}
        <div class="new-card">
            <div class="card-header subscription-header flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Campaign Performance Ledger</h3>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 font-bold">
                        {{ $campaigns->total() }} total
                    </span>
                </div>
            </div>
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
                                    {{ $camp->formatted_duration ?? '-' }}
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
                                        @if(!empty($camp->calls_report_url))
                                            <a
                                                href="{{ $camp->calls_report_url }}"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 transition"
                                                title="View Call Logs"
                                            >
                                                <x-heroicon-m-phone class="w-3.5 h-3.5 text-gray-500" />
                                                <span>Calls</span>
                                            </a>
                                        @endif

                                        @if(!empty($camp->responses_url))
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
                                <div class="font-bold text-gray-700 dark:text-gray-300 truncate">{{ $camp->formatted_duration ?? '-' }}</div>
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
                            @if(!empty($camp->calls_report_url))
                                <a
                                    href="{{ $camp->calls_report_url }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-200"
                                >
                                    <x-heroicon-m-phone class="w-3.5 h-3.5 text-gray-500" />
                                    <span>Calls</span>
                                </a>
                            @endif
                            @if(!empty($camp->responses_url))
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
