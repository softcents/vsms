<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Enums\CallStatus;
use App\Models\Campaign;
use App\Models\IvrCampaign;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

final class RecentCampaignsWidget extends Widget
{
    protected string $view = 'filament.user.widgets.recent-campaigns-widget';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function getRecentCampaigns(): Collection
    {
        $userId = Auth::id();
        if (! $userId) {
            return collect();
        }

        $list = collect();

        // 1. Bulk Broadcast Campaigns
        $broadcasts = Campaign::withoutGlobalScopes()
            ->where('user_id', $userId)
            ->with(['caller', 'audio'])
            ->withCount([
                'calls as total_count',
                'calls as completed_count' => fn ($q) => $q->where('status', CallStatus::Completed->value),
            ])
            ->withSum('calls as total_cost', 'cost')
            ->latest()
            ->limit(5)
            ->get();

        foreach ($broadcasts as $b) {
            $total = (int) ($b->total_count ?? 0);
            $completed = (int) ($b->completed_count ?? 0);
            $asr = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
            $statusStr = is_object($b->status) ? $b->status->value : (string) $b->status;

            $list->push((object) [
                'id' => $b->id,
                'title' => $b->title,
                'type' => 'broadcast',
                'type_label' => 'Broadcast',
                'caller' => $b->caller?->phone_number ?? 'Default',
                'audio' => $b->audio?->name ?? 'Audio File',
                'total_calls' => $total,
                'completed_calls' => $completed,
                'asr_rate' => $asr,
                'cost' => (float) ($b->total_cost ?? 0.0),
                'status' => $statusStr,
                'created_at' => $b->created_at,
                'view_url' => "/calling/campaigns/{$b->id}",
                'report_url' => "/reports/calls?call_type=marketing&search=" . urlencode($b->title),
            ]);
        }

        // 2. Interactive IVR Campaigns
        $ivrs = IvrCampaign::withoutGlobalScopes()
            ->where('user_id', $userId)
            ->with(['caller', 'audio'])
            ->withCount([
                'calls as total_count',
                'calls as completed_count' => fn ($q) => $q->where('status', CallStatus::Completed->value),
                'calls as dtmf_count' => fn ($q) => $q->whereNotNull('dtmf_digit'),
            ])
            ->withSum('calls as total_cost', 'cost')
            ->latest()
            ->limit(5)
            ->get();

        foreach ($ivrs as $ivr) {
            $total = (int) ($ivr->total_count ?? $ivr->total_calls ?? 0);
            $completed = (int) ($ivr->completed_count ?? $ivr->completed_calls ?? 0);
            $asr = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
            $statusStr = (string) $ivr->status;

            $list->push((object) [
                'id' => $ivr->id,
                'title' => $ivr->title,
                'type' => 'ivr',
                'type_label' => 'Interactive IVR',
                'caller' => $ivr->caller?->phone_number ?? 'Default',
                'audio' => $ivr->audio_mode === 'tts' ? 'TTS Engine' : ($ivr->audio?->name ?? 'Prompt Audio'),
                'total_calls' => $total,
                'completed_calls' => $completed,
                'dtmf_count' => (int) ($ivr->dtmf_count ?? 0),
                'asr_rate' => $asr,
                'cost' => (float) ($ivr->total_cost ?? 0.0),
                'status' => $statusStr,
                'created_at' => $ivr->created_at,
                'view_url' => "/calling/ivr-campaigns/{$ivr->id}",
                'report_url' => "/reports/ivr-responses?ivr_campaign_id={$ivr->id}",
            ]);
        }

        return $list->sortByDesc('created_at')->take(5)->values();
    }

    public function getViewData(): array
    {
        return [
            'campaigns' => $this->getRecentCampaigns(),
        ];
    }
}
