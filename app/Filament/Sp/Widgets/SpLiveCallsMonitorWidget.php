<?php

declare(strict_types=1);

namespace App\Filament\Sp\Widgets;

use App\Models\Call;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

final class SpLiveCallsMonitorWidget extends Widget
{
    protected string $view = 'filament.sp.widgets.sp-live-calls-monitor-widget';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $pollingInterval = '10s';

    public function getMonitorData(): array
    {
        $sp = Auth::user();
        if (! $sp) {
            return [
                'active_channels' => 0,
                'talking_calls' => collect(),
                'total_clients' => 0,
            ];
        }

        $customerIds = $sp->customers()->pluck('id');

        $activeCalls = Call::withoutGlobalScopes()
            ->with(['user', 'caller'])
            ->whereIn('user_id', $customerIds)
            ->whereIn('status', ['processing', 'initiated'])
            ->latest('initiated_at')
            ->take(6)
            ->get();

        $activeChannelsCount = Call::withoutGlobalScopes()
            ->whereIn('user_id', $customerIds)
            ->whereIn('status', ['processing', 'initiated'])
            ->count();

        return [
            'active_channels' => $activeChannelsCount,
            'talking_calls' => $activeCalls,
            'total_clients' => $customerIds->count(),
        ];
    }

    public function getViewData(): array
    {
        return $this->getMonitorData();
    }
}
