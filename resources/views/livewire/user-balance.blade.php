<div wire:poll.5s
    class="fi-input-wrp flex items-center gap-x-1.5 sm:gap-x-2 px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg shadow-xs ring-1 ring-gray-950/10 dark:ring-white/10 bg-white dark:bg-gray-900">
    <span class="text-xs sm:text-sm font-semibold leading-none text-gray-500 dark:text-gray-400">
        Balance:
    </span>
    <div
        class="fi-badge flex items-center justify-center gap-x-1 rounded-md text-[11px] sm:text-xs font-bold ring-1 ring-inset px-1.5 sm:px-2 py-0.5 bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-950/60 dark:text-emerald-300">
        <span>
            ৳{{ number_format(auth()->user()->balance, 2) }}
        </span>
    </div>
    @php
        $user = auth()->user();
        $rechargeUrl = match (true) {
            $user?->isDirectSp() || $user?->isSp() => url('/sp/finance/deposits'),
            $user?->isSsp() => url('/ssp/finance/deposits'),
            $user?->isAdmin() => url('/superadmin/finance/deposits'),
            default => url('/finance/deposits'),
        };
    @endphp
    @if(! $user?->isAdmin())
        <a href="{{ $rechargeUrl }}"
           class="inline-flex items-center gap-x-1 px-2 py-0.5 text-[11px] font-semibold text-white bg-emerald-600 hover:bg-emerald-500 rounded-md transition shadow-xs">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Recharge
        </a>
    @endif
</div>
