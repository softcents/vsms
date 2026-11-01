<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Gateways;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Calling\Gateways\Pages\CreateGateway;
use App\Filament\Admin\Resources\Calling\Gateways\Pages\EditGateway;
use App\Filament\Admin\Resources\Calling\Gateways\Pages\ListGateways;
use App\Filament\User\Resources\Calling\Gateways\Schemas\GatewayForm;
use App\Models\Gateway;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class GatewayResource extends Resource
{
    protected static ?string $model = Gateway::class;

    protected static ?string $navigationLabel = 'SIP Gateways';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Router;

    protected static string|null|UnitEnum $navigationGroup = AdminNavigationGroup::Telephony;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'SIP Gateway';

    protected static ?string $pluralModelLabel = 'SIP Gateways';

    public static function form(Schema $schema): Schema
    {
        return GatewayForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('user.name')->label('Owner (Client)')->default('Admin (Global)')->searchable()->sortable(),
                TextColumn::make('name')->label('Gateway Name')->searchable()->weight('bold')->copyable(),
                TextColumn::make('proxy')->label('Proxy / IP')->formatStateUsing(fn (Gateway $record) => "{$record->proxy}:{$record->port}")->badge()->color('info'),
                TextColumn::make('from_user')->label('Caller ID')->default('-')->badge()->color('primary'),
                TextColumn::make('is_online')
                    ->label('SIP Status')
                    ->badge()
                    ->formatStateUsing(function (Gateway $record) {
                        if (!$record->enabled) {
                            return 'Disabled';
                        }
                        return $record->is_online ? 'ONLINE' : 'OFFLINE';
                    })
                    ->description(fn (Gateway $record) => 'SIP Reg' . ($record->ping_time && $record->ping_time !== 'Active' ? " ({$record->ping_time})" : ''))
                    ->color(function (Gateway $record) {
                        if (!$record->enabled) {
                            return 'gray';
                        }
                        return $record->is_online ? 'success' : 'danger';
                    })
                    ->icon(fn (Gateway $record) => $record->is_online ? Tabler::ActivityHeartbeat : Tabler::PlugConnectedX)
                    ->sortable(),
                ToggleColumn::make('enabled')->label('Active'),
                TextColumn::make('created_at')->label('Created')->dateTime()->sortable(),
            ])
            ->recordActions([
                Action::make('ping_sip')
                    ->label('Ping / Test')
                    ->icon(Tabler::ActivityHeartbeat)
                    ->color('success')
                    ->action(function (Gateway $record) {
                        $res = $record->checkOnlineStatus(true);

                        if ($res['is_online']) {
                            Notification::make()
                                ->title("SIP Gateway ONLINE (UP)")
                                ->body("Gateway [{$record->name}] is live. State: {$res['state']} | Ping: {$res['ping']}")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title("SIP Gateway OFFLINE (DOWN)")
                                ->body("Gateway [{$record->name}] is unreachable. State: {$res['state']}")
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('view_log')
                    ->label('Log')
                    ->tooltip('View connection logs & reason if offline')
                    ->icon(Tabler::Terminal2)
                    ->color(fn (Gateway $record) => $record->is_online ? 'gray' : 'danger')
                    ->modalHeading(fn (Gateway $record) => "SIP Trunk Diagnostics: {$record->name}")
                    ->modalDescription(fn (Gateway $record) => "Real-time gateway state, error cause diagnosis, and connection logs.")
                    ->modalWidth(Width::FourExtraLarge)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(function (Gateway $record) {
                        $diag = $record->getOfflineReasonAndLogs();
                        return view('filament.modals.gateway-logs', [
                            'gateway' => $record,
                            'diag' => $diag,
                        ]);
                    }),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGateways::route('/'),
            'create' => CreateGateway::route('/create'),
            'edit' => EditGateway::route('/{record}/edit'),
        ];
    }
}
