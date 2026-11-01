<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Finance\Deposits;

use App\Filament\User\Resources\Finance\Deposits\Actions\DepositAction;
use App\Models\Deposit;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

use UnitEnum;

final class DepositResource extends Resource
{
    protected static ?string $model = Deposit::class;

    protected static ?string $navigationLabel = 'Wallet Top-Up';

    protected static string|BackedEnum|null $navigationIcon = Tabler::CreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Billing & Finance';

    protected static ?int $navigationSort = 1;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('transaction_id')->label('Trx ID')->searchable(),
                TextColumn::make('amount')->money('BDT')->sortable(),
                TextColumn::make('payment_method')->badge(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('created_at')->label('Time')->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDeposits::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
