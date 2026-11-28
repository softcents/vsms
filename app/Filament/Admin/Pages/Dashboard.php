<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;

final class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected bool $persistsFiltersInSession = true;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'sm' => 2,
                'md' => 3,
                'lg' => 3,
            ])
            ->components([
                Select::make('date_range')
                    ->label('Filter By Date')
                    ->prefixIcon(Tabler::Calendar)
                    ->options([
                        'all_time' => 'All Time',
                        'today' => 'Today',
                        'yesterday' => 'Yesterday',
                        'this_week' => 'This Week',
                        'last_7_days' => 'Last 7 Days',
                        'this_month' => 'This Month',
                        'last_month' => 'Last Month',
                        'this_year' => 'This Year',
                        'custom' => 'Custom Date Range',
                    ])
                    ->default('this_month')
                    ->live(),
                DatePicker::make('startDate')
                    ->label('From Date')
                    ->prefixIcon(Tabler::CalendarEvent)
                    ->visible(fn ($get) => $get('date_range') === 'custom')
                    ->live(),
                DatePicker::make('endDate')
                    ->label('To Date')
                    ->prefixIcon(Tabler::CalendarEvent)
                    ->visible(fn ($get) => $get('date_range') === 'custom')
                    ->live(),
            ]);
    }
}
