<div class="space-y-4">

    {{-- Low Balance Smart Alert Banner (Compact & Clean) --}}
    @if(!empty($isLowBalance))
        <div class="rounded-xl border border-amber-500/40 bg-gradient-to-r from-amber-500/15 via-orange-500/10 to-amber-500/5 dark:from-amber-950/40 dark:via-orange-950/30 dark:to-amber-950/20 p-3 sm:p-3.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all">
            <div class="flex items-center gap-2.5">
                <span class="p-2 rounded-xl bg-amber-500 text-white shrink-0 shadow-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
                <div>
                    <div class="flex items-center gap-2">
                        <h4 class="font-bold text-xs sm:text-sm text-amber-950 dark:text-amber-100">
                            Low Balance Warning
                        </h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-600 text-white shadow-2xs">
                            ৳{{ number_format((float) ($user->balance ?? 0), 2) }} Remaining
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-amber-900/85 dark:text-amber-200/85 font-medium mt-0.5 leading-normal">
                        Your account balance is below the recommended threshold (৳{{ number_format((float) ($user->low_balance_threshold ?? 50), 2) }}). Active campaigns and scheduled voice calls may fail if your balance runs out.
                    </p>
                </div>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <a href="{{ \App\Filament\User\Resources\Finance\Deposits\DepositResource::getUrl('index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-xs transition-all active:scale-95 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Top Up Balance Now &rarr;</span>
                </a>
            </div>
        </div>
    @endif

    {{-- Reseller White-label Helpline & Announcement Card --}}
    @if(!empty($sp))
        @php
            $brandName = $sp->brand_name ?? $sp->company_name ?? $sp->name;
            $supportPhone = $sp->support_phone ?? $sp->phone;
            $supportEmail = $sp->support_email ?? $sp->email;
            $announcement = $sp->brand_announcement;
            $cleanPhone = preg_replace('/[^0-9]/', '', (string) $supportPhone);
        @endphp
        <div class="rounded-2xl border border-indigo-500/25 bg-gradient-to-r from-indigo-500/10 via-purple-500/5 to-teal-500/5 p-4 sm:p-5 shadow-sm space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-600 to-purple-600 text-white font-black flex items-center justify-center text-sm shadow-md">
                        {{ strtoupper(substr($brandName, 0, 1) ?: 'S') }}
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-gray-400 block">Your Dedicated Account Provider</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            {{ $brandName }}
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                Support Hotline
                            </span>
                        </h4>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if(!empty($supportPhone))
                        <a href="tel:{{ $supportPhone }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 text-xs font-bold hover:border-indigo-500 transition-colors shadow-sm">
                            <span>📞 Call {{ $supportPhone }}</span>
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=88{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-all shadow-sm">
                            <span>💬 WhatsApp</span>
                        </a>
                    @endif
                    @if(!empty($supportEmail))
                        <a href="mailto:{{ $supportEmail }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 text-xs font-mono">
                            <span>✉️ {{ $supportEmail }}</span>
                        </a>
                    @endif
                </div>
            </div>

            @if(!empty($announcement))
                <div class="p-3 rounded-xl bg-white/70 dark:bg-gray-800/70 border border-indigo-100 dark:border-indigo-900/50 text-xs text-gray-700 dark:text-gray-300 flex items-start gap-2">
                    <span class="font-bold text-indigo-600 dark:text-indigo-400 shrink-0">Announcement:</span>
                    <p class="leading-relaxed">{{ $announcement }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- System Broadcast Notices --}}
    @if(!empty($notices) && count($notices) > 0)
        <div class="space-y-3">
            @foreach($notices as $notice)
                @php
                    $colors = match($notice->type) {
                        'danger' => 'bg-rose-500/10 border-rose-500/30 text-rose-800 dark:text-rose-300',
                        'warning' => 'bg-amber-500/10 border-amber-500/30 text-amber-800 dark:text-amber-300',
                        'success' => 'bg-emerald-500/10 border-emerald-500/30 text-emerald-800 dark:text-emerald-300',
                        default => 'bg-blue-500/10 border-blue-500/30 text-blue-800 dark:text-blue-300',
                    };
                    $badgeColors = match($notice->type) {
                        'danger' => 'bg-rose-600 text-white',
                        'warning' => 'bg-amber-600 text-white',
                        'success' => 'bg-emerald-600 text-white',
                        default => 'bg-blue-600 text-white',
                    };
                @endphp
                <div class="rounded-2xl border p-4 shadow-sm {{ $colors }} flex items-start gap-3">
                    <span class="p-2 rounded-xl {{ $badgeColors }} shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </span>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                {{ $notice->title }}
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $badgeColors }}">
                                    {{ ucfirst($notice->type) }}
                                </span>
                            </h4>
                            <span class="text-[10px] opacity-75 font-mono">
                                {{ $notice->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">{{ $notice->content }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
