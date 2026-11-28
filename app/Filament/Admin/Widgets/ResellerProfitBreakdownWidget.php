<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\CallStatus;
use App\Enums\UserType;
use App\Models\Call;
use App\Models\TariffPlan;
use App\Models\User;
use App\Services\ReportingService;
use Carbon\Carbon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

final class ResellerProfitBreakdownWidget extends Widget
{
    use InteractsWithPageFilters;

    public string $activeTab = 'datewise'; // 'datewise' or 'summary'

    public string $search = '';

    protected string $view = 'filament.admin.widgets.reseller-profit-breakdown-widget';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function getViewData(): array
    {
        $dateRange = $this->filters['date_range'] ?? 'this_month';
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $service = app(ReportingService::class);
        [$start, $end, $dateLabel] = $service->resolveDateRange($dateRange, $startDate, $endDate);

        $defaultPlan = TariffPlan::whereNull('user_id')->where('is_default', true)->first()
            ?? TariffPlan::whereNull('user_id')->first();
        $plans = TariffPlan::all()->keyBy('id');

        $sps = User::whereIn('type', [UserType::Sp, UserType::Ssp])
            ->with(['parent', 'customers'])
            ->get()
            ->keyBy('id');

        $allSpCustomerIds = [];
        foreach ($sps as $sp) {
            foreach ($sp->customers as $c) {
                $allSpCustomerIds[$c->id] = $sp->id;
            }
        }

        $calls = Call::withoutGlobalScopes()
            ->with(['user.parent.parent', 'user.tariffPlan'])
            ->whereIn('user_id', array_keys($allSpCustomerIds))
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('initiated_at', [$start, $end])
                    ->orWhere(function ($sq) use ($start, $end) {
                        $sq->whereNull('initiated_at')
                            ->whereBetween('created_at', [$start, $end]);
                    });
            })
            ->where(fn ($q) => $q->where('status', CallStatus::Completed)->orWhere('duration', '>', 0))
            ->orderByDesc('initiated_at')
            ->get();

        $dailyRows = [];
        $summaryRows = [];

        $totalRetailAll = 0.0;
        $totalWholesaleAll = 0.0;
        $totalResellerProfitAll = 0.0;
        $totalAdminProfitAll = 0.0;
        $totalCallsAll = 0;
        $totalPulsesAll = 0;

        foreach ($calls as $c) {
            $fin = $service->computeCallFinancials($c, $plans, $defaultPlan);
            if (! $fin['is_completed']) {
                continue;
            }

            $date = Carbon::parse($c->initiated_at ?: $c->created_at)->format('Y-m-d');
            $topReseller = $fin['top_reseller'];
            $user = $c->user;

            $subReseller = null;
            if ($user && $user->parent && $user->parent->type === UserType::Ssp) {
                $subReseller = $user->parent;
            }

            $resellerId = $topReseller ? $topReseller->id : 0;
            $resellerName = $topReseller ? $topReseller->name : 'Direct Superadmin';
            $resellerType = $topReseller ? mb_strtoupper($topReseller->type->value ?? 'SP') : 'ADMIN';

            // Key for Date-wise row
            $dateKey = $date.'_'.$resellerId.'_'.($subReseller?->id ?? 0);
            if (! isset($dailyRows[$dateKey])) {
                $dailyRows[$dateKey] = [
                    'date' => $date,
                    'date_formatted' => Carbon::parse($date)->format('d M Y (D)'),
                    'reseller_id' => $resellerId,
                    'reseller_name' => $resellerName,
                    'reseller_username' => $topReseller?->username,
                    'reseller_type' => $resellerType,
                    'sub_reseller_name' => $subReseller?->name,
                    'sub_reseller_username' => $subReseller?->username,
                    'calls_count' => 0,
                    'pulses' => 0,
                    'retail_sales' => 0.0,
                    'wholesale_to_admin' => 0.0,
                    'reseller_profit' => 0.0,
                    'admin_profit' => 0.0,
                ];
            }

            $dailyRows[$dateKey]['calls_count']++;
            $dailyRows[$dateKey]['pulses'] += $fin['pulses'];
            $dailyRows[$dateKey]['retail_sales'] += $fin['client_paid'];
            $dailyRows[$dateKey]['wholesale_to_admin'] += $fin['admin_revenue'];
            $dailyRows[$dateKey]['reseller_profit'] += $fin['reseller_profit'];
            $dailyRows[$dateKey]['admin_profit'] += $fin['admin_profit'];

            // Summary Key (Per Reseller / Sub-Reseller)
            $summaryKey = $resellerId.'_'.($subReseller?->id ?? 0);
            if (! isset($summaryRows[$summaryKey])) {
                $summaryRows[$summaryKey] = [
                    'reseller_id' => $resellerId,
                    'reseller_name' => $resellerName,
                    'reseller_username' => $topReseller?->username,
                    'reseller_type' => $resellerType,
                    'sub_reseller_name' => $subReseller?->name,
                    'sub_reseller_username' => $subReseller?->username,
                    'calls_count' => 0,
                    'pulses' => 0,
                    'retail_sales' => 0.0,
                    'wholesale_to_admin' => 0.0,
                    'reseller_profit' => 0.0,
                    'admin_profit' => 0.0,
                ];
            }

            $summaryRows[$summaryKey]['calls_count']++;
            $summaryRows[$summaryKey]['pulses'] += $fin['pulses'];
            $summaryRows[$summaryKey]['retail_sales'] += $fin['client_paid'];
            $summaryRows[$summaryKey]['wholesale_to_admin'] += $fin['admin_revenue'];
            $summaryRows[$summaryKey]['reseller_profit'] += $fin['reseller_profit'];
            $summaryRows[$summaryKey]['admin_profit'] += $fin['admin_profit'];

            $totalRetailAll += $fin['client_paid'];
            $totalWholesaleAll += $fin['admin_revenue'];
            $totalResellerProfitAll += $fin['reseller_profit'];
            $totalAdminProfitAll += $fin['admin_profit'];
            $totalCallsAll++;
            $totalPulsesAll += $fin['pulses'];
        }

        // Sort datewise by date descending
        krsort($dailyRows);

        // Sort summary by reseller profit descending
        usort($summaryRows, fn ($a, $b) => $b['reseller_profit'] <=> $a['reseller_profit']);

        $dailyList = array_values($dailyRows);
        $summaryList = $summaryRows;

        if (mb_trim($this->search) !== '') {
            $q = mb_strtolower(mb_trim($this->search));
            $dailyList = array_values(array_filter($dailyList, function ($r) use ($q) {
                return str_contains(mb_strtolower($r['reseller_name'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['reseller_username'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['sub_reseller_name'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['date'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['date_formatted'] ?? ''), $q);
            }));

            $summaryList = array_values(array_filter($summaryList, function ($r) use ($q) {
                return str_contains(mb_strtolower($r['reseller_name'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['reseller_username'] ?? ''), $q)
                    || str_contains(mb_strtolower($r['sub_reseller_name'] ?? ''), $q);
            }));
        }

        return [
            'dateLabel' => $dateLabel,
            'activeTab' => $this->activeTab,
            'search' => $this->search,
            'dailyRows' => $dailyList,
            'summaryRows' => $summaryList,
            'totals' => [
                'calls' => $totalCallsAll,
                'pulses' => $totalPulsesAll,
                'retail' => round($totalRetailAll, 2),
                'wholesale' => round($totalWholesaleAll, 2),
                'reseller_profit' => round($totalResellerProfitAll, 2),
                'admin_profit' => round($totalAdminProfitAll, 2),
                'margin' => $totalRetailAll > 0 ? round(($totalResellerProfitAll / $totalRetailAll) * 100, 1) : 0.0,
            ],
        ];
    }
}
