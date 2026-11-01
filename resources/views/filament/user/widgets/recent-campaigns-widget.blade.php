<x-filament-widgets::widget class="fi-wi-recent-campaigns">
<div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
    {{-- Header --}}
    <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
        <div class="flex items-center gap-2 sm:gap-2.5">
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0">
                <x-heroicon-m-megaphone class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
            </div>
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white">Active & Recent Campaigns</h3>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400">Live delivery status and answer rates</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="/reports/campaigns"
                class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition"
            >
                <span>All Campaigns</span>
                <x-heroicon-m-arrow-right class="w-3.5 h-3.5" />
            </a>
        </div>
    </div>

    {{-- Content --}}
    @if($campaigns->isNotEmpty())
        {{-- Desktop Table View (md and up) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50/75 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-800">
                        <th class="py-3 px-4">Campaign Title & Type</th>
                        <th class="py-3 px-4">Caller ID</th>
                        <th class="py-3 px-4 text-center">Contacts</th>
                        <th class="py-3 px-4 text-center">Answered</th>
                        <th class="py-3 px-4">ASR Delivery Rate</th>
                        <th class="py-3 px-4 text-right">Cost (BDT)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($campaigns as $camp)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-gray-900 dark:text-white text-sm">
                                    {{ $camp->title }}
                                </div>
                                <div class="flex items-center gap-1.5 mt-1">
                                    @if($camp->type === 'broadcast')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                            <x-heroicon-m-megaphone class="w-3 h-3" />
                                            Bulk Broadcast
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                            <x-heroicon-m-phone-arrow-down-left class="w-3 h-3" />
                                            Interactive IVR
                                        </span>
                                        @if(!empty($camp->dtmf_count))
                                            <span class="text-[10px] font-medium text-purple-600 dark:text-purple-400">
                                                • {{ $camp->dtmf_count }} keys
                                            </span>
                                        @endif
                                    @endif
                                    <span class="text-[10px] text-gray-400">
                                        {{ $camp->created_at ? \Carbon\Carbon::parse($camp->created_at)->diffForHumans() : '' }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-gray-700 dark:text-gray-300">
                                {{ $camp->caller }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-bold text-gray-800 dark:text-gray-200">
                                {{ number_format($camp->total_calls) }}
                            </td>

                            <td class="py-3.5 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                {{ number_format($camp->completed_calls) }}
                            </td>

                            <td class="py-3.5 px-4 min-w-[130px]">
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

                            <td class="py-3.5 px-4 text-right font-bold text-gray-900 dark:text-white">
                                ৳{{ number_format($camp->cost, 2) }}
                            </td>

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

                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ $camp->view_url }}"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 transition"
                                    >
                                        <span>Details</span>
                                    </a>
                                    <a
                                        href="{{ $camp->report_url }}"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded text-[11px] font-medium bg-primary-50 hover:bg-primary-100 text-primary-700 dark:bg-primary-950/40 dark:hover:bg-primary-900/50 dark:text-primary-300 transition"
                                    >
                                        <span>Report</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View (sm and mobile devices) --}}
        <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($campaigns as $camp)
                <div class="p-3.5 space-y-2.5">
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
                                    {{ $camp->created_at ? \Carbon\Carbon::parse($camp->created_at)->diffForHumans() : '' }}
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

                    {{-- Stats Summary Row --}}
                    <div class="grid grid-cols-3 gap-2 p-2 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-[11px]">
                        <div>
                            <div class="text-gray-400 text-[9px] uppercase">Contacts</div>
                            <div class="font-bold text-gray-800 dark:text-gray-200">{{ number_format($camp->total_calls) }}</div>
                        </div>
                        <div>
                            <div class="text-gray-400 text-[9px] uppercase">Answered</div>
                            <div class="font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($camp->completed_calls) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-gray-400 text-[9px] uppercase">Cost (BDT)</div>
                            <div class="font-bold text-gray-900 dark:text-white">৳{{ number_format($camp->cost, 2) }}</div>
                        </div>
                    </div>

                    {{-- ASR Progress Bar --}}
                    <div>
                        <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                            <span class="text-gray-500">ASR Delivery Rate</span>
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
                            href="{{ $camp->view_url }}"
                            class="px-2.5 py-1 rounded text-[11px] font-medium bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-200"
                        >
                            Details
                        </a>
                        <a
                            href="{{ $camp->report_url }}"
                            class="px-2.5 py-1 rounded text-[11px] font-medium bg-primary-50 hover:bg-primary-100 text-primary-700 dark:bg-primary-950/40 dark:text-primary-300"
                        >
                            View Report
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-6 sm:p-8 text-center">
            <div class="max-w-sm mx-auto space-y-2.5">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto">
                    <x-heroicon-o-megaphone class="w-5 h-5 sm:w-6 sm:h-6" />
                </div>
                <div class="text-xs sm:text-sm font-bold text-gray-800 dark:text-gray-200">No campaigns launched yet</div>
                <p class="text-[11px] sm:text-xs text-gray-400">Reach hundreds or thousands of contacts instantly with Bulk Voice Broadcasts or Interactive IVRs.</p>
                <div class="flex items-center justify-center gap-2 pt-2">
                    <a
                        href="/calling/campaigns/create"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-500 transition shadow-sm"
                    >
                        <x-heroicon-m-megaphone class="w-3.5 h-3.5" />
                        <span>New Broadcast</span>
                    </a>
                    <a
                        href="/calling/ivr-campaigns/create"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-600 text-white text-xs font-semibold hover:bg-purple-500 transition shadow-sm"
                    >
                        <x-heroicon-m-phone-arrow-down-left class="w-3.5 h-3.5" />
                        <span>New IVR</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
</x-filament-widgets::widget>
