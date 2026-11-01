<x-filament-widgets::widget class="fi-wi-recent-calls">
<div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
    {{-- Header --}}
    <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
        <div class="flex items-center gap-2 sm:gap-2.5">
            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                <x-heroicon-m-phone-arrow-up-right class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
            </div>
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white">Recent Call Activity Feed</h3>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400">Live call dispatch & response stream</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="/reports/calls"
                class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition"
            >
                <span>Full Call Ledger</span>
                <x-heroicon-m-arrow-right class="w-3.5 h-3.5" />
            </a>
        </div>
    </div>

    {{-- Content --}}
    @if($calls->isNotEmpty())
        {{-- Desktop Table View (md and up) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50/75 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-800">
                        <th class="py-3 px-4">Destination</th>
                        <th class="py-3 px-4">Channel / Type</th>
                        <th class="py-3 px-4">Caller ID</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Duration</th>
                        <th class="py-3 px-4 text-center">DTMF Key</th>
                        <th class="py-3 px-4 text-right">Cost (BDT)</th>
                        <th class="py-3 px-4 text-right">Initiated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($calls as $call)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-gray-900 dark:text-white text-xs">
                                {{ $call->phone_number }}
                            </td>

                            <td class="py-3 px-4">
                                @if(!empty($call->ivr_campaign_id) || $call->type === 'ivr')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                        <x-heroicon-m-phone-arrow-down-left class="w-3 h-3" />
                                        Interactive IVR
                                    </span>
                                @elseif(!empty($call->campaign_id) || $call->type === 'marketing')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                        <x-heroicon-m-megaphone class="w-3 h-3" />
                                        Broadcast
                                    </span>
                                @elseif($call->type === 'otp')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                                        <x-heroicon-m-shield-check class="w-3 h-3" />
                                        Voice OTP
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                        <x-heroicon-m-phone class="w-3 h-3" />
                                        Quick Call
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 font-mono text-gray-600 dark:text-gray-400">
                                {{ $call->caller?->phone_number ?? 'Default' }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                @php
                                    $st = is_object($call->status) ? $call->status->value : (string) $call->status;
                                    $badge = match(strtolower($st)) {
                                        'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                        'busy' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                        'no-answer', 'no_answer' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300 border-orange-200 dark:border-orange-800',
                                        'failed' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                                        'in_progress', 'ringing', 'initiated' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                        default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border-gray-200 dark:border-gray-700',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $st)) }}
                                </span>
                            </td>

                            <td class="py-3 px-4 text-center font-mono text-gray-700 dark:text-gray-300">
                                {{ $this->formatDuration((int) ($call->duration ?? 0)) }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if(!empty($call->dtmf_digit))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-mono font-bold text-xs bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300 border border-purple-300 dark:border-purple-700">
                                        <x-heroicon-m-key class="w-3 h-3" />
                                        Key {{ $call->dtmf_digit }}
                                    </span>
                                @else
                                    <span class="text-gray-300 dark:text-gray-600">—</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-right font-bold text-gray-900 dark:text-white">
                                ৳{{ number_format((float) ($call->cost ?? 0.0), 4) }}
                            </td>

                            <td class="py-3 px-4 text-right text-gray-500 dark:text-gray-400 whitespace-nowrap text-[11px]">
                                {{ $call->created_at ? \Carbon\Carbon::parse($call->created_at)->diffForHumans() : 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View (sm and mobile devices) --}}
        <div class="block md:hidden divide-y divide-gray-100 dark:divide-gray-800">
            @foreach($calls as $call)
                <div class="p-3.5 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="font-mono font-bold text-gray-900 dark:text-white text-xs sm:text-sm">
                            {{ $call->phone_number }}
                        </div>
                        @php
                            $st = is_object($call->status) ? $call->status->value : (string) $call->status;
                            $badge = match(strtolower($st)) {
                                'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                'busy' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                'no-answer', 'no_answer' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300 border-orange-200 dark:border-orange-800',
                                'failed' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                                'in_progress', 'ringing', 'initiated' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border-gray-200 dark:border-gray-700',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-semibold border {{ $badge }}">
                            {{ ucfirst(str_replace('_', ' ', $st)) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-gray-500 flex-wrap gap-1">
                        <div class="flex items-center gap-1.5">
                            @if(!empty($call->ivr_campaign_id) || $call->type === 'ivr')
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                    IVR
                                </span>
                            @elseif(!empty($call->campaign_id) || $call->type === 'marketing')
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                    Broadcast
                                </span>
                            @else
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                    Quick Call
                                </span>
                            @endif

                            @if(!empty($call->dtmf_digit))
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300">
                                    Key {{ $call->dtmf_digit }}
                                </span>
                            @endif
                        </div>

                        <span class="text-[10px] text-gray-400">
                            {{ $call->created_at ? \Carbon\Carbon::parse($call->created_at)->diffForHumans() : 'N/A' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between pt-1 border-t border-gray-50 dark:border-gray-800/60 text-[11px]">
                        <span class="text-gray-500 font-mono">
                            Duration: <strong class="text-gray-800 dark:text-gray-200">{{ $this->formatDuration((int) ($call->duration ?? 0)) }}</strong>
                        </span>
                        <span class="font-bold text-gray-900 dark:text-white">
                            ৳{{ number_format((float) ($call->cost ?? 0.0), 4) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-6 sm:p-8 text-center">
            <div class="max-w-sm mx-auto space-y-2">
                <div class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto text-gray-400">
                    <x-heroicon-o-phone class="w-5 h-5" />
                </div>
                <div class="text-xs font-semibold text-gray-700 dark:text-gray-300">No calls dialed yet</div>
                <p class="text-[11px] text-gray-400">Make your first single call or start a broadcast campaign.</p>
                <div class="pt-1">
                    <a
                        href="/calling/calls/create"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-primary-600 text-white text-xs font-semibold hover:bg-primary-500 transition"
                    >
                        <x-heroicon-m-phone class="w-3.5 h-3.5" />
                        <span>Quick Call</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
</x-filament-widgets::widget>
