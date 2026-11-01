<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Pages;

use App\Enums\UserStatus;
use App\Filament\Sp\Resources\Customers\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

final class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('New Customer'),
        ];
    }

    public function getTabs(): array
    {
        $baseQuery = fn () => CustomerResource::getEloquentQuery();

        return [
            'all' => Tab::make('All Accounts')
                ->icon(Tabler::Users)
                ->badge(fn (): int => $baseQuery()->count()),

            'customers' => Tab::make('Customers')
                ->icon(Tabler::User)
                ->badge(fn (): int => $baseQuery()->where('type', \App\Enums\UserType::User)->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('type', \App\Enums\UserType::User)),

            'resellers' => Tab::make('Sub-Resellers (SSP)')
                ->icon(Tabler::GitBranch)
                ->badge(fn (): int => $baseQuery()->whereIn('type', [\App\Enums\UserType::Ssp, \App\Enums\UserType::Sp])->count())
                ->badgeColor('primary')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('type', [\App\Enums\UserType::Ssp, \App\Enums\UserType::Sp])),

            'pending' => Tab::make('Pending Approval')
                ->icon(Tabler::Clock)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Pending)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Pending)),

            'approved' => Tab::make('Approved')
                ->icon(Tabler::CircleCheck)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Approved)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Approved)),

            'rejected' => Tab::make('Rejected')
                ->icon(Tabler::CircleX)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Rejected)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Rejected)),

            'banned' => Tab::make('Banned')
                ->icon(Tabler::UserX)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Banned)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Banned)),
        ];
    }
}
