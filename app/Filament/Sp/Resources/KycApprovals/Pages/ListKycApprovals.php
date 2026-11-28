<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\KycApprovals\Pages;

use App\Enums\UserStatus;
use App\Filament\Sp\Resources\KycApprovals\KycApprovalResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

final class ListKycApprovals extends ListRecords
{
    protected static string $resource = KycApprovalResource::class;

    public function getDefaultActiveTab(): ?string
    {
        return 'pending';
    }

    public function getTabs(): array
    {
        $baseQuery = fn () => KycApprovalResource::getEloquentQuery();

        return [
            'pending' => Tab::make('Pending Verification')
                ->icon(Tabler::Clock)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Pending)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Pending)),

            'approved' => Tab::make('Approved KYC')
                ->icon(Tabler::CircleCheck)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Approved)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Approved)),

            'rejected' => Tab::make('Rejected')
                ->icon(Tabler::CircleX)
                ->badge(fn (): int => $baseQuery()->where('status', UserStatus::Rejected)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', UserStatus::Rejected)),

            'all' => Tab::make('All Submissions')
                ->icon(Tabler::List)
                ->badge(fn (): int => $baseQuery()->count()),
        ];
    }
}
