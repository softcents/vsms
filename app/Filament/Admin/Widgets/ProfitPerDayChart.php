<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Services\ReportingService;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

final class ProfitPerDayChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Daily Profit & Revenue';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $activeFilter = $this->filters['date_range'] ?? 'this_month';
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $service = app(ReportingService::class);
        $chartData = $service->getDailyChartData([
            'date_range' => $activeFilter,
            'from_date' => $startDate,
            'to_date' => $endDate,
        ]);

        return [
            'datasets' => [
                [
                    'label' => 'Net Profit (BDT)',
                    'data' => $chartData['profit'] ?? [],
                    'backgroundColor' => '#16a34a', // Emerald/Green-600
                    'borderColor' => '#16a34a',
                ],
                [
                    'label' => 'Admin Revenue (BDT)',
                    'data' => $chartData['sales'] ?? [],
                    'backgroundColor' => '#2563eb', // Blue-600
                    'borderColor' => '#2563eb',
                ],
            ],
            'labels' => $chartData['labels'] ?? [],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
