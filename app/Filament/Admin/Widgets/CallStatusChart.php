<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\CallStatus;
use App\Models\Call;
use Filament\Widgets\ChartWidget;

final class CallStatusChart extends ChartWidget
{
    protected ?string $heading = 'Call Status Distribution';

    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $statuses = [
            CallStatus::Completed,
            CallStatus::Failed,
            CallStatus::Pending,
            CallStatus::Processing,
            CallStatus::Initiated,
        ];

        $colors = [
            CallStatus::Completed->value => '#16a34a',
            CallStatus::Failed->value => '#dc2626',
            CallStatus::Pending->value => '#ca8a04',
            CallStatus::Processing->value => '#2563eb',
            CallStatus::Initiated->value => '#9333ea',
        ];

        $counts = Call::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $values = collect($statuses)
            ->map(fn ($status) => (int) ($counts[$status->value] ?? 0))
            ->values()
            ->all();

        $empty = array_sum($values) === 0;

        return [
            'datasets' => [
                [
                    'label' => 'Calls',
                    'data' => $empty ? [1, 1, 1, 1, 1] : $values,
                    'backgroundColor' => collect($statuses)
                        ->map(fn ($status) => $colors[$status->value])
                        ->values()
                        ->all(),
                    'borderWidth' => 0,
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => collect($statuses)
                ->map(fn ($status, $i) => $status->getLabel().' ('.$values[$i].')')
                ->values()
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
