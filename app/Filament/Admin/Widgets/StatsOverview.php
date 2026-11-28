<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\UserType;
use App\Filament\Admin\Pages\FinancialReport;
use App\Models\Call;
use App\Models\User;
use App\Services\ReportingService;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use LaraZeus\Tabler\Tabler;

final class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected ?string $pollingInterval = null;

    protected static bool $isLazy = true;

    public function getColumns(): int|array|null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'md' => 2,
            'lg' => 3,
            'xl' => 3,
        ];
    }

    protected function getStats(): array
    {
        $dateRange = $this->filters['date_range'] ?? 'this_month';
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $filters = [
            'date_range' => $dateRange,
            'from_date' => $startDate,
            'to_date' => $endDate,
        ];

        $service = app(ReportingService::class);
        $summary = $service->getFinancialSummary($filters);
        $allTime = $service->getAllTimeSummary();
        $chartData = $service->getDailyChartData($filters);
        $sparkline = $chartData['profit'] ?? [];

        $dateLabel = $summary['date_label'];
        $userBalance = User::whereType(UserType::User)->sum('balance');

        return [
            Stat::make('Net Profit', Number::currency((float) $summary['net_profit'], 'BDT'))
                ->description($dateLabel.' | Margin: '.$summary['profit_margin'].'% (All Time: '.Number::currency((float) $allTime['total_profit'], 'BDT').')')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($sparkline)
                ->color($summary['is_profit'] ? 'success' : 'danger')
                ->icon(Tabler::Cash)
                ->url(FinancialReport::getUrl()),

            Stat::make('Admin Revenue', Number::currency((float) $summary['total_sales'], 'BDT'))
                ->description($dateLabel.' wholesale/retail | All Time: '.Number::currency((float) $allTime['total_revenue'], 'BDT'))
                ->icon(Tabler::Businessplan)
                ->color('info')
                ->url(FinancialReport::getUrl()),

            Stat::make('Reseller Profit', Number::currency((float) $summary['reseller_profit'], 'BDT'))
                ->description($dateLabel.' SP profit | Retail Turnover: '.Number::currency((float) $summary['retail_sales'], 'BDT'))
                ->icon(Tabler::BuildingStore)
                ->color('warning')
                ->url(FinancialReport::getUrl()),

            Stat::make('Total User Balance', Number::currency((float) $userBalance, 'BDT'))
                ->description('Balance across all wallets')
                ->icon(Tabler::Wallet),

            Stat::make('Calls ('.$summary['total_calls'].')', $summary['completed_calls'].' Completed')
                ->description($dateLabel.' | ASR: '.$summary['asr'].'% (Total: '.Call::count().')')
                ->icon(Tabler::PhoneCalling),

            Stat::make('Total Users & Resellers', (string) User::count())
                ->description(User::whereType(UserType::Sp)->count().' SPs | '.User::whereType(UserType::Ssp)->count().' SSPs | '.User::whereType(UserType::User)->count().' Users')
                ->icon(Tabler::Users),
        ];
    }
}
