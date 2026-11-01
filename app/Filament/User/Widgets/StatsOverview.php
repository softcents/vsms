<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Enums\CallStatus;
use Carbon\CarbonInterval;
use Exception;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use LaraZeus\Tabler\Tabler;

final class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected int | array | null $columns = [
        'default' => 1,
        'sm' => 2,
        'md' => 3,
        'lg' => 3,
        'xl' => 5,
    ];

    /**
     * @throws Exception
     */
    protected function getStats(): array
    {
        $user = auth()->user();
        if (! $user) {
            return [];
        }

        $balance = (float) $user->balance;
        $pulseRate = (float) ($user->effective_pulse_rate ?? $user->pulse_rate ?? 0.25);
        $pulseDuration = (int) ($user->effective_pulse_duration ?? $user->pulse_duration ?? 30);
        $remainingCalls = $pulseRate > 0 ? (int) floor($balance / $pulseRate) : 0;

        // Combined SQL for aggregated statistics
        $callStats = $user->calls()
            ->selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = ? THEN 1 END) as completed,
                SUM(CASE WHEN status = ? THEN duration ELSE 0 END) as total_duration,
                SUM(cost) as total_cost,
                COUNT(CASE WHEN dtmf_digit IS NOT NULL THEN 1 END) as total_dtmf,
                COUNT(CASE WHEN ivr_campaign_id IS NOT NULL AND status = ? THEN 1 END) as ivr_completed,
                COUNT(CASE WHEN DATE(created_at) = CURRENT_DATE THEN 1 END) as today_calls,
                COUNT(CASE WHEN DATE(created_at) = CURRENT_DATE - INTERVAL \'1 day\' THEN 1 END) as yesterday_calls,
                SUM(CASE WHEN DATE(created_at) = CURRENT_DATE THEN cost ELSE 0 END) as today_cost
            ', [
                CallStatus::Completed->value,
                CallStatus::Completed->value,
                CallStatus::Completed->value,
            ])
            ->first();

        $totalCalls = (int) ($callStats->total ?? 0);
        $completedCalls = (int) ($callStats->completed ?? 0);
        $totalDurationSec = (int) ($callStats->total_duration ?? 0);
        $totalCost = (float) ($callStats->total_cost ?? 0.0);
        $totalDtmf = (int) ($callStats->total_dtmf ?? 0);
        $ivrCompleted = (int) ($callStats->ivr_completed ?? 0);
        $todayCalls = (int) ($callStats->today_calls ?? 0);
        $yesterdayCalls = (int) ($callStats->yesterday_calls ?? 0);
        $todayCost = (float) ($callStats->today_cost ?? 0.0);

        // ASR %
        $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;
        $asrColor = $asr >= 70 ? 'success' : ($asr >= 45 ? 'warning' : 'danger');

        // IVR Response Rate
        $dtmfRate = $ivrCompleted > 0 ? round(($totalDtmf / $ivrCompleted) * 100, 1) : 0.0;

        // Avg duration
        $avgDuration = $completedCalls > 0 ? (int) round($totalDurationSec / $completedCalls) : 0;

        // Sparkline for 7 days
        $dates = collect(range(6, 0))->map(fn ($d) => now()->subDays($d)->toDateString());
        $sevenDaysCalls = $user->calls()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, count(*) as count, SUM(cost) as cost')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $sparklineCalls = $dates->map(fn ($d) => (int) ($sevenDaysCalls[$d]->count ?? 0))->values()->toArray();
        $sparklineCost = $dates->map(fn ($d) => (float) ($sevenDaysCalls[$d]->cost ?? 0))->values()->toArray();

        // Today vs yesterday percentage description
        $todayDiff = $todayCalls - $yesterdayCalls;
        $todayDiffText = $yesterdayCalls > 0
            ? ($todayDiff >= 0 ? '+' : '') . round(($todayDiff / $yesterdayCalls) * 100) . '% vs yesterday'
            : ($todayCalls > 0 ? "+{$todayCalls} today" : 'No calls today');

        $totalDurationFormatted = CarbonInterval::seconds($totalDurationSec)
            ->cascade()
            ->forHumans(short: true);

        // Count breakdown
        $voiceSmsTotal = $user->calls()->whereNull('ivr_campaign_id')->where(function ($q) {
            $q->whereNull('content')->orWhere('content', 'not like', '%Extension%');
        })->count();
        $voiceSmsCompleted = $user->calls()->whereNull('ivr_campaign_id')->where('status', CallStatus::Completed->value)->count();

        $ivrCallsTotal = $user->calls()->whereNotNull('ivr_campaign_id')->count();
        $ivrResponses = (int) ($callStats->total_dtmf ?? 0);

        $extensionCallsTotal = $user->calls()->where(function ($q) {
            $q->where('content', 'like', '%Extension%')
                ->orWhere('content', 'like', '%Forward%')
                ->orWhere('dtmf_digit', '1');
        })->count();

        return [
            Stat::make('Account Balance', Number::currency($balance, 'BDT'))
                ->description("~{$remainingCalls} Voice SMS quota available")
                ->descriptionIcon('heroicon-m-wallet')
                ->color($balance > 50 ? 'success' : 'danger'),

            Stat::make('Voice SMS', Number::format($voiceSmsTotal))
                ->description("{$voiceSmsCompleted} delivered / answered")
                ->descriptionIcon(Tabler::Speakerphone)
                ->color('primary')
                ->chart($sparklineCalls),

            Stat::make('Interactive IVR', Number::format($ivrCallsTotal))
                ->description("{$ivrResponses} key responses captured")
                ->descriptionIcon(Tabler::Dialpad)
                ->color('warning'),

            Stat::make('Extension Calls', Number::format($extensionCallsTotal))
                ->description('Live bridged & forwarded calls')
                ->descriptionIcon(Tabler::PhoneCall)
                ->color('info'),

            Stat::make('Delivery Rate (ASR)', "{$asr}%")
                ->description("{$completedCalls} completed of {$totalCalls} dialed")
                ->descriptionIcon('heroicon-m-phone-arrow-up-right')
                ->color($asrColor)
                ->chart([$asr, $asr, $asr]),
        ];
    }
}
