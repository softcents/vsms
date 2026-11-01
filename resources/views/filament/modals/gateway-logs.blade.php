<div class="space-y-6 text-sm">
    {{-- Header Details & Badges --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 p-4 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
        <div>
            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold block">Gateway Name</span>
            <span class="font-bold text-gray-900 dark:text-gray-100 text-base font-mono">{{ $gateway->name }}</span>
        </div>
        <div>
            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold block">Carrier Endpoint</span>
            <span class="font-semibold text-gray-800 dark:text-gray-200 font-mono">{{ $gateway->proxy }}:{{ $gateway->port }}</span>
        </div>
        <div>
            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold block">Protocol</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                SIP Register
            </span>
        </div>
        <div>
            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold block">Current State</span>
            @if (!$gateway->enabled)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    ⚪ DISABLED
                </span>
            @elseif ($gateway->is_online)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900/60 dark:text-green-300">
                    🟢 ONLINE ({{ $gateway->last_status ?? 'UP' }})
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/60 dark:text-red-300 animate-pulse">
                    🔴 OFFLINE ({{ $gateway->last_status ?? 'DOWN' }})
                </span>
            @endif
        </div>
    </div>

    {{-- Diagnostic Cause / Reason Alert --}}
    @php
        $color = $diag['color'] ?? 'danger';
        $alertClasses = match($color) {
            'success' => 'bg-green-50 dark:bg-green-950/40 border-green-300 dark:border-green-800 text-green-900 dark:text-green-200',
            'warning' => 'bg-amber-50 dark:bg-amber-950/40 border-amber-300 dark:border-amber-800 text-amber-900 dark:text-amber-200',
            'gray' => 'bg-gray-100 dark:bg-gray-800 border-gray-300 dark:border-gray-700 text-gray-800 dark:text-gray-200',
            default => 'bg-red-50 dark:bg-red-950/40 border-red-300 dark:border-red-800 text-red-900 dark:text-red-200',
        };
        $iconClasses = match($color) {
            'success' => 'text-green-600 dark:text-green-400',
            'warning' => 'text-amber-600 dark:text-amber-400',
            'gray' => 'text-gray-500',
            default => 'text-red-600 dark:text-red-400',
        };
    @endphp

    <div class="p-4 rounded-xl border {{ $alertClasses }} shadow-sm">
        <div class="flex items-start space-x-3">
            <div class="shrink-0 mt-0.5">
                @if ($color === 'success')
                    <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @elseif ($color === 'warning')
                    <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                @else
                    <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @endif
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-base leading-tight">
                    @if ($color === 'success')
                        Trunk Status: Healthy & Active
                    @else
                        Offline Diagnosis / Reason:
                    @endif
                </h4>
                <p class="mt-1 text-sm font-medium leading-relaxed">
                    {{ $diag['reason'] }}
                </p>

                @if (!$gateway->is_online && $gateway->enabled)
                    <div class="mt-3 pt-3 border-t border-red-200 dark:border-red-800/60 text-xs">
                        <p class="font-semibold uppercase tracking-wider mb-1 opacity-90">Recommended Troubleshooting Steps:</p>
                        <ul class="list-disc list-inside space-y-1 opacity-80">
                            <li><strong>Whitelisting:</strong> Confirm with your SIP carrier that this server's public IP (<strong>138.252.124.48</strong>) is allowed to send SIP traffic.</li>
                            <li><strong>Credentials:</strong> Ensure username, password, and realm match your provider's exact provisioning.</li>
                            <li><strong>Firewall & Port:</strong> Ensure carrier host is reachable on port {{ $gateway->port }} UDP/TCP without packet filtering.</li>
                            <li><strong>Refresh:</strong> Click the "Ping / Test" button in the table to re-check status.</li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SIP Trunk Internal State --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <span class="font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider flex items-center gap-1.5">
                <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                SIP Trunk State
            </span>
        </div>
        <div class="relative bg-gray-950 rounded-xl p-4 border border-gray-800 shadow-inner">
            <pre class="font-mono text-xs text-cyan-300 whitespace-pre overflow-x-auto leading-relaxed max-h-48 overflow-y-auto selection:bg-cyan-900 selection:text-white">{{ $diag['status_dump'] ?? 'No status returned.' }}</pre>
        </div>
    </div>

    {{-- Real-time Connection Logs --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <span class="font-semibold text-gray-700 dark:text-gray-300 text-xs uppercase tracking-wider flex items-center gap-1.5">
                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Connection Logs
            </span>
            <span class="text-[11px] text-gray-500">Last 30 events</span>
        </div>
        <div class="relative bg-gray-950 rounded-xl p-4 border border-gray-800 shadow-inner">
            <pre class="font-mono text-xs text-yellow-300 whitespace-pre overflow-x-auto leading-relaxed max-h-56 overflow-y-auto selection:bg-yellow-900 selection:text-white">{{ $diag['logs'] ?? 'No connection logs recorded for this trunk.' }}</pre>
        </div>
    </div>
</div>
