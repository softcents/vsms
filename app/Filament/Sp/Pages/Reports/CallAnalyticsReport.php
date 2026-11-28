<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Reports;

use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Models\Call;
use App\Services\ReportingService;
use BackedEnum;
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
    public string $date_range = 'today';

    public ?string $from_date = null;

    public ?string $to_date = null;

    #[Url]
    public string $customer_id = 'all';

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

    protected static string|UnitEnum|null $navigationGroup = 'Reports & Analytics';

    protected static ?string $navigationLabel = 'Call Analytics & Live Traffic';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Client Call Analytics & Live Channel Monitor';

    protected static ?string $slug = 'reports/calls';

    protected string $view = 'filament.sp.pages.reports.call-analytics-report';

    public function mount(): void
    {
        $this->status_filter = request()->query('status_filter', $this->status_filter ?: 'all');
        $this->customer_id = request()->query('customer_id', $this->customer_id ?: 'all');
        $this->call_type = request()->query('call_type', $this->call_type ?: 'all');
        $this->date_range = request()->query('date_range', $this->status_filter === 'processing' ? 'today' : ($this->date_range ?: 'today'));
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

    public function updatedCustomerId(): void
    {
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

    public function toggleConnectedOnly(): void
    {
        $this->status_filter = $this->status_filter === 'processing' ? 'all' : 'processing';
        $this->resetPage();
    }

    public function getActiveProcessingCountProperty(): int
    {
        $customerIds = Auth::user()->customers()->pluck('id');

        return Call::withoutGlobalScopes()
            ->whereIn('user_id', $customerIds)
            ->whereIn('status', [CallStatus::Processing->value, 'initiated'])
            ->count();
    }

    public function getFilteredCallsQuery(): Builder
    {
        $customerIds = Auth::user()->customers()->pluck('id');

        $query = Call::withoutGlobalScopes()
            ->with(['caller', 'audio', 'campaign', 'ivrCampaign', 'user'])
            ->whereIn('user_id', $customerIds);

        if ($this->customer_id !== 'all') {
            $query->where('user_id', (int) $this->customer_id);
        }

        if ($this->status_filter === 'processing') {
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
            SUM(CASE WHEN status = ? THEN duration ELSE 0 END) as total_duration,
            SUM(cost) as total_retail_cost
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
        $totalDuration = (int) ($stats->total_duration ?? 0);
        $totalRetailCost = (float) ($stats->total_retail_cost ?? 0.0);

        // SP wholesale cost calculation
        $spPulseRate = (float) (Auth::user()->pulse_rate ?? 0.10);
        $spPulseDur = max(1, (int) (Auth::user()->pulse_duration ?? 10));
        $totalPulses = ceil($totalDuration / $spPulseDur);
        $totalWholesaleCost = $totalPulses * $spPulseRate;
        $totalProfit = max(0.0, $totalRetailCost - $totalWholesaleCost);

        $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;
        $avgDuration = $completedCalls > 0 ? round($totalDuration / $completedCalls, 1) : 0.0;

        return [
            'total_calls' => $totalCalls,
            'completed_calls' => $completedCalls,
            'failed_calls' => $failedCalls,
            'processing_calls' => $processingCalls,
            'total_duration' => $totalDuration,
            'total_duration_formatted' => $this->formatDuration($totalDuration),
            'total_retail_cost' => $totalRetailCost,
            'total_wholesale_cost' => $totalWholesaleCost,
            'total_profit' => $totalProfit,
            'asr' => $asr,
            'avg_duration' => $avgDuration,
        ];
    }

    public function getCallsProperty(): LengthAwarePaginator
    {
        return $this->getFilteredCallsQuery()
            ->orderByDesc('id')
            ->paginate($this->per_page);
    }

    public function formatSeconds(int|float $seconds): string
    {
        $sec = (int) round((float) $seconds);
        $minutes = floor($sec / 60);
        $rem = $sec % 60;

        return sprintf('%d:%02d', $minutes, $rem);
    }

    public function calculateCallMargin(Call $call): array
    {
        $spPulseRate = (float) (Auth::user()->pulse_rate ?? 0.10);
        $spPulseDur = max(1, (int) (Auth::user()->pulse_duration ?? 10));

        $clientCost = (float) $call->cost;
        if ($call->status !== CallStatus::Completed || (float) $call->duration <= 0) {
            return ['wholesale' => 0.0, 'profit' => 0.0];
        }

        $pulses = ceil((float) $call->duration / $spPulseDur);
        $wholesale = $pulses * $spPulseRate;
        $profit = max(0.0, $clientCost - $wholesale);

        return [
            'wholesale' => $wholesale,
            'profit' => $profit,
        ];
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

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'sp_client_calls_'.Auth::id().'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['--- RESELLER / SP CLIENT CALLS REPORT ---']);
            fputcsv($handle, ['Service Provider', Auth::user()->name]);
            fputcsv($handle, ['Date Range', $this->date_range]);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'Call ID',
                'Connect Time',
                'Client Name',
                'Client Phone',
                'Destination Phone',
                'Operator',
                'Caller ID Out',
                'Status',
                'Duration (MM:SS)',
                'Duration (Sec)',
                'Client Billed (BDT)',
                'SP Wholesale Cost (BDT)',
                'SP Profit (BDT)',
            ]);

            $this->getFilteredCallsQuery()->chunk(500, function ($calls) use ($handle) {
                foreach ($calls as $call) {
                    $op = $this->getDestinationOperator($call->phone_number);
                    $margin = $this->calculateCallMargin($call);
                    fputcsv($handle, [
                        $call->id,
                        ($call->initiated_at ?? $call->created_at)?->format('Y-m-d H:i:s') ?? '-',
                        $call->user?->name ?? 'Client',
                        $call->user?->phone ?? '-',
                        $call->phone_number,
                        $op['name'],
                        $call->caller?->caller_number ?? '-',
                        $call->status?->value ?? (string) $call->status,
                        $this->formatSeconds((float) $call->duration),
                        (int) $call->duration,
                        number_format((float) $call->cost, 4),
                        number_format((float) $margin['wholesale'], 4),
                        number_format((float) $margin['profit'], 4),
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    protected function getViewData(): array
    {
        return [
            'summary' => $this->getSummaryProperty(),
            'calls' => $this->getCallsProperty(),
            'customers' => Auth::user()->customers()->get(['id', 'name', 'phone']),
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
