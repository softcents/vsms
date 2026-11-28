<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\AdminNavigationGroup;
use App\Models\Caller;
use App\Models\User;
use App\Services\ReportingService;
use BackedEnum;
use Filament\Pages\Page;
use LaraZeus\Tabler\Tabler;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

final class FinancialReport extends Page
{
    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    public ?string $user_id = null;

    public ?string $caller_id = null;

    public string $call_type = 'all';

    public string $status_filter = 'all';

    public string $search = '';

    public string $active_tab = 'calls';

    public int $per_page = 25;

    public int $page = 1;

    protected static string|BackedEnum|null $navigationIcon = Tabler::ReportAnalytics;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Reports;

    protected static ?string $navigationLabel = 'Financial & Profit Report';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Cost & Profit Analytics';

    protected static ?string $slug = 'reports/profit-loss';

    protected string $view = 'filament.admin.pages.financial-report';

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
        $this->page = 1;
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
        $this->page = 1;
    }

    public function updatedFromDate(): void
    {
        $this->date_range = 'custom';
        $this->page = 1;
    }

    public function updatedToDate(): void
    {
        $this->date_range = 'custom';
        $this->page = 1;
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedStatusFilter(): void
    {
        $this->page = 1;
    }

    public function updatedUserId(): void
    {
        $this->page = 1;
    }

    public function updatedCallerId(): void
    {
        $this->page = 1;
    }

    public function updatedCallType(): void
    {
        $this->page = 1;
    }

    public function updatedPerPage(): void
    {
        $this->page = 1;
    }

    public function setTab(string $tab): void
    {
        $this->active_tab = $tab;
    }

    public function gotoPage(int $pageNumber): void
    {
        $this->page = max(1, $pageNumber);
    }

    public function nextPage(): void
    {
        $this->page++;
    }

    public function previousPage(): void
    {
        if ($this->page > 1) {
            $this->page--;
        }
    }

    public function resetFilters(): void
    {
        $this->date_range = 'this_month';
        $reportingService = app(ReportingService::class);
        [$start, $end] = $reportingService->resolveDateRange('this_month');
        $this->from_date = $start->format('Y-m-d');
        $this->to_date = $end->format('Y-m-d');
        $this->user_id = null;
        $this->caller_id = null;
        $this->call_type = 'all';
        $this->status_filter = 'all';
        $this->search = '';
        $this->page = 1;
    }

    public function exportCsv(): StreamedResponse
    {
        $service = app(ReportingService::class);

        return $service->exportCsv([
            'date_range' => $this->date_range,
            'from_date' => $this->from_date,
            'to_date' => $this->to_date,
            'user_id' => $this->user_id,
            'caller_id' => $this->caller_id,
            'call_type' => $this->call_type,
            'status' => $this->status_filter,
            'search' => $this->search,
        ]);
    }

    public function getViewData(): array
    {
        $service = app(ReportingService::class);

        $filters = [
            'date_range' => $this->date_range,
            'from_date' => $this->from_date,
            'to_date' => $this->to_date,
            'user_id' => $this->user_id,
            'caller_id' => $this->caller_id,
            'call_type' => $this->call_type,
        ];

        // Fetch filtered calls once for fast analytics
        $calls = $service->getFilteredCallsQuery($filters)->get();

        $summary = $service->getFinancialSummary($filters, $calls);
        $allTimeSummary = $service->getAllTimeSummary();
        $chartData = $service->getDailyChartData($filters, $calls);
        $customers = $service->getCustomerBreakdown($filters, $calls);
        $daily = $service->getDailyBreakdown($filters, $calls);
        $trunks = $service->getTrunkBreakdown($filters, $calls);

        $ledger = $service->getDetailedCallLedger(
            $filters,
            $this->per_page,
            $this->page,
            $this->search,
            $this->status_filter
        );

        $usersList = User::query()
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        $callersList = Caller::query()
            ->select('id', 'caller_name', 'caller_number')
            ->orderBy('caller_name')
            ->get();

        return [
            'date_range' => $this->date_range,
            'from_date' => $this->from_date,
            'to_date' => $this->to_date,
            'user_id' => $this->user_id,
            'caller_id' => $this->caller_id,
            'call_type' => $this->call_type,
            'active_tab' => $this->active_tab,
            'status_filter' => $this->status_filter,
            'search' => $this->search,
            'per_page' => $this->per_page,
            'summary' => $summary,
            'allTimeSummary' => $allTimeSummary,
            'chartData' => $chartData,
            'ledger' => $ledger,
            'customers' => $customers,
            'daily' => $daily,
            'trunks' => $trunks,
            'usersList' => $usersList,
            'callersList' => $callersList,
        ];
    }
}
