<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

final class DashboardQuickActionsWidget extends Widget
{
    protected string $view = 'filament.user.widgets.dashboard-quick-actions-widget';

    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    public function getViewData(): array
    {
        /** @var User|null $user */
        $user = Auth::user();

        return [
            'user' => $user,
            'balance' => $user?->balance ?? 0.0,
            'currency' => 'BDT',
            'pulseRate' => $user?->effective_pulse_rate ?? $user?->pulse_rate ?? 0.0,
            'pulseDuration' => $user?->effective_pulse_duration ?? $user?->pulse_duration ?? 30,
        ];
    }
}
