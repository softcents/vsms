<?php

declare(strict_types=1);

namespace App\Filament\Sp\Widgets;

use App\Models\Notice;
use Filament\Widgets\Widget;

final class ActiveNoticeWidget extends Widget
{
    protected string $view = 'filament.widgets.active-notice-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -10;

    public function getViewData(): array
    {
        return [
            'notices' => Notice::active()
                ->whereIn('target_audience', ['all', 'resellers'])
                ->latest('id')
                ->take(3)
                ->get(),
        ];
    }
}
