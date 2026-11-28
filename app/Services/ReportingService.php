<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CallStatus;
use App\Models\Call;
use App\Models\Deposit;
use App\Models\TariffPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReportingService
{
    /**
     * Resolve date range bounds from preset or custom dates
     *
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    public function resolveDateRange(string $preset = 'this_month', ?string $from = null, ?string $to = null): array
    {
        $now = now();

        return match ($preset) {
            'all_time' => [
                Carbon::parse('2020-01-01')->startOfDay(),
                $now->copy()->endOfDay(),
                'All Time',
            ],
            'today' => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
                'Today ('.$now->format('d M Y').')',
            ],
            'yesterday' => [
                $now->copy()->subDay()->startOfDay(),
                $now->copy()->subDay()->endOfDay(),
                'Yesterday ('.$now->copy()->subDay()->format('d M Y').')',
            ],
            'this_week' => [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
                'This Week ('.$now->copy()->startOfWeek()->format('d M').' - '.$now->copy()->endOfWeek()->format('d M Y').')',
            ],
            'last_7_days' => [
                $now->copy()->subDays(6)->startOfDay(),
                $now->copy()->endOfDay(),
                'Last 7 Days',
            ],
            'this_month' => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                'This Month ('.$now->format('F Y').')',
            ],
            'last_month' => [
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth(),
                'Last Month ('.$now->copy()->subMonth()->format('F Y').')',
            ],
            'this_year' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
                'This Year ('.$now->format('Y').')',
            ],
            'custom' => [
                $from ? Carbon::parse($from)->startOfDay() : $now->copy()->subDays(30)->startOfDay(),
                $to ? Carbon::parse($to)->endOfDay() : $now->copy()->endOfDay(),
                'Custom Range ('.($from ?: 'Start').' to '.($to ?: 'Now').')',
            ],
            default => [
                $now->copy()->subDays(30)->startOfDay(),
                $now->copy()->endOfDay(),
                'Last 30 Days',
            ],
        };
    }

    /**
     * Build base query with filters applied
     */
    public function getFilteredCallsQuery(array $filters): Builder
    {
        [$start, $end] = $this->resolveDateRange(
            $filters['date_range'] ?? 'this_month',
            $filters['from_date'] ?? null,
            $filters['to_date'] ?? null
        );

        $query = Call::withoutGlobalScopes()
            ->with(['user.parent.parent', 'user.tariffPlan', 'caller', 'audio'])
            ->where(function (Builder $q) use ($start, $end) {
                $q->whereBetween('initiated_at', [$start, $end])
                    ->orWhere(function (Builder $sq) use ($start, $end) {
                        $sq->whereNull('initiated_at')
                            ->whereBetween('created_at', [$start, $end]);
                    });
            });

        if (! empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['caller_id'])) {
            $query->where('caller_id', (int) $filters['caller_id']);
        }

        if (! empty($filters['call_type']) && $filters['call_type'] !== 'all') {
            $query->where('type', $filters['call_type']);
        }

        return $query;
    }

    /**
     * Compute financial metrics for a single call accounting for Reseller (SP/SSP) hierarchy
     *
     * @return array{
     *     is_completed: bool,
     *     duration: int,
     *     pulses: int,
     *     client_paid: float,
     *     admin_revenue: float,
     *     gateway_cost: float,
     *     admin_profit: float,
     *     reseller_profit: float,
     *     is_reseller_call: bool,
     *     top_reseller: ?User
     * }
     */
    public function computeCallFinancials(Call $call, $plans = null, ?TariffPlan $defaultPlan = null): array
    {
        $user = $call->user;
        $dur = (float) $call->duration;
        $isCompleted = ($call->status === CallStatus::Completed) || ($dur > 0);

        if (! $isCompleted || ! $user || $dur <= 0) {
            return [
                'is_completed' => false,
                'duration' => 0,
                'pulses' => 0,
                'client_paid' => 0.0,
                'admin_revenue' => 0.0,
                'gateway_cost' => 0.0,
                'admin_profit' => 0.0,
                'reseller_profit' => 0.0,
                'is_reseller_call' => false,
                'top_reseller' => null,
            ];
        }

        if ($plans === null) {
            $plans = TariffPlan::all()->keyBy('id');
        }
        if ($defaultPlan === null) {
            $defaultPlan = TariffPlan::whereNull('user_id')->where('is_default', true)->first()
                ?? TariffPlan::whereNull('user_id')->first()
                ?? TariffPlan::where('is_default', true)->first();
        }

        // Admin gateway purchase rate always comes from system/gateway plan (where user_id is null)
        $gatewayPlan = $defaultPlan;
        if ($user->tariff_plan_id && isset($plans[$user->tariff_plan_id])) {
            $userPlan = $plans[$user->tariff_plan_id];
            if ($userPlan->user_id === null) {
                $gatewayPlan = $userPlan;
            }
        }

        $gatewayPulseDuration = (int) ($gatewayPlan?->pulse_duration ?: 30);
        $gatewayPurchaseRate = (float) ($gatewayPlan?->purchase_rate ?: 0.01);

        $clientPulseDuration = (int) ($user->pulse_duration ?: ($gatewayPlan?->pulse_duration ?: 30));
        $clientRate = (float) ($user->pulse_rate ?: ($gatewayPlan?->selling_rate ?: 0.25));
        $clientPulses = max(1, (int) ceil($dur / $clientPulseDuration));
        $clientPaid = (float) $call->cost > 0 ? (float) $call->cost : round($clientPulses * $clientRate, 4);

        // Find top-level parent directly under Super Admin
        $curr = $user;
        $topParent = null;
        while ($curr && $curr->parent_id) {
            $parent = $curr->parent;
            if (! $parent) {
                break;
            }
            $topParent = $parent;
            $curr = $parent;
        }

        $gatewayPulses = max(1, (int) ceil($dur / $gatewayPulseDuration));
        $costToAdmin = round($gatewayPulses * $gatewayPurchaseRate, 4);

        if ($topParent) {
            $spPulseDur = max(1, (int) ($topParent->pulse_duration ?: 30));
            $spPulses = max(1, (int) ceil($dur / $spPulseDur));
            $spRate = (float) ($topParent->pulse_rate ?: 0.06);
            $adminRevenue = round($spPulses * $spRate, 4);
            $resellerProfit = max(0.0, $clientPaid - $adminRevenue);

            if ($gatewayPurchaseRate >= $spRate) {
                $gatewayPurchaseRate = 0.01;
            }
            $costToAdmin = round($spPulses * $gatewayPurchaseRate, 4);

            return [
                'is_completed' => true,
                'duration' => (int) $dur,
                'pulses' => $spPulses,
                'client_paid' => $clientPaid,
                'admin_revenue' => $adminRevenue,
                'gateway_cost' => $costToAdmin,
                'admin_profit' => round($adminRevenue - $costToAdmin, 4),
                'reseller_profit' => round($resellerProfit, 4),
                'is_reseller_call' => true,
                'top_reseller' => $topParent,
            ];
        }

        // Direct Super Admin client
        return [
            'is_completed' => true,
            'duration' => (int) $dur,
            'pulses' => $clientPulses,
            'client_paid' => $clientPaid,
            'admin_revenue' => $clientPaid,
            'gateway_cost' => $costToAdmin,
            'admin_profit' => round($clientPaid - $costToAdmin, 4),
            'reseller_profit' => 0.0,
            'is_reseller_call' => false,
            'top_reseller' => null,
        ];
    }

    /**
     * Compute high-level executive financial metrics
     */
    public function getFinancialSummary(array $filters, ?Collection $cachedCalls = null): array
    {
        [$start, $end] = $this->resolveDateRange(
            $filters['date_range'] ?? 'this_month',
            $filters['from_date'] ?? null,
            $filters['to_date'] ?? null
        );

        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $calls = $cachedCalls ?? $this->getFilteredCallsQuery($filters)->get();

        $totalCalls = $calls->count();
        $completedCalls = 0;
        $failedCalls = 0;
        $totalDuration = 0;
        $totalPulses = 0;
        $totalSales = 0.0;
        $totalPurchaseCost = 0.0;
        $totalRetailSales = 0.0;
        $totalResellerProfit = 0.0;

        foreach ($calls as $call) {
            $fin = $this->computeCallFinancials($call, $plans, $defaultPlan);

            if ($fin['is_completed']) {
                $completedCalls++;
                $totalDuration += $fin['duration'];
                $totalPulses += $fin['pulses'];
                $totalSales += $fin['admin_revenue'];
                $totalPurchaseCost += $fin['gateway_cost'];
                $totalRetailSales += $fin['client_paid'];
                $totalResellerProfit += $fin['reseller_profit'];
            } else {
                $failedCalls++;
            }
        }

        $netProfit = $totalSales - $totalPurchaseCost;
        $profitMargin = $totalSales > 0 ? round(($netProfit / $totalSales) * 100, 2) : 0.0;
        $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 2) : 0.0;

        // Deposits / recharge query in same timeframe
        $depositsQuery = Deposit::whereBetween('created_at', [$start, $end]);
        if (! empty($filters['user_id'])) {
            $depositsQuery->where('user_id', (int) $filters['user_id']);
        }
        $totalDeposits = (float) $depositsQuery->where('status', 'approved')->sum('amount');

        return [
            'total_calls' => $totalCalls,
            'completed_calls' => $completedCalls,
            'failed_calls' => $failedCalls,
            'asr' => $asr,
            'total_duration_sec' => (int) $totalDuration,
            'total_duration_formatted' => $this->formatDuration((int) $totalDuration),
            'total_pulses' => $totalPulses,
            'total_sales' => round($totalSales, 2),
            'total_purchase_cost' => round($totalPurchaseCost, 2),
            'net_profit' => round($netProfit, 2),
            'is_profit' => $netProfit >= 0,
            'profit_margin' => $profitMargin,
            'retail_sales' => round($totalRetailSales, 2),
            'reseller_profit' => round($totalResellerProfit, 2),
            'total_deposits' => round($totalDeposits, 2),
            'date_label' => $this->resolveDateRange(
                $filters['date_range'] ?? 'this_month',
                $filters['from_date'] ?? null,
                $filters['to_date'] ?? null
            )[2],
        ];
    }

    /**
     * Get chart timeseries (Sales, Cost, Profit by day)
     */
    public function getDailyChartData(array $filters, ?Collection $cachedCalls = null): array
    {
        [$start, $end] = $this->resolveDateRange(
            $filters['date_range'] ?? 'this_month',
            $filters['from_date'] ?? null,
            $filters['to_date'] ?? null
        );

        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $calls = $cachedCalls ?? $this->getFilteredCallsQuery($filters)->get();

        $dailyStats = [];
        $cursor = $start->copy()->startOfDay();
        $endDay = $end->copy()->startOfDay();
        $maxDays = 366;
        $dayCount = 0;

        while ($cursor->lte($endDay) && $dayCount < $maxDays) {
            $key = $cursor->format('Y-m-d');
            $dailyStats[$key] = [
                'date' => $cursor->format('d M'),
                'sales' => 0.0,
                'cost' => 0.0,
                'profit' => 0.0,
                'calls' => 0,
            ];
            $cursor = $cursor->addDay();
            $dayCount++;
        }

        foreach ($calls as $call) {
            $date = Carbon::parse($call->initiated_at ?: $call->created_at)->format('Y-m-d');
            if (! isset($dailyStats[$date])) {
                continue;
            }

            $dailyStats[$date]['calls']++;

            $fin = $this->computeCallFinancials($call, $plans, $defaultPlan);
            if ($fin['is_completed']) {
                $dailyStats[$date]['sales'] += $fin['admin_revenue'];
                $dailyStats[$date]['cost'] += $fin['gateway_cost'];
                $dailyStats[$date]['profit'] += $fin['admin_profit'];
            }
        }

        $labels = [];
        $salesData = [];
        $costData = [];
        $profitData = [];

        foreach ($dailyStats as $d) {
            $labels[] = $d['date'];
            $salesData[] = round($d['sales'], 2);
            $costData[] = round($d['cost'], 2);
            $profitData[] = round($d['profit'], 2);
        }

        return [
            'labels' => $labels,
            'sales' => $salesData,
            'cost' => $costData,
            'profit' => $profitData,
        ];
    }

    /**
     * Get detailed call-by-call ledger formatted in tabular columns
     */
    public function getDetailedCallLedger(
        array $filters,
        int $perPage = 25,
        int $page = 1,
        string $search = '',
        string $statusFilter = 'all'
    ): array {
        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $query = $this->getFilteredCallsQuery($filters);

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if (mb_trim($search) !== '') {
            $term = mb_trim($search);
            $query->where(function (Builder $q) use ($term) {
                $q->where('phone_number', 'like', "%{$term}%");
                if (is_numeric($term)) {
                    $q->orWhere('id', (int) $term);
                }
                $q->orWhereHas('user', function (Builder $uq) use ($term) {
                    $uq->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
                $q->orWhereHas('caller', function (Builder $cq) use ($term) {
                    $cq->where('caller_name', 'like', "%{$term}%")
                        ->orWhere('caller_number', 'like', "%{$term}%");
                });
            });
        }

        $totalCount = (clone $query)->count();
        $lastPage = max(1, (int) ceil($totalCount / $perPage));
        $currentPage = min($lastPage, max(1, $page));

        $paginatedCalls = $query
            ->orderBy('id', 'desc')
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get();

        $items = [];
        $subtotalSales = 0.0;
        $subtotalCost = 0.0;
        $subtotalProfit = 0.0;

        foreach ($paginatedCalls as $call) {
            $user = $call->user;
            $plan = ($user && $user->tariff_plan_id && isset($plans[$user->tariff_plan_id]))
                ? $plans[$user->tariff_plan_id]
                : $defaultPlan;

            $fin = $this->computeCallFinancials($call, $plans, $defaultPlan);
            $dur = (float) $call->duration;
            $pulseDuration = (int) ($plan?->pulse_duration ?: ($user?->pulse_duration ?: 30));
            $purchaseRate = (float) ($plan?->purchase_rate ?: 0.01);
            $sellingRate = (float) ($user?->pulse_rate ?: ($plan?->selling_rate ?: 0.25));

            $pulses = $fin['pulses'];
            $sale = $fin['admin_revenue'];
            $cost = $fin['gateway_cost'];
            $profit = $fin['admin_profit'];
            $margin = $sale > 0 ? round(($profit / $sale) * 100, 2) : 0.0;

            $subtotalSales += $sale;
            $subtotalCost += $cost;
            $subtotalProfit += $profit;

            $items[] = [
                'id' => $call->id,
                'datetime' => Carbon::parse($call->initiated_at ?: $call->created_at)->format('d M Y, h:i A'),
                'customer_name' => $user?->name ?? 'Direct System',
                'customer_email' => $user?->email ?? '-',
                'customer_phone' => $user?->phone ?? '-',
                'plan_name' => $plan?->name ?? 'Standard',
                'destination' => (string) $call->phone_number,
                'caller_name' => $call->caller?->caller_name ?? 'N/A',
                'caller_number' => $call->caller?->caller_number ?? 'N/A',
                'trunk' => $call->caller?->trunk_name ?? 'Default Gateway',
                'duration_sec' => (int) $dur,
                'duration_formatted' => $this->formatDuration((int) $dur),
                'pulse_duration' => $pulseDuration,
                'pulses' => $pulses,
                'purchase_rate' => $purchaseRate,
                'selling_rate' => $sellingRate,
                'purchase_cost' => round($cost, 4),
                'sale_amount' => round($sale, 4),
                'profit' => round($profit, 4),
                'margin' => $margin,
                'is_profit' => $profit >= 0,
                'status' => $call->status instanceof CallStatus ? $call->status->value : (string) $call->status,
            ];
        }

        return [
            'items' => $items,
            'total' => $totalCount,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'from' => $totalCount > 0 ? (($currentPage - 1) * $perPage) + 1 : 0,
            'to' => min($totalCount, $currentPage * $perPage),
            'page_sales' => round($subtotalSales, 2),
            'page_cost' => round($subtotalCost, 2),
            'page_profit' => round($subtotalProfit, 2),
            'page_margin' => $subtotalSales > 0 ? round(($subtotalProfit / $subtotalSales) * 100, 2) : 0.0,
        ];
    }

    /**
     * Get customer-wise detailed breakdown table
     */
    public function getCustomerBreakdown(array $filters, ?Collection $cachedCalls = null): Collection
    {
        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $calls = $cachedCalls ?? $this->getFilteredCallsQuery($filters)->get();

        $byUser = $calls->groupBy('user_id');
        $results = collect();

        foreach ($byUser as $userId => $userCalls) {
            $user = $userCalls->first()->user;
            if (! $user) {
                continue;
            }

            $plan = ($user->tariff_plan_id && isset($plans[$user->tariff_plan_id]))
                ? $plans[$user->tariff_plan_id]
                : $defaultPlan;

            $pulseDuration = (int) ($plan?->pulse_duration ?: ($user->pulse_duration ?: 30));
            $purchaseRate = (float) ($plan?->purchase_rate ?: 0.17);
            $sellingRate = (float) ($plan?->selling_rate ?: ($user->pulse_rate ?: 0.29));

            $totalCalls = $userCalls->count();
            $completedCalls = 0;
            $failedCalls = 0;
            $totalDuration = 0;
            $totalPulses = 0;
            $totalSales = 0.0;
            $totalCost = 0.0;

            foreach ($userCalls as $c) {
                $fin = $this->computeCallFinancials($c, $plans, $defaultPlan);
                if ($fin['is_completed']) {
                    $completedCalls++;
                    $totalDuration += $fin['duration'];
                    $totalPulses += $fin['pulses'];
                    $totalSales += $fin['admin_revenue'];
                    $totalCost += $fin['gateway_cost'];
                } else {
                    $failedCalls++;
                }
            }

            $profit = $totalSales - $totalCost;
            $margin = $totalSales > 0 ? round(($profit / $totalSales) * 100, 2) : 0.0;
            $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;

            $results->push([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? 'N/A',
                'plan_name' => $plan?->name ?? 'Standard Plan',
                'pulse_duration' => $pulseDuration,
                'purchase_rate' => $purchaseRate,
                'selling_rate' => $sellingRate,
                'total_calls' => $totalCalls,
                'completed_calls' => $completedCalls,
                'failed_calls' => $failedCalls,
                'asr' => $asr,
                'total_duration' => $this->formatDuration((int) $totalDuration),
                'total_pulses' => $totalPulses,
                'sales' => round($totalSales, 2),
                'cost' => round($totalCost, 2),
                'profit' => round($profit, 2),
                'margin' => $margin,
                'is_profit' => $profit >= 0,
            ]);
        }

        return $results->sortByDesc('sales')->values();
    }

    /**
     * Get day-by-day table breakdown
     */
    public function getDailyBreakdown(array $filters, ?Collection $cachedCalls = null): Collection
    {
        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $calls = $cachedCalls ?? $this->getFilteredCallsQuery($filters)->get();

        $grouped = $calls->groupBy(function ($c) {
            return Carbon::parse($c->initiated_at ?: $c->created_at)->format('Y-m-d');
        });

        $results = collect();

        foreach ($grouped as $dateStr => $dayCalls) {
            $totalCalls = $dayCalls->count();
            $completedCalls = 0;
            $totalDuration = 0;
            $totalPulses = 0;
            $totalSales = 0.0;
            $totalCost = 0.0;

            foreach ($dayCalls as $c) {
                if ($c->status === CallStatus::Completed || (float) $c->duration > 0) {
                    $completedCalls++;
                    $dur = (float) $c->duration;
                    $totalDuration += $dur;

                    $user = $c->user;
                    $plan = ($user && $user->tariff_plan_id && isset($plans[$user->tariff_plan_id]))
                        ? $plans[$user->tariff_plan_id]
                        : $defaultPlan;

                    $pulseDuration = (int) ($plan?->pulse_duration ?: ($user?->pulse_duration ?: 30));
                    $purchaseRate = (float) ($plan?->purchase_rate ?: 0.17);
                    $sellingRate = (float) ($plan?->selling_rate ?: ($user?->pulse_rate ?: 0.29));

                    $pulses = max(1, (int) ceil($dur / $pulseDuration));
                    $totalPulses += $pulses;

                    $sale = (float) $c->cost ?: round($pulses * $sellingRate, 4);
                    $cost = round($pulses * $purchaseRate, 4);

                    $totalSales += $sale;
                    $totalCost += $cost;
                }
            }

            $profit = $totalSales - $totalCost;
            $margin = $totalSales > 0 ? round(($profit / $totalSales) * 100, 2) : 0.0;
            $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;

            $results->push([
                'date_key' => $dateStr,
                'date_formatted' => Carbon::parse($dateStr)->format('d M Y (D)'),
                'total_calls' => $totalCalls,
                'completed_calls' => $completedCalls,
                'asr' => $asr,
                'duration' => $this->formatDuration((int) $totalDuration),
                'pulses' => $totalPulses,
                'cost' => round($totalCost, 2),
                'sales' => round($totalSales, 2),
                'profit' => round($profit, 2),
                'margin' => $margin,
                'is_profit' => $profit >= 0,
            ]);
        }

        return $results->sortByDesc('date_key')->values();
    }

    /**
     * Get trunk / caller ID breakdown table
     */
    public function getTrunkBreakdown(array $filters, ?Collection $cachedCalls = null): Collection
    {
        $defaultPlan = TariffPlan::where('is_default', true)->first();
        $plans = TariffPlan::all()->keyBy('id');

        $calls = $cachedCalls ?? $this->getFilteredCallsQuery($filters)->get();

        $byCaller = $calls->groupBy('caller_id');
        $results = collect();

        foreach ($byCaller as $callerId => $callerCalls) {
            $caller = $callerCalls->first()->caller;
            $callerName = $caller ? "{$caller->caller_name} ({$caller->caller_number})" : 'Direct / Unassigned';

            $totalCalls = $callerCalls->count();
            $completedCalls = 0;
            $totalDuration = 0;
            $totalSales = 0.0;
            $totalCost = 0.0;
            $totalPulses = 0;

            foreach ($callerCalls as $c) {
                if ($c->status === CallStatus::Completed || (float) $c->duration > 0) {
                    $completedCalls++;
                    $dur = (float) $c->duration;
                    $totalDuration += $dur;

                    $user = $c->user;
                    $plan = ($user && $user->tariff_plan_id && isset($plans[$user->tariff_plan_id]))
                        ? $plans[$user->tariff_plan_id]
                        : $defaultPlan;

                    $pulseDuration = (int) ($plan?->pulse_duration ?: 30);
                    $purchaseRate = (float) ($plan?->purchase_rate ?: 0.17);
                    $sellingRate = (float) ($plan?->selling_rate ?: 0.29);

                    $pulses = max(1, (int) ceil($dur / $pulseDuration));
                    $totalPulses += $pulses;
                    $sale = (float) $c->cost ?: round($pulses * $sellingRate, 4);
                    $cost = round($pulses * $purchaseRate, 4);

                    $totalSales += $sale;
                    $totalCost += $cost;
                }
            }

            $profit = $totalSales - $totalCost;
            $margin = $totalSales > 0 ? round(($profit / $totalSales) * 100, 2) : 0.0;

            $results->push([
                'caller_id' => $callerId,
                'name' => $callerName,
                'trunk' => $caller?->trunk_name ?? 'N/A',
                'total_calls' => $totalCalls,
                'completed_calls' => $completedCalls,
                'duration' => $this->formatDuration((int) $totalDuration),
                'pulses' => $totalPulses,
                'sales' => round($totalSales, 2),
                'cost' => round($totalCost, 2),
                'profit' => round($profit, 2),
                'margin' => $margin,
                'is_profit' => $profit >= 0,
            ]);
        }

        return $results->sortByDesc('sales')->values();
    }

    /**
     * Generate CSV export with detailed call records and summary
     */
    /**
     * Compute all-time high level financial summary
     */
    public function getAllTimeSummary(): array
    {
        return Cache::remember('reporting_all_time_summary', 120, function () {
            $defaultPlan = TariffPlan::where('is_default', true)->first();
            $plans = TariffPlan::all()->keyBy('id');

            $calls = Call::withoutGlobalScopes()
                ->with(['user.parent.parent', 'user.tariffPlan'])
                ->where(function ($q) {
                    $q->where('status', CallStatus::Completed)
                        ->orWhere('duration', '>', 0);
                })
                ->get();

            $allRevenue = 0.0;
            $allCost = 0.0;
            $allRetail = 0.0;
            $allResellerProfit = 0.0;
            $allCalls = $calls->count();

            foreach ($calls as $call) {
                $fin = $this->computeCallFinancials($call, $plans, $defaultPlan);
                if ($fin['is_completed']) {
                    $allRevenue += $fin['admin_revenue'];
                    $allCost += $fin['gateway_cost'];
                    $allRetail += $fin['client_paid'];
                    $allResellerProfit += $fin['reseller_profit'];
                }
            }

            $allProfit = $allRevenue - $allCost;
            $allMargin = $allRevenue > 0 ? round(($allProfit / $allRevenue) * 100, 2) : 0.0;

            return [
                'total_revenue' => round($allRevenue, 2),
                'total_cost' => round($allCost, 2),
                'total_profit' => round($allProfit, 2),
                'is_profit' => $allProfit >= 0,
                'margin' => $allMargin,
                'retail_sales' => round($allRetail, 2),
                'reseller_profit' => round($allResellerProfit, 2),
                'total_calls' => $allCalls,
            ];
        });
    }

    public function exportCsv(array $filters): StreamedResponse
    {
        $summary = $this->getFinancialSummary($filters);
        $customers = $this->getCustomerBreakdown($filters);
        $ledger = $this->getDetailedCallLedger($filters, 5000, 1)['items'];
        $fileName = 'financial_profit_loss_report_'.now()->format('Y_m_d_His').'.csv';

        return response()->streamDownload(function () use ($summary, $customers, $ledger) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['=== ADVANCED PROFIT & LOSS FINANCIAL REPORT ===']);
            fputcsv($handle, ['Report Timeframe', $summary['date_label']]);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);

            // Summary metrics
            fputcsv($handle, ['--- EXECUTIVE SUMMARY ---']);
            fputcsv($handle, ['Total Sales Revenue (BDT)', $summary['total_sales']]);
            fputcsv($handle, ['Total Purchase Cost (BDT)', $summary['total_purchase_cost']]);
            fputcsv($handle, ['Net Profit / Loss (BDT)', $summary['net_profit']]);
            fputcsv($handle, ['Profit Margin (%)', $summary['profit_margin'].'%']);
            fputcsv($handle, ['Total Calls Placed', $summary['total_calls']]);
            fputcsv($handle, ['Completed Calls', $summary['completed_calls']]);
            fputcsv($handle, ['Answer Seizure Ratio (ASR)', $summary['asr'].'%']);
            fputcsv($handle, ['Total Billable Duration', $summary['total_duration_formatted']]);
            fputcsv($handle, ['Total Pulses Consumed', $summary['total_pulses']]);
            fputcsv($handle, ['Total Recharge / Deposits', $summary['total_deposits']]);
            fputcsv($handle, []);

            // Detailed Call Ledger
            fputcsv($handle, ['--- DETAILED CALL-BY-CALL PROFIT & LOSS LEDGER ---']);
            fputcsv($handle, [
                'Call ID',
                'Date & Time',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'Tariff Plan',
                'Destination Phone',
                'Caller Name',
                'Caller Number',
                'Gateway / Trunk',
                'Duration (Sec)',
                'Pulse Duration (Sec)',
                'Billable Pulses',
                'Vendor Rate (BDT/Pulse)',
                'Vendor Cost (BDT)',
                'Selling Rate (BDT/Pulse)',
                'Client Revenue (BDT)',
                'Net Profit (BDT)',
                'Margin (%)',
                'Status',
            ]);

            foreach ($ledger as $row) {
                fputcsv($handle, [
                    $row['id'],
                    $row['datetime'],
                    $row['customer_name'],
                    $row['customer_email'],
                    $row['customer_phone'],
                    $row['plan_name'],
                    $row['destination'],
                    $row['caller_name'],
                    $row['caller_number'],
                    $row['trunk'],
                    $row['duration_sec'],
                    $row['pulse_duration'],
                    $row['pulses'],
                    $row['purchase_rate'],
                    $row['purchase_cost'],
                    $row['selling_rate'],
                    $row['sale_amount'],
                    $row['profit'],
                    $row['margin'].'%',
                    $row['status'],
                ]);
            }

            fputcsv($handle, []);

            // Customer breakdown
            fputcsv($handle, ['--- CUSTOMER PROFITABILITY BREAKDOWN ---']);
            fputcsv($handle, [
                'Customer ID',
                'Customer Name',
                'Email',
                'Phone',
                'Tariff Plan',
                'Total Calls',
                'Completed Calls',
                'ASR (%)',
                'Total Duration',
                'Total Pulses',
                'Sales Amount (BDT)',
                'Purchase Cost (BDT)',
                'Net Profit (BDT)',
                'Profit Margin (%)',
            ]);

            foreach ($customers as $c) {
                fputcsv($handle, [
                    $c['user_id'],
                    $c['name'],
                    $c['email'],
                    $c['phone'],
                    $c['plan_name'],
                    $c['total_calls'],
                    $c['completed_calls'],
                    $c['asr'].'%',
                    $c['total_duration'],
                    $c['total_pulses'],
                    $c['sales'],
                    $c['cost'],
                    $c['profit'],
                    $c['margin'].'%',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    private function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}s";
        }

        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        if ($minutes < 60) {
            return "{$minutes}m {$remainingSeconds}s";
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return "{$hours}h {$remainingMinutes}m";
    }
}
