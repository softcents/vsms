<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Enums\CallStatus;
use App\Models\Call;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

final class CallsPerDayChart extends ChartWidget
{
    public ?string $filter = 'week';

    protected ?string $heading = 'Voice SMS Traffic Trend (Answered vs Total)';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'Last 7 Days',
            'month' => 'Last Month',
            'year' => 'This Year',
        ];
    }

    protected function getData(): array
    {
        $userId = auth()->id();
        $activeFilter = $this->filter;

        $baseQuery = Call::withoutGlobalScopes()->where('user_id', $userId);
        $completedQuery = Call::withoutGlobalScopes()->where('user_id', $userId)->where('status', CallStatus::Completed->value);

        [$start, $end, $per] = match ($activeFilter) {
            'today' => [now()->startOfDay(), now()->endOfDay(), 'perHour'],
            'week' => [now()->subDays(6)->startOfDay(), now()->endOfDay(), 'perDay'],
            'month' => [now()->subMonth()->startOfDay(), now()->endOfDay(), 'perDay'],
            'year' => [now()->startOfYear(), now()->endOfDay(), 'perMonth'],
            default => [now()->subDays(6)->startOfDay(), now()->endOfDay(), 'perDay'],
        };

        $trendTotal = match ($per) {
            'perHour' => Trend::model(Call::class)->query($baseQuery)->between($start, $end)->perHour()->count(),
            'perDay' => Trend::model(Call::class)->query($baseQuery)->between($start, $end)->perDay()->count(),
            'perMonth' => Trend::model(Call::class)->query($baseQuery)->between($start, $end)->perMonth()->count(),
        };

        $trendCompleted = match ($per) {
            'perHour' => Trend::model(Call::class)->query($completedQuery)->between($start, $end)->perHour()->count(),
            'perDay' => Trend::model(Call::class)->query($completedQuery)->between($start, $end)->perDay()->count(),
            'perMonth' => Trend::model(Call::class)->query($completedQuery)->between($start, $end)->perMonth()->count(),
        };

        return [
            'datasets' => [
                [
                    'label' => 'Connected (Answered)',
                    'data' => $trendCompleted->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Total Dialed',
                    'data' => $trendTotal->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'transparent',
                    'borderDash' => [4, 4],
                    'tension' => 0.3,
                ],
            ],
            'labels' => $trendTotal->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
