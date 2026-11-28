<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Hero Header --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-indigo-700 to-cyan-700 p-6 sm:p-8 text-white shadow-xl">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/20 backdrop-blur-md text-cyan-200 border border-white/20">
                        <svg class="w-4 h-4 text-cyan-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                        Smart Telecom Utility
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Telecom Number Scrubber & Cost Estimator
                    </h2>
                    <p class="text-sm sm:text-base text-blue-100 font-medium">
                        Paste raw phone numbers below. The system will automatically categorize GP, Robi, Banglalink, Teletalk, and Airtel numbers, filter out duplicates and invalid entries, and estimate your campaign cost.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/20 flex flex-col justify-center items-center text-center min-w-[200px]">
                    <span class="text-xs uppercase font-bold tracking-wider text-cyan-200">Your Wallet Balance</span>
                    <span class="text-3xl font-mono font-black text-amber-300 my-1">
                        ৳{{ number_format((float) (auth()->user()->balance ?? 0), 2) }}
                    </span>
                    <span class="text-[11px] text-white/80">Available for calls</span>
                </div>
            </div>

            {{-- Decorative circles --}}
            <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-black/10 blur-2xl pointer-events-none"></div>
        </div>

        {{-- Input & Parameters Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Left: Raw Input Textarea (8 cols) --}}
            <div class="lg:col-span-8 space-y-4">
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                            Paste Raw Phone Numbers (Bulk Input)
                        </label>
                        @if(!empty($raw_input))
                            <button wire:click="clearScrubber" type="button" class="text-xs text-rose-500 hover:text-rose-600 font-bold underline">
                                Clear All
                            </button>
                        @endif
                    </div>

                    <textarea 
                        wire:model="raw_input" 
                        rows="9" 
                        placeholder="Paste numbers separated by new line, comma, or space (e.g. 01787004561, +8801864489265, 8801903199628, 01577313791)..."
                        class="w-full text-xs font-mono rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 leading-relaxed"
                    ></textarea>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                        <span class="text-[11px] text-gray-400">
                            Supports BD formats: <code class="text-gray-600 dark:text-gray-300">017...</code>, <code class="text-gray-600 dark:text-gray-300">+88017...</code>, <code class="text-gray-600 dark:text-gray-300">88017...</code>, <code class="text-gray-600 dark:text-gray-300">17...</code>
                        </span>

                        <button 
                            wire:click="scrubNumbers" 
                            type="button" 
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md transition-all whitespace-nowrap"
                        >
                            <span wire:loading.remove wire:target="scrubNumbers">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            </span>
                            <span wire:loading wire:target="scrubNumbers">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            </span>
                            Scrub & Analyze Numbers
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right: Campaign Cost Parameters (4 cols) --}}
            <div class="lg:col-span-4 space-y-4">
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
                    <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 flex items-center gap-2 border-b border-gray-100 dark:border-gray-800 pb-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        Campaign Billing Parameters
                    </h4>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Audio Duration
                            </label>
                            <div class="relative">
                                <input 
                                    type="number" 
                                    min="1" 
                                    max="600" 
                                    wire:model="audio_duration" 
                                    class="w-full pr-16 text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono font-bold"
                                >
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 text-xs font-mono">seconds</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Pulse Duration
                            </label>
                            <div class="relative">
                                <input 
                                    type="number" 
                                    min="1" 
                                    max="60" 
                                    wire:model="pulse_duration" 
                                    class="w-full pr-16 text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono font-bold"
                                >
                                <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 text-xs font-mono">seconds</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">
                                Pulse Rate
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-xs font-mono">৳</span>
                                <input 
                                    type="number" 
                                    step="0.0001" 
                                    min="0.01" 
                                    wire:model="pulse_rate" 
                                    class="w-full pl-7 text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono font-bold"
                                >
                            </div>
                        </div>

                        @php
                            $calcPulses = max(1, (int) ceil($audio_duration / max(1, $pulse_duration)));
                            $callCost = round($calcPulses * $pulse_rate, 4);
                        @endphp
                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 text-xs space-y-1">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Pulses per call:</span>
                                <span class="font-mono font-bold text-gray-900 dark:text-gray-100">{{ $calcPulses }} pulses</span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Cost per completed call:</span>
                                <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">৳{{ number_format($callCost, 4) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Results Section (when scrubbed) --}}
        @if($has_scrubbed)
            <div class="space-y-6 pt-2">

                {{-- Summary 4 Cards --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Raw Inputs</span>
                        <span class="text-3xl font-mono font-black text-gray-900 dark:text-gray-100 mt-2">{{ number_format($scrubbed['total_raw']) }}</span>
                        <span class="text-[10px] text-gray-400 mt-1">Total items parsed</span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-emerald-500/30 bg-emerald-50/20 shadow-sm flex flex-col justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Clean Valid Numbers</span>
                        <span class="text-3xl font-mono font-black text-emerald-600 dark:text-emerald-400 mt-2">{{ number_format($scrubbed['valid_count']) }}</span>
                        <span class="text-[10px] text-emerald-700/80 mt-1">Ready for broadcast</span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-amber-500/30 bg-amber-50/20 shadow-sm flex flex-col justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Duplicates Removed</span>
                        <span class="text-3xl font-mono font-black text-amber-600 dark:text-amber-400 mt-2">{{ number_format($scrubbed['duplicate_count']) }}</span>
                        <span class="text-[10px] text-amber-700/80 mt-1">Filtered repeated entries</span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-rose-500/30 bg-rose-50/20 shadow-sm flex flex-col justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">Invalid / Unreachable</span>
                        <span class="text-3xl font-mono font-black text-rose-600 dark:text-rose-400 mt-2">{{ number_format($scrubbed['invalid_count']) }}</span>
                        <span class="text-[10px] text-rose-700/80 mt-1">Non-BD or wrong length</span>
                    </div>
                </div>

                {{-- Operator Breakdown Cards --}}
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 dark:border-gray-800 pb-3">
                        <div>
                            <h4 class="font-bold text-base text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                                Telecom Operator Distribution
                            </h4>
                            <p class="text-xs text-gray-500">Breakdown of unique numbers categorized by carrier prefix with one-click individual list export.</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button wire:click="downloadCleanAll" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download All Clean ({{ $scrubbed['valid_count'] }})
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        @foreach($scrubbed['operators'] as $opKey => $opData)
                            @php
                                $pct = $scrubbed['valid_count'] > 0 ? round(($opData['count'] / $scrubbed['valid_count']) * 100, 1) : 0;
                            @endphp
                            <div class="p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/40 flex flex-col justify-between space-y-3">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-gray-700 dark:text-gray-300">{{ $opData['name'] }}</span>
                                        <span class="text-[10px] font-mono font-bold text-gray-500">{{ $pct }}%</span>
                                    </div>
                                    <span class="text-2xl font-mono font-black text-gray-900 dark:text-gray-100 block mt-1">
                                        {{ number_format($opData['count']) }}
                                    </span>
                                </div>

                                <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-indigo-600 h-full rounded-full" style="width: {{ $pct }}%"></div>
                                </div>

                                @if($opData['count'] > 0)
                                    <button wire:click="downloadOperator('{{ $opKey }}')" type="button" class="w-full inline-flex items-center justify-center gap-1 py-1.5 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-[11px] font-bold text-gray-700 dark:text-gray-300 hover:border-indigo-500 shadow-xs transition-colors">
                                        Download .txt
                                    </button>
                                @else
                                    <span class="text-[10px] text-center text-gray-400 py-1 block">No numbers</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Campaign Cost & Wallet Check Box --}}
                @php $calc = $scrubbed['cost_calc']; @endphp
                <div class="rounded-2xl border @if($calc['balance_sufficient']) border-emerald-500/40 bg-emerald-50/20 @else border-amber-500/40 bg-amber-50/20 @endif p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-200/50 dark:border-gray-700/50 pb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl @if($calc['balance_sufficient']) bg-emerald-600 @else bg-amber-600 @endif text-white flex items-center justify-center font-bold shadow-sm">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-base text-gray-900 dark:text-gray-100">
                                    Campaign Budget & Cost Estimation
                                </h4>
                                <span class="text-xs text-gray-500">
                                    {{ $scrubbed['valid_count'] }} clean numbers × {{ $calc['pulses_per_call'] }} pulses ({{ $calc['audio_duration'] }}s audio @ ৳{{ $calc['pulse_rate'] }}/pulse)
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            @if($calc['balance_sufficient'])
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Balance Sufficient
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-600 text-white shadow-sm">
                                    ⚠️ Short by ৳{{ number_format(abs($calc['balance_diff']), 2) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Scenarios Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 space-y-1">
                            <span class="text-xs text-gray-500 font-bold block">100% Answer Rate (Max Budget)</span>
                            <span class="text-2xl font-mono font-black text-gray-900 dark:text-gray-100">৳{{ number_format($calc['total_cost_100'], 2) }}</span>
                            <span class="text-[11px] text-gray-400 block">If every recipient answers full call</span>
                        </div>

                        <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-emerald-500/30 space-y-1">
                            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-bold block">75% Expected Answer Rate</span>
                            <span class="text-2xl font-mono font-black text-emerald-600 dark:text-emerald-400">৳{{ number_format($calc['total_cost_75'], 2) }}</span>
                            <span class="text-[11px] text-gray-400 block">Average telecom broadcast response</span>
                        </div>

                        <div class="p-4 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 space-y-1">
                            <span class="text-xs text-gray-500 font-bold block">50% Answer Rate</span>
                            <span class="text-2xl font-mono font-black text-gray-900 dark:text-gray-100">৳{{ number_format($calc['total_cost_50'], 2) }}</span>
                            <span class="text-[11px] text-gray-400 block">Minimum expected response</span>
                        </div>
                    </div>

                    {{-- Action Row --}}
                    @if(!$calc['balance_sufficient'])
                        <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-800 dark:text-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span>Your current balance is ৳{{ number_format($calc['user_balance'], 2) }}. To complete 100% of calls, an estimated top-up of ৳{{ number_format(abs($calc['balance_diff']), 2) }} is required.</span>
                            <a href="{{ \App\Filament\User\Resources\Finance\Deposits\DepositResource::getUrl('index') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs whitespace-nowrap shadow-sm">
                                Top Up Now &rarr;
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Invalid Numbers preview if any --}}
                @if($scrubbed['invalid_count'] > 0)
                    <div class="rounded-2xl bg-white dark:bg-gray-900 border border-rose-200 dark:border-rose-900/40 p-5 shadow-sm space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-sm text-rose-600 dark:text-rose-400 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Invalid Entries ({{ $scrubbed['invalid_count'] }} items skipped)
                            </h4>
                            <button wire:click="downloadInvalid" type="button" class="text-xs text-rose-600 hover:text-rose-700 underline font-semibold">
                                Download Invalid List (.txt)
                            </button>
                        </div>
                        <p class="text-xs text-gray-500">These items were not valid 11-digit Bangladesh mobile numbers and have been excluded from broadcast.</p>
                        <div class="max-h-24 overflow-y-auto p-2 bg-rose-50/50 dark:bg-rose-950/20 rounded-xl font-mono text-[11px] text-rose-700 dark:text-rose-300">
                            {{ implode(', ', array_slice($scrubbed['invalid_numbers'], 0, 50)) }}
                            @if(count($scrubbed['invalid_numbers']) > 50)
                                ... (and {{ count($scrubbed['invalid_numbers']) - 50 }} more)
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>
</x-filament-panels::page>
