<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\Reports;

use App\Enums\CallStatus;
use App\Enums\UserNavigationGroup;
use App\Models\Campaign;
use App\Models\IvrCampaign;
use App\Services\ReportingService;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

final class CampaignAnalyticsReport extends Page
{
    use WithPagination;

    public string $date_range = 'this_month';

    public ?string $from_date = null;

    public ?string $to_date = null;

    public string $campaign_type = 'all';

    public string $status_filter = 'all';

    public string $search = '';

    public int $per_page = 15;

    public string $filter_label = 'This Month';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Speakerphone;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Reports;

    protected static ?string $navigationLabel = 'Campaign Performance Report';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Campaign Performance & Delivery Analytics';

    protected static ?string $slug = 'reports/campaigns';

    protected string $view = 'filament.user.pages.reports.campaign-analytics-report';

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

    public function updatedCampaignType(): void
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

    public function resetFilters(): void
    {
        $this->date_range = 'this_month';
        $this->from_date = now()->startOfMonth()->toDateString();
        $this->to_date = now()->endOfMonth()->toDateString();
        $this->campaign_type = 'all';
        $this->status_filter = 'all';
        $this->search = '';
        $this->resetPage();
    }

    public function getPaginatedCampaigns(): LengthAwarePaginator
    {
        $all = $this->getUnifiedCampaigns();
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
        $campaigns = $this->getUnifiedCampaigns();

        $totalCampaigns = $campaigns->count();
        $totalContacts = (int) $campaigns->sum('total_calls');
        $totalAnswered = (int) $campaigns->sum('completed_calls');
        $asr = $totalContacts > 0 ? round(($totalAnswered / $totalContacts) * 100, 1) : 0.0;
        $totalDurationSec = (int) $campaigns->sum('duration');
        $totalSpend = (float) $campaigns->sum('cost');

        return [
            'total_campaigns' => $totalCampaigns,
            'total_contacts' => $totalContacts,
            'total_answered' => $totalAnswered,
            'asr_rate' => $asr,
            'total_duration' => $this->formatSeconds($totalDurationSec),
            'total_spend' => $totalSpend,
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $campaigns = $this->getUnifiedCampaigns();
        $fileName = 'campaign_analytics_'.now()->format('Y_m_d_His').'.csv';

        return response()->streamDownload(function () use ($campaigns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Campaign ID',
                'Type',
                'Title',
                'Caller ID',
                'Audience Group',
                'Audio / Prompt',
                'Status',
                'Total Contacts',
                'Answered Calls',
                'Failed Calls',
                'Answer Rate (ASR %)',
                'Talk Time (Seconds)',
                'Total Cost (BDT)',
                'Created At',
            ]);

            foreach ($campaigns as $c) {
                fputcsv($handle, [
                    $c->id,
                    $c->type_label,
                    $c->title,
                    $c->caller,
                    $c->group,
                    $c->audio,
                    mb_strtoupper($c->status),
                    $c->total_calls,
                    $c->completed_calls,
                    $c->failed_calls,
                    $c->asr_rate.'%',
                    $c->duration,
                    number_format($c->cost, 4, '.', ''),
                    $c->created_at ? Carbon::parse($c->created_at)->format('Y-m-d H:i:s') : 'N/A',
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
            'campaigns' => $this->getPaginatedCampaigns(),
            'dateLabel' => $dateLabel,
            'date_range' => $this->date_range,
        ];
    }

    protected function getUnifiedCampaigns(): Collection
    {
        $userId = Auth::id();
        $reporting = app(ReportingService::class);
        [$start, $end] = $reporting->resolveDateRange($this->date_range, $this->from_date, $this->to_date);

        $results = collect();

        // 1. Bulk Broadcast Campaigns
        if ($this->campaign_type === 'all' || $this->campaign_type === 'broadcast') {
            $broadcasts = Campaign::withoutGlobalScopes()
                ->where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->when($this->status_filter !== 'all', fn ($q) => $q->where('status', $this->status_filter))
                ->when($this->search !== '', fn ($q) => $q->where('title', 'ilike', '%'.$this->search.'%'))
                ->with(['caller', 'group', 'audio'])
                ->withCount([
                    'calls as total_calls_count',
                    'calls as completed_calls_count' => fn ($q) => $q->where('status', CallStatus::Completed->value),
                ])
                ->withSum([
                    'calls as total_duration' => fn ($q) => $q->where('status', CallStatus::Completed->value),
                ], 'duration')
                ->withSum('calls as total_cost', 'cost')
                ->latest()
                ->get();

            foreach ($broadcasts as $bc) {
                $total = (int) ($bc->total_calls_count ?? 0);
                $completed = (int) ($bc->completed_calls_count ?? 0);
                $asr = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
                $statusVal = is_object($bc->status) ? $bc->status->value : (string) $bc->status;
                $durationSec = (int) ($bc->total_duration ?? 0);

                $results->push((object) [
                    'id' => $bc->id,
                    'type' => 'broadcast',
                    'type_label' => 'Bulk Broadcast',
                    'title' => $bc->title,
                    'caller' => $bc->caller?->phone_number ?? 'Default',
                    'group' => $bc->group?->name ?? 'Direct List',
                    'audio' => $bc->audio?->name ?? 'Custom Audio',
                    'status' => $statusVal,
                    'total_calls' => $total,
                    'completed_calls' => $completed,
                    'failed_calls' => max(0, $total - $completed),
                    'asr_rate' => $asr,
                    'duration' => $durationSec,
                    'formatted_duration' => $this->formatSeconds($durationSec),
                    'cost' => (float) ($bc->total_cost ?? 0.0),
                    'created_at' => $bc->created_at,
                    'scheduled_at' => $bc->scheduled_at,
                    'view_url' => "/calling/campaigns/{$bc->id}",
                    'calls_report_url' => '/reports/calls?call_type=marketing&search='.urlencode($bc->title),
                    'responses_url' => null,
                ]);
            }
        }

        // 2. Interactive IVR Campaigns
        if ($this->campaign_type === 'all' || $this->campaign_type === 'ivr') {
            $ivrs = IvrCampaign::withoutGlobalScopes()
                ->where('user_id', $userId)
                ->whereBetween('created_at', [$start, $end])
                ->when($this->status_filter !== 'all', fn ($q) => $q->where('status', $this->status_filter))
                ->when($this->search !== '', fn ($q) => $q->where('title', 'ilike', '%'.$this->search.'%'))
                ->with(['caller', 'group', 'audio'])
                ->withCount([
                    'calls as total_calls_count',
                    'calls as completed_calls_count' => fn ($q) => $q->where('status', CallStatus::Completed->value),
                    'calls as dtmf_responses_count' => fn ($q) => $q->whereNotNull('dtmf_digit'),
                ])
                ->withSum([
                    'calls as total_duration' => fn ($q) => $q->where('status', CallStatus::Completed->value),
                ], 'duration')
                ->withSum('calls as total_cost', 'cost')
                ->latest()
                ->get();

            foreach ($ivrs as $ivr) {
                $total = (int) ($ivr->total_calls_count ?? $ivr->total_calls ?? 0);
                $completed = (int) ($ivr->completed_calls_count ?? $ivr->completed_calls ?? 0);
                $asr = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;
                $dtmfCount = (int) ($ivr->dtmf_responses_count ?? 0);
                $statusVal = (string) $ivr->status;
                $durationSec = (int) ($ivr->total_duration ?? 0);

                $results->push((object) [
                    'id' => $ivr->id,
                    'type' => 'ivr',
                    'type_label' => 'Interactive IVR',
                    'title' => $ivr->title,
                    'caller' => $ivr->caller?->phone_number ?? 'Default',
                    'group' => $ivr->group?->name ?? 'Direct List',
                    'audio' => $ivr->audio_mode === 'tts' ? 'TTS Engine' : ($ivr->audio?->name ?? 'Audio Prompt'),
                    'status' => $statusVal,
                    'total_calls' => $total,
                    'completed_calls' => $completed,
                    'failed_calls' => max(0, $total - $completed),
                    'dtmf_count' => $dtmfCount,
                    'asr_rate' => $asr,
                    'duration' => $durationSec,
                    'formatted_duration' => $this->formatSeconds($durationSec),
                    'cost' => (float) ($ivr->total_cost ?? 0.0),
                    'created_at' => $ivr->created_at,
                    'scheduled_at' => $ivr->scheduled_at,
                    'view_url' => "/calling/ivr-campaigns/{$ivr->id}",
                    'calls_report_url' => '/reports/calls?call_type=ivr&search='.urlencode($ivr->title),
                    'responses_url' => "/reports/ivr-responses?ivr_campaign_id={$ivr->id}",
                ]);
            }
        }

        return $results->sortByDesc('created_at')->values();
    }
}
