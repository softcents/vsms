<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Models\Call;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

final class RecentCallsWidget extends Widget
{
    protected string $view = 'filament.user.widgets.recent-calls-widget';

    protected static ?int $sort = 8;

    protected int | string | array $columnSpan = 'full';

    public function getRecentCalls(): Collection
    {
        $userId = Auth::id();
        if (! $userId) {
            return collect();
        }

        return Call::withoutGlobalScopes()
            ->where('user_id', $userId)
            ->with(['caller', 'audio'])
            ->latest('created_at')
            ->limit(6)
            ->get();
    }

    public function formatDuration(int $seconds): string
    {
        $m = floor($seconds / 60);
        $s = $seconds % 60;
        return sprintf('%02d:%02d', $m, $s);
    }

    public function getViewData(): array
    {
        return [
            'calls' => $this->getRecentCalls(),
        ];
    }
}
