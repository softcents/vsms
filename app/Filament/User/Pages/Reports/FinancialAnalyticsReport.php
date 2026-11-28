<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Reports;

use App\Enums\UserNavigationGroup;
use App\Models\Call;
use App\Services\ReportingService;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

final class FinancialAnalyticsReport extends Page
{
    use WithPagination;

    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    public int $per_page = 20;

    public string $filter_label = 'This Month';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Receipt2;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Reports;

    protected static ?string $navigationLabel = 'Daily Usage & Cost Report';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Daily Telecom CDR & Billing Reconciliation';

    protected static ?string $slug = 'reports/financial';

    protected string $view = 'filament.user.pages.reports.financial-analytics-report';

    public function mount(): void
    {
        $this->from_date = now()->startOfMonth()->toDateString();
        $this->to_date = now()->endOfMonth()->toDateString();
        $this->filter_label = 'This Month';
    }

    public function setFilter(string $filter): void
    {
        $this->date_range = $filter;
        $this->updatedDateRange($filter);
        $labels = [
            'today' => 'Today',
            'yesterday' => 'Yesterday',
            'last_7_days' => 'Last 7 Days',
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
            'all_time' => 'All Time',
            'custom' => 'Custom Range',
        ];
        $this->filter_label = $labels[$filter] ?? ucfirst(str_replace('_', ' ', $filter));
    }

    public function applyCustomDate(): void
    {
        $this->date_range = 'custom';
        $this->filter_label = 'Custom Range';
        $this->resetPage();
    }

    public function updatedDateRange(string $value): void
    {
        $reporting = app(ReportingService::class);
        [$start, $end] = $reporting->resolveDateRange($value, $this->from_date, $this->to_date);
        $this->from_date = $start->toDateString();
        $this->to_date = $end->toDateString();
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->date_range = 'this_month';
        $this->from_date = now()->startOfMonth()->toDateString();
        $this->to_date = now()->endOfMonth()->toDateString();
        $this->resetPage();
    }

    public function getPaginatedDailyRecords(): LengthAwarePaginator
    {
        $all = $this->getDailyRecords();
        $page = $this->getPage();
        $perPage = $this->per_page;

        return new LengthAwarePaginator(
            $all->forPage($page, $perPage),
            $all->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function getKpiSummary(): array
    {
        $records = $this->getDailyRecords();

        $totalAttempts = $records->sum('total_attempts');
        $totalCompleted = $records->sum('completed_calls');
        $totalCost = $records->sum('total_cost');
        $totalDuration = $records->sum('total_duration');
        $totalPulses = $records->sum('total_pulses');

        $overallAsr = $totalAttempts > 0 ? round(($totalCompleted / $totalAttempts) * 100, 1) : 0.0;
        $avgCostPerCompleted = $totalCompleted > 0 ? round($totalCost / $totalCompleted, 4) : 0.0;

        return [
            'total_spend' => $totalCost,
            'total_pulses' => $totalPulses,
            'total_completed' => $totalCompleted,
            'total_attempts' => $totalAttempts,
            'overall_asr' => $overallAsr,
            'total_duration' => $this->formatSeconds((int) $totalDuration),
            'avg_cost_per_completed' => $avgCostPerCompleted,
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $records = $this->getDailyRecords();
        $fileName = 'telecom_financial_usage_'.now()->format('Y_m_d_His').'.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Date',
                'Calls Attempted',
                'Completed Calls',
                'Failed Calls',
                'Answer Rate (ASR %)',
                'Talk Time (Seconds)',
                'Billable Pulses',
                'Total Spend (BDT)',
                'Avg Duration / Call (Sec)',
                'Avg Cost / Call (BDT)',
            ]);

            foreach ($records as $r) {
                fputcsv($handle, [
                    $r->call_date,
                    $r->total_attempts,
                    $r->completed_calls,
                    $r->failed_calls,
                    $r->asr_rate.'%',
                    $r->total_duration,
                    $r->total_pulses,
                    number_format($r->total_cost, 4, '.', ''),
                    $r->avg_duration,
                    number_format($r->avg_cost, 4, '.', ''),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function formatSeconds(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}s";
        }
        $minutes = (int) floor($seconds / 60);
        $remainingSeconds = $seconds % 60;
        if ($minutes < 60) {
            return "{$minutes}m {$remainingSeconds}s";
        }
        $hours = (int) floor($minutes / 60);
        $remMinutes = $minutes % 60;

        return "{$hours}h {$remMinutes}m {$remainingSeconds}s";
    }

    public function getViewData(): array
    {
        $reporting = app(ReportingService::class);
        [, , $dateLabel] = $reporting->resolveDateRange($this->date_range, $this->from_date, $this->to_date);

        return [
            'kpis' => $this->getKpiSummary(),
            'records' => $this->getPaginatedDailyRecords(),
            'dateLabel' => $dateLabel,
            'date_range' => $this->date_range,
        ];
    }

    /**
     * Get day-by-day CDR aggregated telecom usage
     */
    protected function getDailyRecords(): Collection
    {
        $user = Auth::user();
        if (! $user) {
            return collect();
        }

        $reporting = app(ReportingService::class);
        [$start, $end] = $reporting->resolveDateRange($this->date_range, $this->from_date, $this->to_date);

        $pulseDuration = max(1, (int) ($user->pulse_duration ?? 15));

        $rows = Call::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("
                DATE(created_at) as call_date,
                COUNT(*) as total_attempts,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_calls,
                COUNT(CASE WHEN status != 'completed' THEN 1 END) as failed_calls,
                SUM(CASE WHEN status = 'completed' THEN duration ELSE 0 END) as total_duration,
                SUM(cost) as total_cost,
                SUM(CASE WHEN status = 'completed' THEN CEIL(duration::numeric / {$pulseDuration}) ELSE 0 END) as total_pulses
            ")
            ->groupBy('call_date')
            ->orderBy('call_date', 'desc')
            ->get();

        return $rows->map(function ($r) {
            $attempts = (int) $r->total_attempts;
            $completed = (int) $r->completed_calls;
            $failed = (int) $r->failed_calls;
            $duration = (int) $r->total_duration;
            $cost = (float) $r->total_cost;
            $pulses = (int) $r->total_pulses;

            $asr = $attempts > 0 ? round(($completed / $attempts) * 100, 1) : 0.0;
            $avgDuration = $completed > 0 ? (int) round($duration / $completed) : 0;
            $avgCost = $completed > 0 ? round($cost / $completed, 4) : 0.0;

            return (object) [
                'call_date' => (string) $r->call_date,
                'total_attempts' => $attempts,
                'completed_calls' => $completed,
                'failed_calls' => $failed,
                'asr_rate' => $asr,
                'total_duration' => $duration,
                'formatted_duration' => $this->formatSeconds($duration),
                'total_pulses' => $pulses,
                'total_cost' => $cost,
                'avg_duration' => $avgDuration,
                'avg_cost' => $avgCost,
            ];
        });
    }
}
