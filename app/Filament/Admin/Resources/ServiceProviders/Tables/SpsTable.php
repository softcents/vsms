<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Tables;

use App\Filament\Admin\Resources\Customers\Actions\DepositAction;
use App\Filament\Admin\Resources\Customers\Actions\ImpersonateAction;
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

final class SpsTable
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
                TextColumn::make('type')
                    ->label('Role')
                    ->badge()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('SP Full Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parent.username')
                    ->label('Parent Reseller')
                    ->prefix('@')
                    ->placeholder('Direct (Super Admin)')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                TextColumn::make('company_name')
                    ->label('Company')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customers_count')
                    ->label('Customers')
                    ->counts('customers')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('info'),
                TextColumn::make('callers_count')
                    ->label('Caller IDs')
                    ->counts('callers')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('primary'),
                TextColumn::make('balance')
                    ->label('Wallet Balance')
                    ->sortable()
                    ->money('BDT')
                    ->alignCenter(),
                TextColumn::make('pulse_rate')
                    ->label('Pulse Rate')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('custom_domain')
                    ->label('Custom Domain')
                    ->searchable()
                    ->placeholder('Default')
                    ->badge()
                    ->color(fn ($state) => ! empty($state) ? 'primary' : 'gray')
                    ->url(fn ($record) => $record->custom_domain ? 'https://' . $record->custom_domain : null, shouldOpenInNewTab: true),
                TextColumn::make('is_piprapay_active')
                    ->label('PipraPay')
                    ->badge()
                    ->formatStateUsing(fn ($record) => $record->hasActivePiprapay() ? 'Direct Merchant' : 'System Gateway')
                    ->color(fn ($record) => $record->hasActivePiprapay() ? 'success' : 'gray'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('View Details'),
                    DepositAction::make()->label('Add Balance to SP'),
                    \Filament\Actions\Action::make('send_message')
                        ->label('Message SP / Reseller')
                        ->icon(\LaraZeus\Tabler\Tabler::Send)
                        ->color('info')
                        ->modalHeading(fn (\App\Models\User $record) => "Send In-App Notification to {$record->name}")
                        ->schema([
                            \Filament\Forms\Components\TextInput::make('title')
                                ->label('Title')
                                ->placeholder('e.g. Account Top-Up / Route Status Notice')
                                ->required(),
                            \Filament\Forms\Components\Select::make('type')
                                ->label('Style')
                                ->options([
                                    'info' => 'Info',
                                    'success' => 'Success',
                                    'warning' => 'Warning',
                                    'danger' => 'Urgent',
                                ])
                                ->default('info')
                                ->required(),
                            \Filament\Forms\Components\Textarea::make('message')
                                ->label('Message')
                                ->rows(4)
                                ->required(),
                        ])
                        ->action(function (array $data, \App\Models\User $record) {
                            $admin = auth()->user();
                            $notif = \Filament\Notifications\Notification::make()
                                ->title($data['title'])
                                ->body("From Super Admin ({$admin->name}): " . $data['message']);

                            match ($data['type']) {
                                'success' => $notif->success(),
                                'warning' => $notif->warning(),
                                'danger' => $notif->danger(),
                                default => $notif->info(),
                            };

                            $notif->sendToDatabase($record);

                            \Filament\Notifications\Notification::make()
                                ->title('Delivered')
                                ->body("Message sent to SP {$record->name}.")
                                ->success()
                                ->send();
                        }),
                    EditAction::make()->label('Edit SP'),
                    ImpersonateAction::make()->label('Login as SP'),
                    DeleteAction::make(),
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
