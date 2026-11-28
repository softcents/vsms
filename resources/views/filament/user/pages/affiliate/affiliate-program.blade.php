<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Hero Affiliate Partner Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 p-6 sm:p-8 text-white shadow-xl">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/20 backdrop-blur-md text-amber-200 border border-white/20">
                        <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Official Referral & Affiliate Program
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Earn {{ $summary['commission_rate'] }}% Lifetime Commission
                    </h2>
                    <p class="text-sm sm:text-base text-indigo-100 font-medium">
                        Share your unique referral link with businesses, agencies, and marketers. Whenever they deposit funds to run voice broadcasts or SMS, you instantly earn {{ $summary['commission_rate'] }}% commission!
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-5 rounded-2xl border border-white/20 flex flex-col justify-center items-center text-center min-w-[220px]">
                    <span class="text-xs uppercase font-bold tracking-wider text-indigo-200">Available Commission</span>
                    <span class="text-3xl sm:text-4xl font-mono font-black text-amber-300 my-1">
                        ৳{{ number_format($summary['available_balance'], 2) }}
                    </span>
                    <span class="text-[11px] text-white/80">Ready to transfer or withdraw</span>
                </div>
            </div>

            {{-- Decorative circles --}}
            <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-black/10 blur-2xl pointer-events-none"></div>
        </div>

        {{-- Share & Invite Link Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                Your Unique Invite Link & Referral Code
            </h3>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4" x-data="{ copiedLink: false, copiedCode: false }">
                {{-- Referral Link Input & Copy --}}
                <div class="lg:col-span-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 bg-gray-50 dark:bg-gray-800/60 p-2 rounded-2xl border border-gray-200 dark:border-gray-700">
                    <div class="flex-1 px-3 py-1 font-mono text-xs text-gray-800 dark:text-gray-200 break-all select-all font-semibold">
                        {{ $summary['referral_link'] }}
                    </div>
                    <button 
                        type="button" 
                        @click="navigator.clipboard.writeText('{{ $summary['referral_link'] }}'); copiedLink = true; setTimeout(() => copiedLink = false, 2500)"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-sm transition-all whitespace-nowrap"
                    >
                        <template x-if="!copiedLink">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                Copy Link
                            </span>
                        </template>
                        <template x-if="copiedLink">
                            <span class="inline-flex items-center gap-1.5 text-emerald-200">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Link Copied!
                            </span>
                        </template>
                    </button>
                </div>

                {{-- Referral Code Box --}}
                <div class="flex items-center justify-between bg-amber-50 dark:bg-amber-950/40 p-2 px-4 rounded-2xl border border-amber-200 dark:border-amber-800">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-amber-700 dark:text-amber-400 block">Referral Code</span>
                        <span class="font-mono text-base font-extrabold text-amber-900 dark:text-amber-200">{{ $summary['referral_code'] }}</span>
                    </div>
                    <button 
                        type="button" 
                        @click="navigator.clipboard.writeText('{{ $summary['referral_code'] }}'); copiedCode = true; setTimeout(() => copiedCode = false, 2500)"
                        class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-sm transition-all"
                    >
                        <span x-show="!copiedCode">Copy Code</span>
                        <span x-show="copiedCode" class="text-amber-100">Copied!</span>
                    </button>
                </div>
            </div>

            {{-- Quick Share Buttons Row --}}
            @php
                $shareText = rawurlencode("Join VSMS Voice Broadcast & Messaging Platform with my referral link and get high-throughput telecom rates! Register here: " . $summary['referral_link']);
            @endphp
            <div class="pt-2 flex flex-wrap items-center gap-3">
                <span class="text-xs font-semibold text-gray-500">Quick Share:</span>
                <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs shadow-sm transition-colors">
                    <span>WhatsApp</span>
                </a>
                <a href="https://t.me/share/url?url={{ rawurlencode($summary['referral_link']) }}&text={{ rawurlencode('Join VSMS Telecom Platform!') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold text-xs shadow-sm transition-colors">
                    <span>Telegram</span>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($summary['referral_link']) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition-colors">
                    <span>Facebook</span>
                </a>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Available Balance</span>
                <span class="text-2xl font-mono font-black text-emerald-600 dark:text-emerald-400 mt-2">৳{{ number_format($summary['available_balance'], 2) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Ready for withdrawal</span>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Lifetime Earnings</span>
                <span class="text-2xl font-mono font-black text-indigo-600 dark:text-indigo-400 mt-2">৳{{ number_format($summary['total_commissions'], 2) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Total commission earned</span>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Referrals</span>
                <span class="text-2xl font-mono font-black text-gray-900 dark:text-gray-100 mt-2">{{ number_format($summary['total_referrals']) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Registered clients</span>
            </div>

            <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Referral Deposits</span>
                <span class="text-2xl font-mono font-black text-purple-600 dark:text-purple-400 mt-2">৳{{ number_format($summary['total_deposits'], 2) }}</span>
                <span class="text-[10px] text-gray-400 mt-1">Total funds deposited</span>
            </div>
        </div>

        {{-- Tabs & Data Container --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            {{-- Tabs Navigation Header --}}
            <div class="border-b border-gray-100 dark:border-gray-800 px-6 pt-4 flex items-center gap-6 overflow-x-auto">
                <button 
                    wire:click="$set('active_tab', 'referrals')" 
                    type="button" 
                    class="pb-3 text-xs font-bold transition-colors border-b-2 flex items-center gap-2 @if($active_tab === 'referrals') border-indigo-600 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 @endif"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Referred Clients
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-mono">{{ $summary['total_referrals'] }}</span>
                </button>

                <button 
                    wire:click="$set('active_tab', 'commissions')" 
                    type="button" 
                    class="pb-3 text-xs font-bold transition-colors border-b-2 flex items-center gap-2 @if($active_tab === 'commissions') border-indigo-600 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 @endif"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Commissions History
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-mono">{{ $commissions->total() }}</span>
                </button>

                <button 
                    wire:click="$set('active_tab', 'payouts')" 
                    type="button" 
                    class="pb-3 text-xs font-bold transition-colors border-b-2 flex items-center gap-2 @if($active_tab === 'payouts') border-indigo-600 text-indigo-600 dark:text-indigo-400 @else border-transparent text-gray-500 hover:text-gray-700 @endif"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Withdraw & Balance Transfer
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 font-mono">৳{{ number_format($summary['available_balance'], 2) }}</span>
                </button>
            </div>

            {{-- Tab 1: Referred Clients List --}}
            @if($active_tab === 'referrals')
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-6 py-3">Client</th>
                                <th class="px-6 py-3">Phone</th>
                                <th class="px-6 py-3">Joined Date</th>
                                <th class="px-6 py-3 text-center">Deposits Count</th>
                                <th class="px-6 py-3 text-right">Total Deposited</th>
                                <th class="px-6 py-3 text-right">Commission Generated</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($referrals as $refUser)
                                @php
                                    $refDepositsSum = (float) ($refUser->deposits_sum_amount ?? 0);
                                    $earnedFromRef = \App\Models\AffiliateCommission::where('affiliate_id', Auth::id())->where('referred_id', $refUser->id)->sum('commission_amount');
                                @endphp
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-3">
                                        <div class="font-bold text-gray-900 dark:text-gray-100">{{ $refUser->name }}</div>
                                        <div class="text-[10px] text-gray-400 font-mono">{{ $refUser->company_name ?: 'Individual' }}</div>
                                    </td>
                                    <td class="px-6 py-3 font-mono text-gray-600 dark:text-gray-400">
                                        {{ substr($refUser->phone, 0, 4) . '***' . substr($refUser->phone, -4) }}
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-gray-500">
                                        {{ $refUser->created_at->format('d M Y, h:i A') }}
                                    </td>
                                    <td class="px-6 py-3 text-center font-mono font-semibold">
                                        {{ $refUser->deposits_count ?? 0 }}
                                    </td>
                                    <td class="px-6 py-3 text-right font-mono font-semibold text-gray-900 dark:text-gray-100">
                                        ৳{{ number_format($refDepositsSum, 2) }}
                                    </td>
                                    <td class="px-6 py-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                        ৳{{ number_format((float) $earnedFromRef, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                        <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        You haven't referred any clients yet. Share your referral link to start earning!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($referrals->hasPages())
                        <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                            {{ $referrals->links() }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- Tab 2: Commissions History --}}
            @if($active_tab === 'commissions')
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Referred Client</th>
                                <th class="px-6 py-3">Deposit Ref</th>
                                <th class="px-6 py-3 text-right">Deposit Amount</th>
                                <th class="px-6 py-3 text-center">Commission %</th>
                                <th class="px-6 py-3 text-right">Commission Earned</th>
                                <th class="px-6 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                            @forelse($commissions as $comm)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors font-mono">
                                    <td class="px-6 py-3 whitespace-nowrap text-gray-500 font-sans">
                                        {{ $comm->created_at->format('d M Y, h:i A') }}
                                    </td>
                                    <td class="px-6 py-3 font-sans">
                                        <div class="font-bold text-gray-900 dark:text-gray-100">{{ $comm->referred?->name ?? 'User #' . $comm->referred_id }}</div>
                                        <div class="text-[10px] text-gray-400">{{ substr($comm->referred?->phone ?? '', 0, 4) . '***' . substr($comm->referred?->phone ?? '', -4) }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-gray-600 dark:text-gray-400">
                                        #DEP-{{ $comm->deposit_id }}
                                    </td>
                                    <td class="px-6 py-3 text-right font-bold text-gray-900 dark:text-gray-100">
                                        ৳{{ number_format((float) $comm->deposit_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-3 text-center font-bold text-indigo-600 dark:text-indigo-400">
                                        {{ number_format((float) $comm->commission_rate, 2) }}%
                                    </td>
                                    <td class="px-6 py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">
                                        +৳{{ number_format((float) $comm->commission_amount, 4) }}
                                    </td>
                                    <td class="px-6 py-3 text-center font-sans">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                            {{ ucfirst($comm->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-400 font-sans">
                                        No commissions recorded yet. When your referred clients make deposits, your earnings will appear here!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($commissions->hasPages())
                        <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                            {{ $commissions->links() }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- Tab 3: Withdraw & Balance Transfer --}}
            @if($active_tab === 'payouts')
                <div class="p-6 space-y-8">
                    {{-- Action Forms Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Instant Transfer to Voice Balance --}}
                        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-50/30 dark:bg-emerald-950/20 p-5 space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold shadow-sm">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm">Transfer to Voice Balance</h4>
                                    <p class="text-xs text-gray-500">Instantly convert affiliate earnings to your account balance to make calls.</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Transfer Amount (BDT)</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-mono text-xs">৳</span>
                                        <input 
                                            type="number" 
                                            step="0.01" 
                                            min="1" 
                                            max="{{ $summary['available_balance'] }}" 
                                            wire:model="transfer_amount" 
                                            placeholder="Enter amount (Available: ৳{{ number_format($summary['available_balance'], 2) }})" 
                                            class="w-full pl-7 text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono"
                                        >
                                    </div>
                                </div>

                                <button 
                                    wire:click="transferToBalance" 
                                    type="button" 
                                    @disabled($summary['available_balance'] <= 0)
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white font-bold text-xs shadow-sm transition-all"
                                >
                                    <span>Transfer to Account Balance Instantly</span>
                                </button>
                            </div>
                        </div>

                        {{-- Cashout / Withdrawal Request --}}
                        <div class="rounded-2xl border border-indigo-500/30 bg-indigo-50/30 dark:bg-indigo-950/20 p-5 space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-sm">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm">Request Cash Withdrawal</h4>
                                    <p class="text-xs text-gray-500">Withdraw earnings via bKash, Nagad, Rocket, or Bank (Min ৳50).</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Method</label>
                                        <select wire:model="cashout_method" class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-semibold">
                                            <option value="bkash">bKash (Personal)</option>
                                            <option value="nagad">Nagad (Personal)</option>
                                            <option value="rocket">Rocket (Personal)</option>
                                            <option value="bank">Bank Transfer</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Amount (BDT)</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 font-mono text-xs">৳</span>
                                            <input 
                                                type="number" 
                                                step="0.01" 
                                                min="50" 
                                                wire:model="cashout_amount" 
                                                placeholder="Min ৳50" 
                                                class="w-full pl-7 text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Account Info / Wallet Number</label>
                                    <input 
                                        type="text" 
                                        wire:model="cashout_account" 
                                        placeholder="Enter 11-digit mobile wallet number or bank details" 
                                        class="w-full text-xs rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 font-mono"
                                    >
                                </div>

                                <button 
                                    wire:click="requestCashout" 
                                    type="button" 
                                    @disabled($summary['available_balance'] < 50)
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white font-bold text-xs shadow-sm transition-all"
                                >
                                    <span>Submit Cashout Request</span>
                                </button>
                            </div>
                        </div>

                    </div>

                    {{-- Payout History Table --}}
                    <div class="space-y-3 pt-4">
                        <h4 class="font-bold text-gray-900 dark:text-gray-100 text-sm">Withdrawal & Transfer History</h4>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-left text-xs font-mono">
                                <thead class="bg-gray-50 dark:bg-gray-800/60 uppercase font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800 text-[10px]">
                                    <tr>
                                        <th class="px-4 py-3">Date</th>
                                        <th class="px-4 py-3">Type / Method</th>
                                        <th class="px-4 py-3">Account / Ref</th>
                                        <th class="px-4 py-3 text-right">Amount</th>
                                        <th class="px-4 py-3 text-center">Status</th>
                                        <th class="px-4 py-3">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                                    @forelse($payouts as $payout)
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                            <td class="px-4 py-3 whitespace-nowrap text-gray-500 font-sans">
                                                {{ $payout->created_at->format('d M Y, h:i A') }}
                                            </td>
                                            <td class="px-4 py-3 font-sans font-bold">
                                                @if($payout->type === 'transfer_to_balance')
                                                    <span class="text-emerald-600 dark:text-emerald-400">Balance Transfer</span>
                                                @else
                                                    <span class="text-indigo-600 dark:text-indigo-400">{{ strtoupper(str_replace('withdraw_', '', $payout->type)) }} Cashout</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                                <div>{{ $payout->account_info ?? '-' }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $payout->transaction_reference }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-gray-900 dark:text-gray-100">
                                                ৳{{ number_format((float) $payout->amount, 2) }}
                                            </td>
                                            <td class="px-4 py-3 text-center font-sans">
                                                @if($payout->status === 'completed')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                        Completed
                                                    </span>
                                                @elseif($payout->status === 'pending')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                        Pending
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                                        Rejected
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 font-sans text-gray-500 text-[11px]">
                                                {{ $payout->admin_notes ?? '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center text-gray-400 font-sans">
                                                No transfers or withdrawals requested yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($payouts->hasPages())
                            <div class="pt-2">
                                {{ $payouts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

    </div>
</x-filament-panels::page>
