<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Finance\Transactions;

use App\Models\Transaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

use UnitEnum;

final class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationLabel = 'Transactions';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Receipt;

    protected static string|UnitEnum|null $navigationGroup = 'Billing & Finance';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('amount')->money('BDT')->sortable(),
                TextColumn::make('balance_before')->label('Before')->money('BDT'),
                TextColumn::make('balance_after')->label('After')->money('BDT'),
                TextColumn::make('description')->label('Details')->wrap(),
                TextColumn::make('created_at')->label('Date')->dateTime()->sortable(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
