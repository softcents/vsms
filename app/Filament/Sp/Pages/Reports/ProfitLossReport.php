<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages\Reports;

use App\Enums\CallStatus;
use App\Enums\CallType;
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

final class ProfitLossReport extends Page
{
    use WithPagination;

    #[Url]
    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    #[Url]
    public string $customer_id = 'all';

    #[Url]
    public string $call_type = 'all';

    #[Url]
    public string $operator_filter = 'all';

    #[Url]
    public string $search = '';

    #[Url]
    public string $active_tab = 'clients'; // 'clients', 'operators', 'ledger', 'trend'

    public int $per_page = 25;

    protected static string|BackedEnum|null $navigationIcon = Tabler::ChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Reports & Analytics';

    protected static ?string $navigationLabel = 'Profit & Loss (P&L) Report';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Reseller Advance Profit & Loss (P&L) Statement';

    protected static ?string $slug = 'reports/profit-loss';

    protected string $view = 'filament.sp.pages.reports.profit-loss-report';

    public function mount(): void
    {
        $this->date_range = request()->query('date_range', $this->date_range ?: 'this_month');
        $this->customer_id = request()->query('customer_id', $this->customer_id ?: 'all');
        $this->operator_filter = request()->query('operator_filter', $this->operator_filter ?: 'all');
        $this->active_tab = request()->query('active_tab', $this->active_tab ?: 'clients');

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

    public function updatedCustomerId(): void
    {
        $this->resetPage();
    }

    public function updatedOperatorFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCallType(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedActiveTab(): void
    {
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

    public function getFilteredCallsQuery(): Builder
    {
        $customerIds = Auth::user()->customers()->pluck('id');

        $query = Call::withoutGlobalScopes()
            ->with(['caller', 'audio', 'campaign', 'ivrCampaign', 'user'])
            ->whereIn('user_id', $customerIds);

        if ($this->customer_id !== 'all') {
            $query->where('user_id', (int) $this->customer_id);
        }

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

        if ($this->call_type !== 'all') {
            if ($this->call_type === 'quick') {
                $query->whereNull('campaign_id')->whereNull('ivr_campaign_id');
            } elseif ($this->call_type === 'ivr') {
                $query->where(fn ($q) => $q->where('type', CallType::IVR)->orWhereNotNull('ivr_campaign_id'));
            } else {
                $query->where('type', $this->call_type);
            }
        }

        if ($this->operator_filter !== 'all') {
            $opPrefixes = match ($this->operator_filter) {
                'gp' => ['17', '13', '017', '013', '88017', '88013'],
                'robi' => ['18', '018', '88018'],
                'airtel' => ['16', '016', '88016'],
                'banglalink' => ['19', '14', '019', '014', '88019', '88014'],
                'teletalk' => ['15', '015', '88015'],
                default => [],
            };

            if (! empty($opPrefixes)) {
                $query->where(function (Builder $q) use ($opPrefixes) {
                    foreach ($opPrefixes as $p) {
                        $q->orWhere('phone_number', 'LIKE', "%{$p}%");
                    }
                });
            }
        }

        if (! empty($this->search)) {
            $s = mb_trim($this->search);
            $query->where('phone_number', 'LIKE', "%{$s}%");
        }

        return $query;
    }

    public function getExecutiveSummaryProperty(): array
    {
        $query = $this->getFilteredCallsQuery();

        $stats = (clone $query)->selectRaw('
            COUNT(*) as total_calls,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed_calls,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as failed_calls,
            SUM(CASE WHEN status = ? THEN duration ELSE 0 END) as total_duration,
            SUM(cost) as total_sales
        ', [
            CallStatus::Completed->value,
            CallStatus::Failed->value,
            CallStatus::Completed->value,
        ])->first();

        $totalCalls = (int) ($stats->total_calls ?? 0);
        $completedCalls = (int) ($stats->completed_calls ?? 0);
        $totalDuration = (int) ($stats->total_duration ?? 0);
        $totalSales = (float) ($stats->total_sales ?? 0.0);

        $spPulseRate = (float) (Auth::user()->pulse_rate ?: 0.06);
        $spPulseDur = max(1, (int) (Auth::user()->pulse_duration ?: 30));

        $totalPulses = ceil($totalDuration / $spPulseDur);
        $wholesaleCost = $totalPulses * $spPulseRate;
        $grossProfit = max(0.0, $totalSales - $wholesaleCost);
        $profitMargin = $totalSales > 0 ? round(($grossProfit / $totalSales) * 100, 2) : 0.0;
        $asr = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0.0;

        $activeClientsCount = (clone $query)->where('status', CallStatus::Completed->value)->distinct('user_id')->count('user_id');
        $arpu = $activeClientsCount > 0 ? round($grossProfit / $activeClientsCount, 2) : 0.0;

        return [
            'total_calls' => $totalCalls,
            'completed_calls' => $completedCalls,
            'total_duration' => $totalDuration,
            'total_duration_formatted' => $this->formatDuration($totalDuration),
            'total_pulses' => $totalPulses,
            'total_sales' => $totalSales,
            'wholesale_cost' => $wholesaleCost,
            'gross_profit' => $grossProfit,
            'profit_margin' => $profitMargin,
            'asr' => $asr,
            'active_clients' => $activeClientsCount,
            'arpu' => $arpu,
        ];
    }

    public function getClientsBreakdownProperty(): array
    {
        $sp = Auth::user();
        $clients = $sp->customers()->get();
        $spPulseRate = (float) ($sp->pulse_rate ?: 0.06);
        $spPulseDur = max(1, (int) ($sp->pulse_duration ?: 30));

        $breakdown = [];
        foreach ($clients as $client) {
            $clientQuery = (clone $this->getFilteredCallsQuery())->where('user_id', $client->id);

            $stats = (clone $clientQuery)->selectRaw('
                COUNT(*) as total_calls,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed_calls,
                SUM(CASE WHEN status = ? THEN duration ELSE 0 END) as duration,
                SUM(cost) as revenue
            ', [CallStatus::Completed->value, CallStatus::Completed->value])->first();

            $totalCalls = (int) ($stats->total_calls ?? 0);
            if ($totalCalls === 0 && $this->customer_id === (string) $client->id) {
                // Keep if specifically filtered
            } elseif ($totalCalls === 0 && $this->customer_id !== 'all') {
                continue;
            }

            $completed = (int) ($stats->completed_calls ?? 0);
            $dur = (int) ($stats->duration ?? 0);
            $revenue = (float) ($stats->revenue ?? 0.0);

            $pulses = ceil($dur / $spPulseDur);
            $wholesale = $pulses * $spPulseRate;
            $profit = max(0.0, $revenue - $wholesale);
            $marginPct = $revenue > 0 ? round(($profit / $revenue) * 100, 1) : 0.0;
            $asr = $totalCalls > 0 ? round(($completed / $totalCalls) * 100, 1) : 0.0;

            $clientRate = (float) ($client->pulse_rate ?? $client->tariffPlan?->selling_rate ?? 0.25);
            $clientPulse = (int) ($client->pulse_duration ?? $client->tariffPlan?->pulse_duration ?? 10);

            $breakdown[] = [
                'id' => $client->id,
                'name' => $client->name,
                'company' => $client->company_name ?? '-',
                'phone' => $client->phone,
                'balance' => (float) $client->balance,
                'client_rate' => $clientRate,
                'client_pulse' => $clientPulse,
                'total_calls' => $totalCalls,
                'completed_calls' => $completed,
                'asr' => $asr,
                'duration' => $dur,
                'duration_formatted' => $this->formatDuration($dur),
                'pulses' => $pulses,
                'revenue' => $revenue,
                'wholesale' => $wholesale,
                'profit' => $profit,
                'margin_pct' => $marginPct,
                'is_low_margin' => $marginPct < 10.0 && $totalCalls > 0,
            ];
        }

        // Sort by profit descending
        usort($breakdown, fn ($a, $b) => $b['profit'] <=> $a['profit']);

        return $breakdown;
    }

    public function getOperatorsBreakdownProperty(): array
    {
        $sp = Auth::user();
        $spPulseRate = (float) ($sp->pulse_rate ?: 0.06);
        $spPulseDur = max(1, (int) ($sp->pulse_duration ?: 30));

        $calls = (clone $this->getFilteredCallsQuery())
            ->where('status', CallStatus::Completed->value)
            ->get(['phone_number', 'duration', 'cost']);

        $operators = [
            'GP' => ['name' => 'Grameenphone', 'code' => '017, 013', 'color' => 'bg-blue-500', 'textColor' => 'text-blue-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
            'Robi' => ['name' => 'Robi', 'code' => '018', 'color' => 'bg-red-500', 'textColor' => 'text-red-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
            'Banglalink' => ['name' => 'Banglalink', 'code' => '019, 014', 'color' => 'bg-orange-500', 'textColor' => 'text-orange-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
            'Teletalk' => ['name' => 'Teletalk', 'code' => '015', 'color' => 'bg-emerald-500', 'textColor' => 'text-emerald-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
            'Airtel' => ['name' => 'Airtel', 'code' => '016', 'color' => 'bg-rose-500', 'textColor' => 'text-rose-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
            'Other' => ['name' => 'Other / Landline', 'code' => 'PSTN/IP', 'color' => 'bg-gray-500', 'textColor' => 'text-gray-600', 'calls' => 0, 'duration' => 0, 'revenue' => 0.0, 'wholesale' => 0.0, 'profit' => 0.0],
        ];

        foreach ($calls as $call) {
            $phone = preg_replace('/[^0-9]/', '', (string) $call->phone_number);
            if (str_starts_with($phone, '880')) {
                $prefix = mb_substr($phone, 3, 2);
            } elseif (str_starts_with($phone, '0')) {
                $prefix = mb_substr($phone, 1, 2);
            } else {
                $prefix = mb_substr($phone, 0, 2);
            }

            $key = match ($prefix) {
                '17', '13' => 'GP',
                '18' => 'Robi',
                '19', '14' => 'Banglalink',
                '15' => 'Teletalk',
                '16' => 'Airtel',
                default => 'Other',
            };

            $dur = (int) $call->duration;
            $rev = (float) $call->cost;
            $pulses = ceil($dur / $spPulseDur);
            $cost = $pulses * $spPulseRate;
            $profit = max(0.0, $rev - $cost);

            $operators[$key]['calls']++;
            $operators[$key]['duration'] += $dur;
            $operators[$key]['revenue'] += $rev;
            $operators[$key]['wholesale'] += $cost;
            $operators[$key]['profit'] += $profit;
        }

        $result = [];
        $totalRev = array_sum(array_column($operators, 'revenue'));

        foreach ($operators as $key => $op) {
            $share = $totalRev > 0 ? round(($op['revenue'] / $totalRev) * 100, 1) : 0.0;
            $marginPct = $op['revenue'] > 0 ? round(($op['profit'] / $op['revenue']) * 100, 1) : 0.0;

            $result[] = array_merge($op, [
                'key' => $key,
                'share_pct' => $share,
                'margin_pct' => $marginPct,
                'duration_formatted' => $this->formatDuration($op['duration']),
            ]);
        }

        return $result;
    }

    public function getDailyTrendProperty(): array
    {
        $sp = Auth::user();
        $spPulseRate = (float) ($sp->pulse_rate ?: 0.06);
        $spPulseDur = max(1, (int) ($sp->pulse_duration ?: 30));

        $calls = (clone $this->getFilteredCallsQuery())
            ->where('status', CallStatus::Completed->value)
            ->selectRaw('DATE(COALESCE(initiated_at, created_at)) as period,
                COUNT(*) as count,
                SUM(duration) as duration,
                SUM(cost) as revenue')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $trend = [];
        foreach ($calls as $c) {
            $dur = (int) $c->duration;
            $rev = (float) $c->revenue;
            $pulses = ceil($dur / $spPulseDur);
            $wholesale = $pulses * $spPulseRate;
            $profit = max(0.0, $rev - $wholesale);
            $marginPct = $rev > 0 ? round(($profit / $rev) * 100, 1) : 0.0;

            $trend[] = [
                'date' => Carbon::parse($c->period)->format('d M, Y (D)'),
                'raw_date' => $c->period,
                'calls' => (int) $c->count,
                'duration_formatted' => $this->formatDuration($dur),
                'revenue' => $rev,
                'wholesale' => $wholesale,
                'profit' => $profit,
                'margin_pct' => $marginPct,
            ];
        }

        return $trend;
    }

    public function getCallsLedgerProperty(): LengthAwarePaginator
    {
        return $this->getFilteredCallsQuery()
            ->orderByDesc('id')
            ->paginate($this->per_page);
    }

    public function calculateCallMargin(Call $call): array
    {
        $spPulseRate = (float) (Auth::user()->pulse_rate ?: 0.06);
        $spPulseDur = max(1, (int) (Auth::user()->pulse_duration ?: 30));

        $clientCost = (float) $call->cost;
        if ($call->status !== CallStatus::Completed || (float) $call->duration <= 0) {
            return ['wholesale' => 0.0, 'profit' => 0.0, 'margin_pct' => 0.0];
        }

        $pulses = ceil((float) $call->duration / $spPulseDur);
        $wholesale = $pulses * $spPulseRate;
        $profit = max(0.0, $clientCost - $wholesale);
        $marginPct = $clientCost > 0 ? round(($profit / $clientCost) * 100, 1) : 0.0;

        return [
            'wholesale' => $wholesale,
            'profit' => $profit,
            'margin_pct' => $marginPct,
        ];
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

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'reseller_pl_statement_'.Auth::id().'_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['--- RESELLER PROFIT & LOSS (P&L) AUDIT STATEMENT ---']);
            fputcsv($handle, ['Service Provider / Reseller', Auth::user()->name]);
            fputcsv($handle, ['Wholesale Rate Base', 'BDT '.Auth::user()->pulse_rate.' / '.Auth::user()->pulse_duration.'s']);
            fputcsv($handle, ['Date Range Preset', $this->date_range]);
            fputcsv($handle, ['From Date', $this->from_date]);
            fputcsv($handle, ['To Date', $this->to_date]);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);

            $summary = $this->executive_summary;
            fputcsv($handle, ['=== EXECUTIVE SUMMARY ===']);
            fputcsv($handle, ['Gross Retail Sales (BDT)', number_format($summary['total_sales'], 4)]);
            fputcsv($handle, ['Wholesale Purchase Cost (BDT)', number_format($summary['wholesale_cost'], 4)]);
            fputcsv($handle, ['Net Gross Profit (BDT)', number_format($summary['gross_profit'], 4)]);
            fputcsv($handle, ['Profit Margin (%)', $summary['profit_margin'].'%']);
            fputcsv($handle, ['Total Calls Dispatched', $summary['total_calls']]);
            fputcsv($handle, ['Answered Calls (ASR %)', $summary['completed_calls'].' ('.$summary['asr'].'%)']);
            fputcsv($handle, ['Total Billable Duration', $summary['total_duration_formatted']]);
            fputcsv($handle, []);

            fputcsv($handle, ['=== CLIENT-BY-CLIENT P&L STATEMENT ===']);
            fputcsv($handle, [
                'Client ID',
                'Client Name',
                'Company',
                'Phone',
                'Current Balance (BDT)',
                'Configured Retail Rate',
                'Total Calls',
                'Answered Calls',
                'ASR (%)',
                'Duration (MM:SS)',
                'Gross Revenue (BDT)',
                'SP Wholesale Cost (BDT)',
                'Net Profit (BDT)',
                'Margin (%)',
            ]);

            foreach ($this->clients_breakdown as $cb) {
                fputcsv($handle, [
                    $cb['id'],
                    $cb['name'],
                    $cb['company'],
                    $cb['phone'],
                    number_format($cb['balance'], 2),
                    'BDT '.$cb['client_rate'].'/'.$cb['client_pulse'].'s',
                    $cb['total_calls'],
                    $cb['completed_calls'],
                    $cb['asr'].'%',
                    $cb['duration_formatted'],
                    number_format($cb['revenue'], 4),
                    number_format($cb['wholesale'], 4),
                    number_format($cb['profit'], 4),
                    $cb['margin_pct'].'%',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['=== OPERATOR-BY-OPERATOR BREAKDOWN ===']);
            fputcsv($handle, ['Operator', 'Prefix Codes', 'Answered Calls', 'Duration', 'Gross Revenue (BDT)', 'Wholesale Cost (BDT)', 'Profit (BDT)', 'Margin (%)', 'Revenue Share (%)']);
            foreach ($this->operators_breakdown as $ob) {
                fputcsv($handle, [
                    $ob['name'],
                    $ob['code'],
                    $ob['calls'],
                    $ob['duration_formatted'],
                    number_format($ob['revenue'], 4),
                    number_format($ob['wholesale'], 4),
                    number_format($ob['profit'], 4),
                    $ob['margin_pct'].'%',
                    $ob['share_pct'].'%',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    protected function getViewData(): array
    {
        return [
            'summary' => $this->getExecutiveSummaryProperty(),
            'clients_breakdown' => $this->getClientsBreakdownProperty(),
            'operators_breakdown' => $this->getOperatorsBreakdownProperty(),
            'daily_trend' => $this->getDailyTrendProperty(),
            'calls_ledger' => $this->getCallsLedgerProperty(),
            'customers' => Auth::user()->customers()->get(['id', 'name', 'phone']),
            'date_range' => $this->date_range,
            'active_tab' => $this->active_tab,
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
