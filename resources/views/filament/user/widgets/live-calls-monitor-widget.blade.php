<x-filament-widgets::widget class="fi-wi-live-calls-monitor">
    <div
        wire:poll.5s
        class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-xs overflow-hidden"
    >
        {{-- Header Bar --}}
        <div class="px-3.5 sm:px-5 py-3 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-gray-50/60 dark:bg-gray-800/30">
            <div class="flex items-center gap-2.5">
                <div class="relative flex h-2.5 w-2.5 flex-shrink-0">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $live_active > 0 ? 'bg-rose-400' : 'bg-emerald-400' }} opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 {{ $live_active > 0 ? 'bg-rose-500' : 'bg-emerald-500' }}"></span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white">
                        Live Call Traffic & Queue Monitor
                    </h3>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2.5 py-0.5 rounded-full {{ $live_active > 0 ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' }}">
                        {{ $live_active > 0 ? $live_active . ' Active Lines' : 'Channels Idle / Ready' }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-[11px] font-medium">
                    <x-heroicon-m-arrow-path class="w-3 h-3 text-primary-500 animate-spin" style="animation-duration: 3s;" />
                    <span>Auto-updates every 5s</span>
                </span>
            </div>
        </div>

        {{-- 5 Status Metric Cards (Compact) --}}
        <div class="p-3 sm:p-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3">
            {{-- Card 1: Live Active Calls --}}
            <a
                href="/reports/calls?status_filter=processing"
                class="p-3 sm:p-3.5 rounded-xl border transition group {{ $live_active > 0 ? 'bg-rose-50/80 border-rose-200 dark:bg-rose-950/30 dark:border-rose-900/50' : 'bg-gray-50/70 border-gray-200 dark:bg-gray-800/40 dark:border-gray-800' }} hover:shadow-xs"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] sm:text-xs font-bold truncate {{ $live_active > 0 ? 'text-rose-700 dark:text-rose-300' : 'text-gray-700 dark:text-gray-300' }}">
                        Live Active
                    </span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex-shrink-0 {{ $live_active > 0 ? 'bg-rose-500 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }} flex items-center justify-center">
                        <x-heroicon-m-phone-arrow-up-right class="w-3.5 h-3.5 sm:w-4 sm:h-4 {{ $live_active > 0 ? 'animate-bounce' : '' }}" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl sm:text-2xl font-black {{ $live_active > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-900 dark:text-white' }}">
                        {{ number_format($live_active) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">Currently on line</div>
                </div>
            </a>

            {{-- Card 2: Connected Calls --}}
            <a
                href="/reports/calls?status_filter=completed"
                class="p-3 sm:p-3.5 rounded-xl border bg-emerald-50/80 border-emerald-200 dark:bg-emerald-950/30 dark:border-emerald-900/50 hover:shadow-xs transition group"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] sm:text-xs font-bold text-emerald-800 dark:text-emerald-300 truncate">
                        Connected
                    </span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex-shrink-0 bg-emerald-500 text-white flex items-center justify-center">
                        <x-heroicon-m-check-badge class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl sm:text-2xl font-black text-emerald-600 dark:text-emerald-400">
                        {{ number_format($connected) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">Answered calls</div>
                </div>
            </a>

            {{-- Card 3: Processing --}}
            <a
                href="/reports/calls?status_filter=processing"
                class="p-3 sm:p-3.5 rounded-xl border bg-blue-50/80 border-blue-200 dark:bg-blue-950/30 dark:border-blue-900/50 hover:shadow-xs transition group"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] sm:text-xs font-bold text-blue-800 dark:text-blue-300 truncate">
                        Processing
                    </span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex-shrink-0 bg-blue-500 text-white flex items-center justify-center">
                        <x-heroicon-m-arrow-path class="w-3.5 h-3.5 sm:w-4 sm:h-4 {{ $processing > 0 ? 'animate-spin' : '' }}" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl sm:text-2xl font-black text-blue-600 dark:text-blue-400">
                        {{ number_format($processing) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">Channel dialing</div>
                </div>
            </a>

            {{-- Card 4: Pending Queue --}}
            <a
                href="/reports/calls?status_filter=pending"
                class="p-3 sm:p-3.5 rounded-xl border bg-amber-50/80 border-amber-200 dark:bg-amber-950/30 dark:border-amber-900/50 hover:shadow-xs transition group"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] sm:text-xs font-bold text-amber-800 dark:text-amber-300 truncate">
                        Pending
                    </span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex-shrink-0 bg-amber-500 text-white flex items-center justify-center">
                        <x-heroicon-m-clock class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl sm:text-2xl font-black text-amber-600 dark:text-amber-400">
                        {{ number_format($pending) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">In dispatch queue</div>
                </div>
            </a>

            {{-- Card 5: Scheduled --}}
            <a
                href="/reports/campaigns?status_filter=scheduled"
                class="col-span-2 sm:col-span-1 lg:col-span-1 p-3 sm:p-3.5 rounded-xl border bg-purple-50/80 border-purple-200 dark:bg-purple-950/30 dark:border-purple-900/50 hover:shadow-xs transition group"
            >
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] sm:text-xs font-bold text-purple-800 dark:text-purple-300 truncate">
                        Scheduled
                    </span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex-shrink-0 bg-purple-500 text-white flex items-center justify-center">
                        <x-heroicon-m-calendar-days class="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl sm:text-2xl font-black text-purple-600 dark:text-purple-400">
                        {{ number_format($scheduled) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">Future broadcasts</div>
                </div>
            </a>
        </div>

        {{-- Live Ongoing Calls Section (if any live active calls) --}}
        @if($live_active > 0 && $active_calls->isNotEmpty())
            <div class="px-3.5 sm:px-5 pb-3.5 sm:pb-5 pt-1">
                <div class="p-3 sm:p-3.5 rounded-xl bg-rose-50/60 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold text-rose-800 dark:text-rose-300">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                            Active Channels ({{ $active_calls->count() }})
                        </span>
                        <a href="/reports/calls?status_filter=processing" class="text-[11px] underline hover:text-rose-900 font-bold">View All Active &rarr;</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($active_calls as $ac)
                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-white dark:bg-gray-800 border border-rose-100 dark:border-rose-900/40 text-xs">
                                <div>
                                    <div class="font-mono font-bold text-gray-900 dark:text-white text-xs sm:text-sm">{{ $ac->phone_number }}</div>
                                    <div class="text-[10px] text-gray-400">CLI: {{ $ac->caller?->caller_number ?? '09617777121' }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-900/60 dark:text-rose-300">
                                    <x-heroicon-m-arrow-path class="w-3 h-3 animate-spin" />
                                    Live
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
