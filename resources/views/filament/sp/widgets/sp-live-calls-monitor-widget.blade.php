<div>
    @if($active_channels > 0)
        <div class="rounded-3xl border border-emerald-500/30 bg-gradient-to-r from-emerald-500/15 via-teal-500/10 to-cyan-500/10 p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                    </span>
                    <div>
                        <h4 class="font-extrabold text-sm sm:text-base text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            Live Active Channels (Client Calls in Progress)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-emerald-600 text-white">
                                {{ $active_channels }} {{ \Illuminate\Support\Str::plural('Channel', $active_channels) }} Active
                            </span>
                        </h4>
                        <p class="text-xs text-gray-500">Real-time live talking channels across your {{ $total_clients }} client accounts.</p>
                    </div>
                </div>

                <div>
                    <a href="{{ url('/sp/reports/calls?status_filter=processing') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        Open Full Live Monitor &rarr;
                    </a>
                </div>
            </div>

            {{-- Mini Live Cards Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($talking_calls as $call)
                    @php
                        $connectTime = $call->initiated_at ?? $call->created_at;
                        $elapsedSec = $connectTime ? (int) abs(now()->diffInSeconds($connectTime)) : 0;
                        $prefix = substr($call->phone_number, 0, 3);
                        $opName = match($prefix) {
                            '017', '013' => 'GP',
                            '018' => 'Robi',
                            '019', '014' => 'BL',
                            '015' => 'Teletalk',
                            '016' => 'Airtel',
                            default => 'Tel',
                        };
                    @endphp
                    <div wire:key="widget-call-{{ $call->id }}" class="p-3.5 rounded-2xl bg-white/80 dark:bg-gray-800/80 border border-emerald-500/20 shadow-xs flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-mono">
                                    {{ $opName }}
                                </span>
                                <span class="font-mono text-xs font-bold text-gray-900 dark:text-gray-100 truncate">
                                    {{ $call->phone_number }}
                                </span>
                            </div>
                            <span class="text-[11px] text-gray-500 block truncate">
                                Client: <strong class="text-gray-700 dark:text-gray-300">{{ $call->user?->name ?? 'Client' }}</strong>
                            </span>
                        </div>

                        {{-- Real-time Live Ticker --}}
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
                            class="shrink-0"
                        >
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-mono font-bold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 shadow-xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span x-text="format(sec)">{{ sprintf('%d:%02d', floor($elapsedSec / 60), $elapsedSec % 60) }}</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
