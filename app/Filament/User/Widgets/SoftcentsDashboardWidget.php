<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets;

use App\Enums\CallStatus;
use App\Enums\DepositStatus;
use App\Models\Audio;
use App\Models\Call;
use App\Models\Contact;
use App\Models\Deposit;
use App\Models\Group;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

final class SoftcentsDashboardWidget extends Widget
{
    public string $filter = 'today';

    public string $startDate = '';

    public string $endDate = '';

    public string $filterLabel = '';

    public string $selectedYear = '';

    protected string $view = 'filament.widgets.softcents-dashboard-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 0;

    public function mount(): void
    {
        $this->filter = 'today';
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
        $this->selectedYear = now()->format('Y');
        $this->filterLabel = 'Today ('.now()->format('d M Y').')';
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;

        switch ($filter) {
            case 'today':
                $this->startDate = now()->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                $this->filterLabel = 'Today ('.now()->format('d M Y').')';
                break;
            case 'yesterday':
                $yesterday = now()->subDay();
                $this->startDate = $yesterday->format('Y-m-d');
                $this->endDate = $yesterday->format('Y-m-d');
                $this->filterLabel = 'Yesterday ('.$yesterday->format('d M Y').')';
                break;
            case 'last_7_days':
                $this->startDate = now()->subDays(6)->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                $this->filterLabel = 'Last 7 Days';
                break;
            case 'this_month':
                $this->startDate = now()->startOfMonth()->format('Y-m-d');
                $this->endDate = now()->format('Y-m-d');
                $this->filterLabel = 'This Month ('.now()->format('F Y').')';
                break;
            case 'all_time':
                $this->startDate = '';
                $this->endDate = '';
                $this->filterLabel = 'All Time';
                break;
        }

        $this->dispatch('dashboard-updated', data: $this->getChartDataPayload());
    }

    public function applyCustomDate(): void
    {
        $this->filter = 'custom';
        if ($this->startDate && $this->endDate) {
            $this->filterLabel = Carbon::parse($this->startDate)->format('d M').' - '.Carbon::parse($this->endDate)->format('d M Y');
        } elseif ($this->startDate) {
            $this->filterLabel = 'From '.Carbon::parse($this->startDate)->format('d M Y');
        } else {
            $this->filterLabel = 'Custom Range';
        }

        $this->dispatch('dashboard-updated', data: $this->getChartDataPayload());
    }

    public function updateYear(string $year): void
    {
        $this->selectedYear = $year;
        $this->dispatch('dashboard-updated', data: $this->getChartDataPayload());
    }

    public function getViewData(): array
    {
        $user = Auth::user();
        if (! $user) {
            return [];
        }

        // Base query with date filter
        $callsQuery = Call::where('user_id', $user->id);
        $depositsQuery = Deposit::where('user_id', $user->id)->where('status', DepositStatus::Completed);

        $this->applyDateScope($callsQuery);
        $this->applyDateScope($depositsQuery);

        $callStats = (clone $callsQuery)->selectRaw('
            COUNT(*) as total,
            COUNT(CASE WHEN status = ? THEN 1 END) as completed,
            COUNT(CASE WHEN status IN (?, ?, ?) THEN 1 END) as pending,
            COUNT(CASE WHEN status = ? THEN 1 END) as failed
        ', [
            CallStatus::Completed->value,
            CallStatus::Pending->value,
            CallStatus::Initiated->value,
            CallStatus::Processing->value,
            CallStatus::Failed->value,
        ])->first();

        $totalCalls = (int) ($callStats->total ?? 0);
        $successCalls = (int) ($callStats->completed ?? 0);
        $pendingCalls = (int) ($callStats->pending ?? 0);
        $failedCalls = (int) ($callStats->failed ?? 0);

        $balance = (float) $user->balance;
        $pulseRate = (float) ($user->effective_pulse_rate ?? $user->pulse_rate ?? 0.25);
        $pulseDuration = (int) ($user->effective_pulse_duration ?? $user->pulse_duration ?? 30);
        $rechargeAmount = (float) ((clone $depositsQuery)->sum('amount') ?? 0.0);

        $groupsCount = Group::where('user_id', $user->id)->count();
        $contactsCount = Contact::whereHas('group', fn ($q) => $q->where('user_id', $user->id))->count();
        $audiosCount = Audio::where('user_id', $user->id)->count();

        // Recent Calls (Filtered)
        $recentCalls = (clone $callsQuery)
            ->with(['caller', 'audio'])
            ->latest('id')
            ->take(10)
            ->get();

        $chartPayload = $this->getChartDataPayload();

        return [
            'balance' => $balance,
            'pulseRate' => $pulseRate,
            'pulseDuration' => $pulseDuration,
            'rechargeAmount' => $rechargeAmount,
            'totalCalls' => $totalCalls,
            'pendingCalls' => $pendingCalls,
            'successCalls' => $successCalls,
            'failedCalls' => $failedCalls,
            'groupsCount' => $groupsCount,
            'contactsCount' => $contactsCount,
            'audiosCount' => $audiosCount,
            'recentCalls' => $recentCalls,
            'chartLabels' => $chartPayload['chart_labels'],
            'chartData' => $chartPayload['chart_data'],
            'chartTitle' => $chartPayload['chart_title'],
            'overviewSuccess' => $successCalls,
            'overviewFailed' => $failedCalls + $pendingCalls,
        ];
    }

    public function getChartDataPayload(): array
    {
        $user = Auth::user();
        if (! $user) {
            return [
                'chart_labels' => [],
                'chart_data' => [],
                'chart_title' => 'Total: 0',
                'sms_overview' => ['delivered' => 0, 'failed' => 0],
            ];
        }

        $labels = [];
        $data = [];

        if (in_array($this->filter, ['today', 'yesterday'], true)) {
            // Hourly breakdown
            $day = $this->filter === 'yesterday' ? now()->subDay() : now();
            for ($h = 0; $h < 24; $h++) {
                $labels[] = sprintf('%02d:00', $h);
                $data[] = 0;
            }

            $hourly = Call::where('user_id', $user->id)
                ->whereDate('created_at', $day->toDateString())
                ->selectRaw('EXTRACT(HOUR FROM created_at) as hour, count(*) as count')
                ->groupBy('hour')
                ->pluck('count', 'hour')
                ->toArray();

            foreach ($hourly as $hour => $count) {
                $idx = (int) $hour;
                if (isset($data[$idx])) {
                    $data[$idx] = (int) $count;
                }
            }
        } elseif ($this->filter === 'last_7_days') {
            // Last 7 days
            for ($d = 6; $d >= 0; $d--) {
                $date = now()->subDays($d);
                $key = $date->format('Y-m-d');
                $labels[] = $date->format('d M');
                $rawMap[$key] = 0;
            }

            $daily = Call::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subDays(6)->startOfDay())
                ->selectRaw('DATE(created_at) as date, count(*) as count')
                ->groupBy('date')
                ->pluck('count', 'date')
                ->toArray();

            foreach ($rawMap as $dateKey => $val) {
                $data[] = (int) ($daily[$dateKey] ?? 0);
            }
        } elseif ($this->filter === 'this_month') {
            // Daily breakdown of current month
            $daysInMonth = (int) now()->format('d');
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $labels[] = sprintf('%02d %s', $d, now()->format('M'));
                $data[] = 0;
            }

            $monthDaily = Call::where('user_id', $user->id)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->selectRaw('EXTRACT(DAY FROM created_at) as day, count(*) as count')
                ->groupBy('day')
                ->pluck('count', 'day')
                ->toArray();

            foreach ($monthDaily as $day => $count) {
                $idx = ((int) $day) - 1;
                if (isset($data[$idx])) {
                    $data[$idx] = (int) $count;
                }
            }
        } else {
            // Monthly breakdown of selected year
            $year = (int) ($this->selectedYear ?: now()->year);
            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $labels = $monthNames;
            $data = array_fill(0, 12, 0);

            $yearly = Call::where('user_id', $user->id)
                ->whereYear('created_at', $year)
                ->selectRaw('EXTRACT(MONTH FROM created_at) as month, count(*) as count')
                ->groupBy('month')
                ->pluck('count', 'month')
                ->toArray();

            foreach ($yearly as $month => $count) {
                $idx = ((int) $month) - 1;
                if (isset($data[$idx])) {
                    $data[$idx] = (int) $count;
                }
            }
        }

        $totalCalls = array_sum($data);

        return [
            'chart_labels' => $labels,
            'chart_data' => $data,
            'chart_title' => "Total: {$totalCalls}",
            'filter_label' => $this->filterLabel,
        ];
    }

    private function applyDateScope($query): void
    {
        if ($this->filter === 'all_time') {
            return;
        }

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay(),
            ]);
        } elseif ($this->startDate) {
            $query->where('created_at', '>=', Carbon::parse($this->startDate)->startOfDay());
        }
    }
}
