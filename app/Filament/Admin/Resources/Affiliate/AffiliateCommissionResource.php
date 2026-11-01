<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Affiliate;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Affiliate\Pages\ListAffiliateCommissions;
use App\Models\AffiliateCommission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class AffiliateCommissionResource extends Resource
{
    protected static ?string $model = AffiliateCommission::class;

    protected static ?string $navigationLabel = 'Affiliate Commissions';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Coins;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Finance;

    protected static ?int $navigationSort = 4;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                TextColumn::make('affiliate.username')
                    ->label('Affiliate (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable(['username', 'name', 'id'])
                    ->description(fn (AffiliateCommission $record) => ($record->affiliate?->name ?? '') . ' • #' . $record->affiliate_id)
                    ->weight('bold'),
                TextColumn::make('referred.username')
                    ->label('Referred Client (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('info')
                    ->searchable(['username', 'name', 'id'])
                    ->description(fn (AffiliateCommission $record) => ($record->referred?->name ?? '') . ' • #' . $record->referred_id),
                TextColumn::make('deposit.id')
                    ->label('Deposit #')
                    ->formatStateUsing(fn ($state) => $state ? "#DEP-{$state}" : '-')
                    ->fontFamily('mono'),
                TextColumn::make('deposit_amount')
                    ->label('Deposit (BDT)')
                    ->money('BDT')
                    ->sortable()
                    ->fontFamily('mono'),
                TextColumn::make('commission_rate')
                    ->label('Rate %')
                    ->formatStateUsing(fn ($state) => "{$state}%")
                    ->badge()
                    ->color('info')
                    ->fontFamily('mono'),
                TextColumn::make('commission_amount')
                    ->label('Commission Earned')
                    ->money('BDT')
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->fontFamily('mono'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'approved' => 'Approved',
                        'pending' => 'Pending',
                        'rejected' => 'Rejected',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAffiliateCommissions::route('/'),
        ];
    }
}
