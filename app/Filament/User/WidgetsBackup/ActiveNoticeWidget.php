<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Models\Notice;
use Filament\Widgets\Widget;

final class ActiveNoticeWidget extends Widget
{
    protected string $view = 'filament.widgets.active-notice-widget';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = -10;

    public function getViewData(): array
    {
        $user = auth()->user();
        if (! $user) {
            return [
                'notices' => [],
                'isLowBalance' => false,
                'sp' => null,
            ];
        }

        return [
            'user' => $user,
            'isLowBalance' => $user->isLowBalance(),
            'sp' => $user->parent,
            'notices' => Notice::active()
                ->forUser($user)
                ->latest('id')
                ->take(3)
                ->get(),
        ];
    }
}
