<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Pages;

use App\Enums\UserType;
use App\Filament\Admin\Resources\ServiceProviders\SpResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

final class ListSps extends ListRecords
{
    protected static string $resource = SpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('New Reseller (SP / SSP)'),
        ];
    }

    public function getTabs(): array
    {
        $baseQuery = fn () => SpResource::getEloquentQuery();

        return [
            'all' => Tab::make('All Resellers')
                ->icon(Tabler::UsersGroup)
                ->badge(fn (): int => $baseQuery()->count()),

            'sp' => Tab::make('Resellers (SP)')
                ->icon(Tabler::BuildingStore)
                ->badge(fn (): int => $baseQuery()->where('type', UserType::Sp)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', UserType::Sp)),

            'ssp' => Tab::make('Sub-Resellers (SSP)')
                ->icon(Tabler::GitBranch)
                ->badge(fn (): int => $baseQuery()->where('type', UserType::Ssp)->count())
                ->badgeColor('primary')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', UserType::Ssp)),
        ];
    }
}
