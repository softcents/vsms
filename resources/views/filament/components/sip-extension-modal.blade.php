<div class="space-y-4 text-xs font-mono">
    <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 space-y-2">
        <div class="flex items-center justify-between">
            <span class="text-gray-500 font-sans font-semibold">SIP Proxy / Server:</span>
            <span class="font-bold text-gray-900 dark:text-gray-100">138.252.124.48:5070</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-gray-500 font-sans font-semibold">Domain / Realm:</span>
            <span class="font-bold text-primary-600 dark:text-primary-400">{{ $extension->sip_domain }}</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-gray-500 font-sans font-semibold">Username / Extension:</span>
            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $extension->sip_username }}</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-gray-500 font-sans font-semibold">Password:</span>
            <span class="font-bold text-gray-900 dark:text-gray-100">{{ $extension->sip_password }}</span>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-gray-500 font-sans font-semibold">Caller ID (CLI):</span>
            <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $extension->caller?->caller_number ?? 'Default' }}</span>
        </div>
    </div>

    @if(!empty($extension->forward_mobile))
        <div class="p-3 bg-amber-50 dark:bg-amber-950/40 rounded-xl border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 font-sans">
            <div class="font-bold flex items-center gap-1.5">
                <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Offline Call Forwarding Active
            </div>
            <p class="text-[11px] mt-1 text-amber-700 dark:text-amber-400">
                Whenever your softphone is closed, disconnected, or unanswered, incoming calls will instantly forward to: <strong>{{ $extension->forward_mobile }}</strong>.
            </p>
        </div>
    @endif
</div>
