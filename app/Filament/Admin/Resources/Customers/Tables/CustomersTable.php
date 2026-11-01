<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Customers\Tables;

use App\Enums\UserStatus;
use App\Filament\Admin\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Admin\Resources\Customers\Actions\DepositAction;
use App\Filament\Admin\Resources\Customers\Actions\ImpersonateAction;
use App\Models\User;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

final class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('User ID')
                    ->prefix('#')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('username')
                    ->label('User Name (Identity)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Full Name')
                    ->description(fn (User $record) => $record->company_name ?: null)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company_name')
                    ->label('Company')
                    ->placeholder('Personal / Individual')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parent.username')
                    ->label('Reseller (SP)')
                    ->prefix('@')
                    ->placeholder('Direct Platform')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('balance')
                    ->label('Balance')
                    ->searchable()
                    ->sortable()
                    ->money('BDT')
                    ->alignCenter(),
                TextColumn::make('tariffPlan.name')
                    ->label('Tariff Plan')
                    ->badge()
                    ->color('info')
                    ->default('Standard Plan')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->toggledHiddenByDefault(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ApprovalAction::make()
                    ->hidden(fn (User $record) => $record->status !== UserStatus::Pending),
                ActionGroup::make([
                    ViewAction::make()->label('View Details'),
                    DepositAction::make(),
                    EditAction::make()->label('Edit Customer'),
                    ImpersonateAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
