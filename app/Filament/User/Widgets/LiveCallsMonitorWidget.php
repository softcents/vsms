<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Models\Call;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class LiveCallsMonitorWidget extends Widget
{
    protected string $view = 'filament.user.widgets.live-calls-monitor-widget';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    /**
     * Auto-poll every 5 seconds for live real-time updates
     */
    protected ?string $pollingInterval = '5s';

    public function getMonitorData(): array
    {
        $userId = Auth::id();
        if (! $userId) {
            return [
                'live_active' => 0,
                'connected' => 0,
                'processing' => 0,
                'pending' => 0,
                'scheduled' => 0,
                'failed' => 0,
                'active_calls' => collect(),
            ];
        }

        $row = DB::selectOne("
            SELECT
                COUNT(CASE WHEN status IN ('initiated', 'processing') THEN 1 END) as live_active,
                COUNT(CASE WHEN status = 'completed' OR duration > 0 THEN 1 END) as connected,
                COUNT(CASE WHEN status = 'processing' THEN 1 END) as processing,
                COUNT(CASE WHEN status = 'pending' AND (scheduled_at IS NULL OR scheduled_at <= NOW()) THEN 1 END) as pending,
                COUNT(CASE WHEN scheduled_at > NOW() THEN 1 END) as scheduled_calls,
                COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed,
                (SELECT COUNT(*) FROM campaigns WHERE user_id = :u1 AND scheduled_at > NOW()) as scheduled_broadcasts,
                (SELECT COUNT(*) FROM ivr_campaigns WHERE user_id = :u2 AND scheduled_at > NOW()) as scheduled_ivrs
            FROM calls
            WHERE user_id = :u3
        ", ['u1' => $userId, 'u2' => $userId, 'u3' => $userId]);

        $liveActive = (int) ($row->live_active ?? 0);
        $connected = (int) ($row->connected ?? 0);
        $processing = (int) ($row->processing ?? 0);
        $pending = (int) ($row->pending ?? 0);
        $scheduledCalls = (int) ($row->scheduled_calls ?? 0);
        $scheduledBroadcasts = (int) ($row->scheduled_broadcasts ?? 0);
        $scheduledIvrs = (int) ($row->scheduled_ivrs ?? 0);
        $scheduledTotal = $scheduledCalls + $scheduledBroadcasts + $scheduledIvrs;
        $failed = (int) ($row->failed ?? 0);

        // Fetch active calls list if there are live active calls
        $activeCalls = ($liveActive > 0)
            ? Call::withoutGlobalScopes()
                ->where('user_id', $userId)
                ->whereIn('status', ['initiated', 'processing'])
                ->with(['caller', 'audio'])
                ->latest('updated_at')
                ->limit(6)
                ->get()
            : collect();

        return [
            'live_active' => $liveActive,
            'connected' => $connected,
            'processing' => $processing,
            'pending' => $pending,
            'scheduled' => $scheduledTotal,
            'failed' => $failed,
            'active_calls' => $activeCalls,
        ];
    }

    public function getViewData(): array
    {
        return $this->getMonitorData();
    }
}
