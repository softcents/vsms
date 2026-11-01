<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use Filament\Widgets\ChartWidget;

final class CampaignStatusChart extends ChartWidget
{
    protected ?string $heading = 'Campaign Status Distribution';

    protected static ?int $sort = 7;

    protected function getData(): array
    {
        $statuses = [
            CampaignStatus::Finished,
            CampaignStatus::Failed,
            CampaignStatus::Paused,
            CampaignStatus::Processing,
            CampaignStatus::Pending,
        ];

        $colors = [
            CampaignStatus::Finished->value => '#16a34a',
            CampaignStatus::Failed->value => '#dc2626',
            CampaignStatus::Paused->value => '#ca8a04',
            CampaignStatus::Processing->value => '#2563eb',
            CampaignStatus::Pending->value => '#9333ea',
        ];

        $counts = Campaign::query()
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
                    'label' => 'Campaigns',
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
