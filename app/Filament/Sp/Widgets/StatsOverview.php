<?php

declare(strict_types=1);

namespace App\Filament\Sp\Widgets;

use App\Models\Call;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use LaraZeus\Tabler\Tabler;

final class StatsOverview extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $sp = auth()->user();
        $customerIds = $sp->customers()->pluck('id');

        $totalCalls = Call::whereIn('user_id', $customerIds)->count();
        $totalCustomerSpend = (float) Call::whereIn('user_id', $customerIds)->sum('cost');

        $activeChannels = Call::withoutGlobalScopes()
            ->whereIn('user_id', $customerIds)
            ->whereIn('status', ['processing', 'initiated'])
            ->count();

        $openTickets = \App\Models\SupportTicket::where('assigned_to_id', $sp->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->count();

        // Exact pulse-by-pulse profit calculation
        $completedCalls = Call::withoutGlobalScopes()
            ->whereIn('user_id', $customerIds)
            ->where(fn ($q) => $q->where('status', 'completed')->orWhere('duration', '>', 0))
            ->get(['duration', 'cost']);

        $spPulseRate = (float) ($sp->pulse_rate ?? 0.06);
        $spPulseDur = max(1, (int) ($sp->pulse_duration ?? 30));

        $totalWholesale = 0.0;
        $totalCustomerSpend = 0.0;
        foreach ($completedCalls as $c) {
            $dur = (float) $c->duration;
            $pulses = max(1, (int) ceil($dur / $spPulseDur));
            $totalWholesale += round($pulses * $spPulseRate, 4);
            $totalCustomerSpend += (float) $c->cost;
        }

        $totalProfit = max(0.0, $totalCustomerSpend - $totalWholesale);
        $profitMargin = $totalCustomerSpend > 0 ? round(($totalProfit / $totalCustomerSpend) * 100, 1) : 0.0;

        return [
            Stat::make('My Wallet Balance', Number::currency($sp->balance, 'BDT'))
                ->description('Available balance to allocate')
                ->descriptionIcon(Tabler::Wallet)
                ->color('success'),

            Stat::make('My Clients', $customerIds->count())
                ->description('Active managed accounts')
                ->descriptionIcon(Tabler::Users)
                ->color('info'),

            Stat::make('Live Active Calls', $activeChannels)
                ->description($activeChannels > 0 ? 'Currently talking on channels' : 'No calls in-flight')
                ->descriptionIcon(Tabler::PhoneCalling)
                ->color($activeChannels > 0 ? 'success' : 'gray'),

            Stat::make('Total Client Calls', Number::format($totalCalls))
                ->description('Total attempts dialed')
                ->descriptionIcon(Tabler::PhoneCall)
                ->color('warning'),

            Stat::make('Total Client Revenue', Number::currency($totalCustomerSpend, 'BDT'))
                ->description('Billed to clients')
                ->descriptionIcon(Tabler::CurrencyTaka)
                ->color('primary'),

            Stat::make('Reseller Gross Profit', Number::currency($totalProfit, 'BDT'))
                ->description('Margin: '.$profitMargin.'% (Cost to Admin: '.Number::currency($totalWholesale, 'BDT').')')
                ->descriptionIcon(Tabler::ChartLine)
                ->color('success')
                ->url(url('/sp/reports/profit-loss')),

            Stat::make('Open Support Tickets', $openTickets)
                ->description($openTickets > 0 ? 'Requires your response' : 'All inquiries answered')
                ->descriptionIcon(Tabler::Headset)
                ->color($openTickets > 0 ? 'danger' : 'gray'),
        ];
    }
}
