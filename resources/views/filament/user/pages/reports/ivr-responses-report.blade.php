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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-gray-100 leading-tight">
                            IVR Keypad Responses &amp; Feedback Analytics
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            অর্ডার কনফার্মেশন, ফিডব্যাক সার্ভে রেটিং এবং ডিটিএমএফ অ্যাকশন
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
                    <select wire:model.live="ivr_campaign_id" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All IVR Campaigns ({{ count($campaigns ?? []) }})</option>
                        @foreach($campaigns as $id => $title)
                            <option value="{{ $id }}">{{ $title }}</option>
                        @endforeach
                    </select>

                    <select wire:model.live="key_filter" class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                        <option value="all">All Response Types</option>
                        <option value="responded">Key Pressed (Any Key)</option>
                        <option value="1">Key 1 (Confirmed)</option>
                        <option value="2">Key 2 (Cancelled)</option>
                        <option value="none">No Key Pressed</option>
                    </select>

                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search number..." class="text-xs rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 py-1 px-2 focus:ring-1 focus:ring-blue-500" style="height: 30px;">
                </div>
            </div>
        </div>

        {{-- Executive KPI Metrics Cards (Softcents Style) --}}
        @php $summary = $summary ?? []; @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            {{-- 1. Total IVR Dispatched --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/subscription.svg" alt="Dispatched">
                </div>
                <div class="content-side">
                    <h5>{{ number_format($summary['total_calls'] ?? 0) }}</h5>
                    <p>Total Dispatched</p>
                    <div class="sub-label">{{ number_format($summary['answered_calls'] ?? 0) }} Answered</div>
                </div>
            </div>

            {{-- 2. Keypad Response Rate --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #edd9ff;">
                    <img src="/assets/img/icon/crown-king.svg" alt="Response">
                </div>
                <div class="content-side">
                    <h5 class="text-indigo-600">{{ $summary['response_rate'] ?? 0 }}%</h5>
                    <p>Response Rate</p>
                    <div class="sub-label">{{ number_format($summary['total_responses'] ?? 0) }} pressed keys</div>
                </div>
            </div>

            {{-- 3. Confirmed (Key 1) --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #cbffeb;">
                    <img src="/assets/img/icon/support-faq.svg" alt="Confirmed">
                </div>
                <div class="content-side">
                    <h5 class="text-emerald-600">{{ number_format($summary['key_1_count'] ?? 0) }}</h5>
                    <p>Confirmed (Key 1)</p>
                    <div class="sub-label">{{ $summary['key_1_rate'] ?? 0 }}% of answers</div>
                </div>
            </div>

            {{-- 4. Cancelled (Key 2) --}}
            <div class="couter-box">
                <div class="icons" style="background-color: #ffe9de;">
                    <img src="/assets/img/icon/credit.svg" alt="Cancelled">
                </div>
                <div class="content-side">
                    <h5 class="text-rose-500">{{ number_format($summary['key_2_count'] ?? 0) }}</h5>
                    <p>Cancelled (Key 2)</p>
                    <div class="sub-label">{{ $summary['key_2_rate'] ?? 0 }}% of answers</div>
                </div>
            </div>

            {{-- 5. Webhook Deliveries --}}
            <div class="couter-box col-span-2 sm:col-span-1">
                <div class="icons" style="background-color: #ddecff;">
                    <img src="/assets/img/icon/banner.svg" alt="Webhooks">
                </div>
                <div class="content-side">
                    <h5 class="text-teal-600">{{ number_format($summary['webhooks_delivered'] ?? 0) }}</h5>
                    <p>Webhooks Pushed</p>
                    <div class="sub-label">CRM callbacks</div>
                </div>
            </div>
        </div>

        {{-- Dynamic DTMF Key Breakdown Progress Bar --}}
        @php $breakdown = $breakdown ?? []; @endphp
        @if(!empty($breakdown))
            <div class="new-card p-5">
                <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm mb-3">Keypad Distribution Breakdown</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach($breakdown as $item)
                        <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 space-y-2">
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

        {{-- Detailed Respondent Logs Table (Softcents Style) --}}
        <div class="new-card">
            <div class="card-header subscription-header flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm">Customer Response Logs</h4>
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
