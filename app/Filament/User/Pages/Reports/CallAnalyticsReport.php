<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Reports;

use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Enums\UserNavigationGroup;
use App\Models\Call;
use App\Services\ReportingService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

final class CallAnalyticsReport extends Page
{
    use WithPagination;

    #[Url]
    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    #[Url]
    public string $call_type = 'all';

    #[Url]
    public string $status_filter = 'all';

    #[Url]
    public string $search = '';

    public int $per_page = 25;

    #[Url]
    public string $poll_interval = '10s';

    protected static string|BackedEnum|null $navigationIcon = Tabler::ReportAnalytics;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Reports;

    protected static ?string $navigationLabel = 'Call Summary & Analytics';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Call Analytics & Detailed Ledger';

    protected static ?string $slug = 'reports/calls';

    protected string $view = 'filament.user.pages.reports.call-analytics-report';

    public function mount(): void
    {
        $this->status_filter = request()->query('status_filter', $this->status_filter ?: 'all');
        $this->call_type = request()->query('call_type', $this->call_type ?: 'all');
        $this->date_range = request()->query('date_range', $this->status_filter === 'processing' ? 'today' : ($this->date_range ?: 'this_month'));
        $this->search = (string) request()->query('search', $this->search ?: '');

        $reportingService = app(ReportingService::class);
        [$start, $end] = $reportingService->resolveDateRange($this->date_range);
        $this->from_date = $start->format('Y-m-d');
        $this->to_date = $end->format('Y-m-d');
    }

    public function setFilter(string $filter): void
    {
        $this->date_range = $filter;
        $this->updatedDateRange($filter);
    }

    public function applyCustomDate(): void
    {
        $this->date_range = 'custom';
        $this->resetPage();
    }

    public function getFilterLabelProperty(): string
    {
        $reportingService = app(ReportingService::class);

        return $reportingService->resolveDateRange(
            $this->date_range,
            $this->from_date,
            $this->to_date
        )[2];
    }

    public function updatedDateRange(string $value): void
    {
        if ($value !== 'custom') {
            $reportingService = app(ReportingService::class);
            [$start, $end] = $reportingService->resolveDateRange($value);
            $this->from_date = $start->format('Y-m-d');
            $this->to_date = $end->format('Y-m-d');
        }
        $this->resetPage();
    }

    public function updatedFromDate(): void
    {
        $this->date_range = 'custom';
        $this->resetPage();
    }

    public function updatedToDate(): void
    {
        $this->date_range = 'custom';
        $this->resetPage();
    }

    public function updatedCallType(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPollInterval(): void
    {
        // Polling interval updated
    }

    public function getActiveProcessingCountProperty(): int
    {
        return Call::withoutGlobalScopes()
            ->where('user_id', Auth::id())
            ->whereIn('status', [CallStatus::Processing->value, 'initiated'])
            ->count();
    }

    public function getFilteredCallsQuery(): Builder
    {
        $query = Call::withoutGlobalScopes()
            ->with(['caller', 'audio', 'campaign', 'ivrCampaign'])
            ->where('user_id', Auth::id());

        if ($this->status_filter === 'processing') {
            // When monitoring live in-call processing channels, include all currently active processing calls
            $query->whereIn('status', [CallStatus::Processing->value, 'initiated']);
        } else {
            $reportingService = app(ReportingService::class);
            [$start, $end] = $reportingService->resolveDateRange(
                $this->date_range,
                $this->from_date,
                $this->to_date
            );

            $query->where(function (Builder $q) use ($start, $end) {
                $q->whereBetween('initiated_at', [$start, $end])
                    ->orWhere(function (Builder $sq) use ($start, $end) {
                        $sq->whereNull('initiated_at')
                            ->whereBetween('created_at', [$start, $end]);
                    });
            });

            if ($this->status_filter !== 'all') {
                $query->where('status', $this->status_filter);
            }
        }

        if ($this->call_type !== 'all') {
            if ($this->call_type === 'quick') {
                $query->whereNull('campaign_id')->whereNull('ivr_campaign_id');
            } elseif ($this->call_type === 'ivr') {
                $query->where(fn ($q) => $q->where('type', CallType::IVR)->orWhereNotNull('ivr_campaign_id'));
            } else {
                $query->where('type', $this->call_type);
            }
        }

        if (! empty($this->search)) {
            $s = mb_trim($this->search);
            $query->where('phone_number', 'LIKE', "%{$s}%");
        }

        return $query;
    }

    public function getSummaryProperty(): array
    {
        $query = $this->getFilteredCallsQuery();

        $stats = (clone $query)->selectRaw('
            COUNT(*) as total_calls,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed_calls,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as failed_calls,
            SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as processing_calls,
            SUM(CASE WHEN dtmf_digit IS NOT NULL THEN 1 ELSE 0 END) as dtmf_responses,
            SUM(CASE WHEN status = ? THEN duration ELSE 0 END) as total_duration,
            SUM(cost) as total_cost
        ', [
            CallStatus::Completed->value,
            CallStatus::Failed->value,
            CallStatus::Processing->value,
            'initiated',
            CallStatus::Completed->value,
        ])->first();

        $totalCalls = (int) ($stats->total_calls ?? 0);
        $completedCalls = (int) ($stats->completed_calls ?? 0);
        $failedCalls = (int) ($stats->failed_calls ?? 0);
        $processingCalls = (int) ($stats->processing_calls ?? 0);
        $dtmfResponses = (int) ($stats->dtmf_responses ?? 0);
        $totalDuration = (int) ($stats->total_duration ?? 0);
        $totalCost = (float) ($stats->total_cost ?? 0.0);

        $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;
        $avgDuration = $completedCalls > 0 ? round($totalDuration / $completedCalls, 1) : 0.0;
        $costPerCall = $completedCalls > 0 ? round($totalCost / $completedCalls, 4) : 0.0;

        return [
            'total_calls' => $totalCalls,
            'completed_calls' => $completedCalls,
            'failed_calls' => $failedCalls,
            'processing_calls' => $processingCalls,
            'dtmf_responses' => $dtmfResponses,
            'total_duration' => $totalDuration,
            'total_duration_formatted' => $this->formatDuration($totalDuration),
            'total_cost' => $totalCost,
            'asr' => $asr,
            'avg_duration' => $avgDuration,
            'cost_per_call' => $costPerCall,
        ];
    }

    public function getChartDataProperty(): array
    {
        $reportingService = app(ReportingService::class);
        [$start, $end] = $reportingService->resolveDateRange(
            $this->date_range,
            $this->from_date,
            $this->to_date
        );

        $diffDays = $start->diffInDays($end);
        $query = $this->getFilteredCallsQuery();

        if ($diffDays <= 2) {
            // Group by hour
            $records = (clone $query)
                ->selectRaw("DATE_TRUNC(\x27hour\x27, COALESCE(initiated_at, created_at)) as period,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as answered,
                    SUM(cost) as cost", [CallStatus::Completed->value])
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $labels = [];
            $totalData = [];
            $answeredData = [];

            foreach ($records as $r) {
                $labels[] = Carbon::parse($r->period)->format('H:i');
                $totalData[] = (int) $r->total;
                $answeredData[] = (int) $r->answered;
            }
        } else {
            // Group by day
            $records = (clone $query)
                ->selectRaw('DATE(COALESCE(initiated_at, created_at)) as period,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as answered,
                    SUM(cost) as cost', [CallStatus::Completed->value])
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $labels = [];
            $totalData = [];
            $answeredData = [];

            foreach ($records as $r) {
                $labels[] = Carbon::parse($r->period)->format('d M');
                $totalData[] = (int) $r->total;
                $answeredData[] = (int) $r->answered;
            }
        }

        return [
            'labels' => $labels,
            'total' => $totalData,
            'answered' => $answeredData,
        ];
    }

    public function getCallsProperty(): LengthAwarePaginator
    {
        return $this->getFilteredCallsQuery()
            ->orderByDesc('id')
            ->paginate($this->per_page);
    }

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'call_analytics_'.Auth::id().'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, ['--- CALL ANALYTICS & LEDGER REPORT ---']);
            fputcsv($handle, ['Customer', Auth::user()->name]);
            fputcsv($handle, ['Date Range', $this->date_range]);
            fputcsv($handle, ['From', $this->from_date]);
            fputcsv($handle, ['To', $this->to_date]);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);

            $summary = $this->summary;
            fputcsv($handle, ['Total Calls', $summary['total_calls']]);
            fputcsv($handle, ['Answered Calls', $summary['completed_calls']]);
            fputcsv($handle, ['Answer Rate (ASR)', $summary['asr'].'%']);
            fputcsv($handle, ['Total Billable Duration', $summary['total_duration_formatted']]);
            fputcsv($handle, ['Total Cost (BDT)', $summary['total_cost']]);
            fputcsv($handle, ['DTMF Key Responses', $summary['dtmf_responses']]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'Call ID',
                'Connect Time',
                'Destination Phone',
                'Operator',
                'Caller ID',
                'Call Type',
                'Campaign',
                'Status',
                'Duration (MM:SS)',
                'Duration (Sec)',
                'DTMF Key',
                'DTMF Label',
                'Cost (BDT)',
            ]);

            $this->getFilteredCallsQuery()->chunk(500, function ($calls) use ($handle) {
                foreach ($calls as $call) {
                    $campaignName = $call->campaign?->title ?: ($call->ivrCampaign?->title ?: 'Quick Call');
                    $op = $this->getDestinationOperator($call->phone_number);
                    fputcsv($handle, [
                        $call->id,
                        ($call->initiated_at ?? $call->created_at)?->format('Y-m-d H:i:s') ?? '-',
                        $call->phone_number,
                        $op['name'],
                        $call->caller?->caller_number ?? '-',
                        $call->type?->value ?? (string) $call->type,
                        $campaignName,
                        $call->status?->value ?? (string) $call->status,
                        $this->formatSeconds((float) $call->duration),
                        (int) $call->duration,
                        $call->dtmf_digit ?? '-',
                        $call->dtmf_label ?? '-',
                        number_format((float) $call->cost, 4),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function formatSeconds(int|float $seconds): string
    {
        $sec = (int) round((float) $seconds);
        $minutes = floor($sec / 60);
        $rem = $sec % 60;

        return sprintf('%d:%02d', $minutes, $rem);
    }

    public function getDestinationOperator(string $phone): array
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($clean, '880')) {
            $prefix = mb_substr($clean, 3, 2);
        } elseif (str_starts_with($clean, '0')) {
            $prefix = mb_substr($clean, 1, 2);
        } else {
            $prefix = mb_substr($clean, 0, 2);
        }

        return match ($prefix) {
            '17', '13' => ['name' => 'GP(0'.$prefix.')', 'color' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800'],
            '18' => ['name' => 'Robi(018)', 'color' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/60 dark:text-red-300 dark:border-red-800'],
            '16' => ['name' => 'Airtel(016)', 'color' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800'],
            '19', '14' => ['name' => 'Banglalink(0'.$prefix.')', 'color' => 'bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/60 dark:text-orange-300 dark:border-orange-800'],
            '15' => ['name' => 'Teletalk(015)', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800'],
            default => ['name' => 'BD(0'.$prefix.')', 'color' => 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700'],
        };
    }

    protected function getViewData(): array
    {
        return [
            'summary' => $this->getSummaryProperty(),
            'chartData' => $this->getChartDataProperty(),
            'calls' => $this->getCallsProperty(),
            'date_range' => $this->date_range,
            'active_processing_count' => $this->getActiveProcessingCountProperty(),
        ];
    }

    private function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}s";
        }

        $minutes = floor($seconds / 60);
        $rem = $seconds % 60;

        if ($minutes < 60) {
            return "{$minutes}m {$rem}s";
        }

        $hours = floor($minutes / 60);
        $remMin = $minutes % 60;

        return "{$hours}h {$remMin}m";
    }
}
