<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Reports;

use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Enums\UserNavigationGroup;
use App\Models\Call;
use App\Models\IvrCampaign;
use App\Services\ReportingService;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

final class IvrResponsesReport extends Page
{
    use WithPagination;

    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    public ?string $ivr_campaign_id = 'all';

    public string $key_filter = 'all';

    public string $search = '';

    public int $per_page = 25;

    protected static string|BackedEnum|null $navigationIcon = Tabler::Dialpad;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Reports;

    protected static ?string $navigationLabel = 'IVR & Response Report';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'IVR & Keypad Response Analytics';

    protected static ?string $slug = 'reports/ivr-responses';

    protected string $view = 'filament.user.pages.reports.ivr-responses-report';

    public function mount(): void
    {
        $this->date_range = 'this_month';
        $reportingService = app(ReportingService::class);
        [$start, $end] = $reportingService->resolveDateRange('this_month');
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

    public function updatedIvrCampaignId(): void
    {
        $this->resetPage();
    }

    public function updatedKeyFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function getFilteredCallsQuery(): Builder
    {
        $reportingService = app(ReportingService::class);
        [$start, $end] = $reportingService->resolveDateRange(
            $this->date_range,
            $this->from_date,
            $this->to_date
        );

        $query = Call::withoutGlobalScopes()
            ->with(['ivrCampaign', 'caller'])
            ->where('user_id', Auth::id())
            ->where(function (Builder $q) {
                $q->where('type', CallType::IVR)
                    ->orWhereNotNull('ivr_campaign_id');
            })
            ->where(function (Builder $q) use ($start, $end) {
                $q->whereBetween('initiated_at', [$start, $end])
                    ->orWhere(function (Builder $sq) use ($start, $end) {
                        $sq->whereNull('initiated_at')
                            ->whereBetween('created_at', [$start, $end]);
                    });
            });

        if (! empty($this->ivr_campaign_id) && $this->ivr_campaign_id !== 'all') {
            $query->where('ivr_campaign_id', (int) $this->ivr_campaign_id);
        }

        if ($this->key_filter !== 'all') {
            if ($this->key_filter === 'none') {
                $query->whereNull('dtmf_digit');
            } elseif ($this->key_filter === 'responded') {
                $query->whereNotNull('dtmf_digit');
            } else {
                $query->where('dtmf_digit', $this->key_filter);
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
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as answered_calls,
            SUM(CASE WHEN dtmf_digit IS NOT NULL THEN 1 ELSE 0 END) as total_responses,
            SUM(CASE WHEN dtmf_digit = ? THEN 1 ELSE 0 END) as key_1_count,
            SUM(CASE WHEN dtmf_digit = ? THEN 1 ELSE 0 END) as key_2_count,
            SUM(CASE WHEN webhook_sent_at IS NOT NULL THEN 1 ELSE 0 END) as webhooks_delivered
        ', [
            CallStatus::Completed->value,
            '1',
            '2',
        ])->first();

        $totalCalls = (int) ($stats->total_calls ?? 0);
        $answeredCalls = (int) ($stats->answered_calls ?? 0);
        $totalResponses = (int) ($stats->total_responses ?? 0);
        $key1Count = (int) ($stats->key_1_count ?? 0);
        $key2Count = (int) ($stats->key_2_count ?? 0);
        $webhooksDelivered = (int) ($stats->webhooks_delivered ?? 0);

        $responseRate = $answeredCalls > 0 ? round(($totalResponses / $answeredCalls) * 100, 1) : 0.0;
        $key1Rate = $totalResponses > 0 ? round(($key1Count / $totalResponses) * 100, 1) : 0.0;
        $key2Rate = $totalResponses > 0 ? round(($key2Count / $totalResponses) * 100, 1) : 0.0;

        return [
            'total_calls' => $totalCalls,
            'answered_calls' => $answeredCalls,
            'total_responses' => $totalResponses,
            'response_rate' => $responseRate,
            'key_1_count' => $key1Count,
            'key_1_rate' => $key1Rate,
            'key_2_count' => $key2Count,
            'key_2_rate' => $key2Rate,
            'webhooks_delivered' => $webhooksDelivered,
        ];
    }

    public function getKeyBreakdownProperty(): array
    {
        $query = $this->getFilteredCallsQuery();

        $keys = (clone $query)
            ->whereNotNull('dtmf_digit')
            ->selectRaw('dtmf_digit, dtmf_label, COUNT(*) as count')
            ->groupBy(['dtmf_digit', 'dtmf_label'])
            ->orderByDesc('count')
            ->get();

        $total = $keys->sum('count');

        $result = [];
        foreach ($keys as $k) {
            $pct = $total > 0 ? round(($k->count / $total) * 100, 1) : 0.0;
            $result[] = [
                'digit' => $k->dtmf_digit,
                'label' => $k->dtmf_label ?: "Key {$k->dtmf_digit}",
                'count' => (int) $k->count,
                'percentage' => $pct,
            ];
        }

        return $result;
    }

    public function getCampaignsProperty()
    {
        return IvrCampaign::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->pluck('title', 'id');
    }

    public function getCallsProperty(): LengthAwarePaginator
    {
        return $this->getFilteredCallsQuery()
            ->orderByDesc('id')
            ->paginate($this->per_page);
    }

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'ivr_responses_'.Auth::id().'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['--- IVR KEYPAD RESPONSES & SURVEY REPORT ---']);
            fputcsv($handle, ['Customer', Auth::user()->name]);
            fputcsv($handle, ['Date Range', $this->date_range]);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);

            $summary = $this->summary;
            fputcsv($handle, ['Total IVR Calls', $summary['total_calls']]);
            fputcsv($handle, ['Answered Calls', $summary['answered_calls']]);
            fputcsv($handle, ['Total Keypress Responses', $summary['total_responses']]);
            fputcsv($handle, ['Response Rate (%)', $summary['response_rate'].'%']);
            fputcsv($handle, ['Confirmed (Key 1)', $summary['key_1_count']." ({$summary['key_1_rate']}%)"]);
            fputcsv($handle, ['Cancelled (Key 2)', $summary['key_2_count']." ({$summary['key_2_rate']}%)"]);
            fputcsv($handle, ['Webhooks Delivered', $summary['webhooks_delivered']]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'Call ID',
                'Date & Time',
                'Campaign Title',
                'Customer Phone',
                'DTMF Pressed Key',
                'Response Label',
                'Call Status',
                'Duration (Sec)',
                'Webhook Status Code',
                'Webhook Sent At',
            ]);

            $this->getFilteredCallsQuery()->chunk(500, function ($calls) use ($handle) {
                foreach ($calls as $call) {
                    fputcsv($handle, [
                        $call->id,
                        $call->created_at?->format('Y-m-d H:i:s') ?? '-',
                        $call->ivrCampaign?->title ?? 'IVR',
                        $call->phone_number,
                        $call->dtmf_digit ?? 'No Response',
                        $call->dtmf_label ?? '-',
                        $call->status?->value ?? (string) $call->status,
                        (int) $call->duration,
                        $call->webhook_response_code ?? '-',
                        $call->webhook_sent_at?->format('Y-m-d H:i:s') ?? '-',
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
            'breakdown' => $this->getKeyBreakdownProperty(),
            'calls' => $this->getCallsProperty(),
            'campaigns' => $this->getCampaignsProperty(),
            'date_range' => $this->date_range,
        ];
    }
}
