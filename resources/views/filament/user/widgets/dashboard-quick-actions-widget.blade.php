<x-filament-widgets::widget class="fi-wi-dashboard-quick-actions">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-700 text-white p-4 sm:p-5 shadow-sm border border-emerald-500/20">
        {{-- Background Glow Accents --}}
        <div class="absolute -right-12 -top-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-5">
            {{-- Greeting & Overview --}}
            <div class="space-y-1.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-sm border border-white/15">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        VoIP Engine: Connected
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white bg-black/20 backdrop-blur-sm border border-white/15">
                        Rate: ৳{{ number_format($pulseRate, 4) }}/SMS
                    </span>
                </div>

                <h1 class="text-lg sm:text-xl lg:text-2xl font-bold tracking-tight text-white leading-tight">
                    Welcome back, {{ $user?->name ?? 'User' }}! 👋
                </h1>

                <p class="text-xs sm:text-[13px] text-emerald-100/95 font-medium leading-relaxed">
                    Manage your bulk voice broadcasts, interactive IVR campaigns, and view detailed call analytics—all from one portal.
                </p>
            </div>

            {{-- Balance Card & Action --}}
            <div class="w-full lg:w-auto flex flex-col sm:flex-row items-stretch sm:items-center justify-between sm:justify-start gap-3.5 bg-white/15 backdrop-blur-md p-3.5 sm:p-4 rounded-xl border border-white/20 shadow-xs shrink-0">
                <div>
                    <div class="text-[10px] uppercase font-bold text-emerald-100 tracking-wider">Available Balance</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white flex items-baseline gap-1 mt-0.5">
                        <span class="text-base sm:text-lg font-semibold opacity-90">৳</span>
                        <span>{{ number_format($balance, 2) }}</span>
                    </div>
                    <div class="text-[11px] text-emerald-200 font-semibold mt-0.5 flex items-center gap-1">
                        <x-heroicon-m-sparkles class="w-3.5 h-3.5 text-emerald-200 shrink-0" />
                        <span>≈ {{ $pulseRate > 0 ? number_format(floor($balance / $pulseRate)) : 0 }} Voice SMS available</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5 w-full sm:w-auto">
                    <a
                        href="/finance/deposits"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-emerald-800 font-bold text-xs shadow-xs hover:bg-emerald-50 transition-all active:scale-95 text-center whitespace-nowrap"
                    >
                        <x-heroicon-m-plus-circle class="w-4 h-4 flex-shrink-0 text-emerald-600" />
                        <span>Deposit / Recharge</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Quick Action Buttons Bar (4 Compact Cards) --}}
        <div class="relative z-10 mt-4 pt-3.5 border-t border-white/15 grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-2.5">
            {{-- Action 1: Single Call --}}
            <a
                href="/calling/calls/create"
                class="flex items-center gap-2.5 p-2.5 sm:px-3 sm:py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition border border-white/10 group min-w-0"
            >
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                    <x-heroicon-m-phone class="w-4 h-4 text-white" />
                </div>
                <div class="text-left min-w-0">
                    <div class="text-xs sm:text-[13px] font-bold leading-tight truncate">Single Call</div>
                    <div class="text-[10px] text-emerald-200 truncate mt-0.5">Quick Call</div>
                </div>
            </a>

            {{-- Action 2: Bulk Broadcast --}}
            <a
                href="/calling/campaigns/create"
                class="flex items-center gap-2.5 p-2.5 sm:px-3 sm:py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition border border-white/10 group min-w-0"
            >
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                    <x-heroicon-m-megaphone class="w-4 h-4 text-white" />
                </div>
                <div class="text-left min-w-0">
                    <div class="text-xs sm:text-[13px] font-bold leading-tight truncate">Bulk Broadcast</div>
                    <div class="text-[10px] text-emerald-200 truncate mt-0.5">Group Broadcast</div>
                </div>
            </a>

            {{-- Action 3: Interactive IVR --}}
            <a
                href="/calling/ivr-campaigns/create"
                class="flex items-center gap-2.5 p-2.5 sm:px-3 sm:py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition border border-white/10 group min-w-0"
            >
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                    <x-heroicon-m-phone-arrow-down-left class="w-4 h-4 text-white" />
                </div>
                <div class="text-left min-w-0">
                    <div class="text-xs sm:text-[13px] font-bold leading-tight truncate">Interactive IVR</div>
                    <div class="text-[10px] text-emerald-200 truncate mt-0.5">Multi-Key Survey</div>
                </div>
            </a>

            {{-- Action 4: Call Reports --}}
            <a
                href="/reports/calls"
                class="flex items-center gap-2.5 p-2.5 sm:px-3 sm:py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition border border-white/10 group min-w-0"
            >
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition">
                    <x-heroicon-m-chart-bar-square class="w-4 h-4 text-white" />
                </div>
                <div class="text-left min-w-0">
                    <div class="text-xs sm:text-[13px] font-bold leading-tight truncate">Call Reports</div>
                    <div class="text-[10px] text-emerald-200 truncate mt-0.5">CDR & Ledger</div>
                </div>
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
