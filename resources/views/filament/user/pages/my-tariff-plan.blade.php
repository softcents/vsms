<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Plan Overview Banner --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 p-6 md:p-8 text-white shadow-xl">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/20 backdrop-blur-md text-white border border-white/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Active Tariff Plan
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold tracking-tight">
                        {{ $planName }}
                    </h2>
                    <p class="text-primary-100 text-sm leading-relaxed">
                        {{ $planDescription }}
                    </p>
                </div>

                <div class="flex flex-col items-start md:items-end bg-white/10 backdrop-blur-md p-5 rounded-xl border border-white/20 min-w-[220px]">
                    <span class="text-xs uppercase tracking-wider text-primary-200 font-medium">Your Call Rate</span>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-3xl font-extrabold tracking-tight">BDT {{ number_format($sellingRate, 4) }}</span>
                    </div>
                    <span class="text-xs text-primary-200 mt-1 font-mono">
                        Per {{ $pulseDuration }}-second pulse (≈ BDT {{ number_format($perMinuteRate, 2) }}/min)
                    </span>
                </div>
            </div>

            {{-- Decorative circles --}}
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-10 -top-10 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
        </div>

        {{-- Statistics & Talk-Time Capacity Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Current Balance Card --}}
            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-gray-500 dark:text-gray-400">
                        <span class="text-xs uppercase tracking-wider font-semibold">Current Wallet Balance</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100 font-mono">BDT {{ number_format($balance, 2) }}</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <span class="text-xs text-gray-500">Available Funds</span>
                    <a href="/finance/deposits" class="text-xs font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400 flex items-center gap-1">
                        Top-up Balance &rarr;
                    </a>
                </div>
            </div>

            {{-- Available Talk-Time --}}
            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-gray-500 dark:text-gray-400">
                        <span class="text-xs uppercase tracking-wider font-semibold">Estimated Talk Time</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 flex items-center justify-center text-blue-600 dark:text-blue-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400 font-mono">≈ {{ number_format($availableMinutes) }}</span>
                        <span class="text-sm font-medium text-gray-500 ml-1">Minutes</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <span class="text-xs text-gray-500">Based on {{ $pulseDuration }}s pulse unit</span>
                </div>
            </div>

            {{-- Total Available Pulses --}}
            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-gray-500 dark:text-gray-400">
                        <span class="text-xs uppercase tracking-wider font-semibold">Total Callable Pulses</span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/50 flex items-center justify-center text-amber-600 dark:text-amber-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100 font-mono">{{ number_format($availablePulses) }}</span>
                        <span class="text-sm font-medium text-gray-500 ml-1">Pulses</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <span class="text-xs text-gray-500">BDT {{ number_format($sellingRate, 4) }} / pulse</span>
                </div>
            </div>
        </div>

        {{-- Transparent Pulse & Billing Breakdown Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Billing Policy & Pulse Details
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 space-y-1.5">
                    <span class="text-xs uppercase tracking-wider font-bold text-gray-700 dark:text-gray-300">1. Pulse Length</span>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                        Your calls are calculated in units of <strong>{{ $pulseDuration }} seconds</strong>. (e.g., an answered call lasting 8 seconds is billed as 1 pulse; 16 seconds as 2 pulses).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 space-y-1.5">
                    <span class="text-xs uppercase tracking-wider font-bold text-gray-700 dark:text-gray-300">2. Answered Calls Only</span>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                        Failed calls, busy tones, network congestion, or unanswered rings are <strong>100% FREE</strong>. No pulses are deducted for unsuccessful calls.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-100 dark:border-gray-800 space-y-1.5">
                    <span class="text-xs uppercase tracking-wider font-bold text-gray-700 dark:text-gray-300">3. Instant Re-balance</span>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                        When a call hangs up, the exact billable duration is reported by the telephony engine and any difference is credited/debited instantly.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
