<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Callers;

use App\Filament\Sp\Resources\Calling\Callers\Pages\CreateCaller;
use App\Filament\Sp\Resources\Calling\Callers\Pages\EditCaller;
use App\Filament\Sp\Resources\Calling\Callers\Pages\ListCallers;
use App\Filament\User\Resources\Calling\Callers\Schemas\CallerForm;
use App\Models\Caller;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class CallerResource extends Resource
{
    protected static ?string $model = Caller::class;

    protected static ?string $slug = 'callers';

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?string $navigationLabel = 'Caller IDs';

    protected static string|BackedEnum|null $navigationIcon = Tabler::IdBadge;

    protected static ?string $modelLabel = 'Caller ID';

    protected static ?string $pluralModelLabel = 'Caller IDs';

    protected static ?int $navigationSort = 5;

    public static function getNavigationBadge(): ?string
    {
        $count = self::getEloquentQuery()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return CallerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', direction: 'desc')
            ->columns([
                TextColumn::make('caller_number')
                    ->label('Caller ID (Number)')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('caller_name')
                    ->label('Caller Display Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('trunk_name')
                    ->label('SIP Gateway / Trunk')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                TextColumn::make('assigned_customers_count')
                    ->label('Assigned to My Clients')
                    ->state(fn (Caller $record): int => $record->users()
                        ->where('users.parent_id', auth()->id())
                        ->count())
                    ->badge()
                    ->color('primary')
                    ->alignCenter()
                    ->formatStateUsing(fn (int $state): string => "{$state} Client(s)"),
                TextColumn::make('max_concurrency')
                    ->label('Max Channels')
                    ->badge()
                    ->color('gray')
                    ->alignCenter()
                    ->formatStateUsing(fn (int $state): string => $state > 0 ? "{$state} Calls" : 'Unlimited'),
                IconColumn::make('is_online')
                    ->label('Online')
                    ->boolean()
                    ->alignCenter(),
                ToggleColumn::make('enabled')
                    ->label('Active'),
            ])
            ->recordActions([
                Action::make('assign_to_clients')
                    ->label('Assign to Customers')
                    ->icon(Tabler::UsersPlus)
                    ->color('primary')
                    ->modalWidth(Width::Large)
                    ->modalHeading(fn (Caller $record): string => "Assign Caller ID {$record->caller_name} <{$record->caller_number}>")
                    ->modalDescription('Select which of your Customers or Sub-Resellers are allowed to use this Caller ID.')
                    ->fillForm(fn (Caller $record): array => [
                        'assign_all_clients' => false,
                        'client_ids' => $record->users()
                            ->where('users.parent_id', auth()->id())
                            ->pluck('users.id')
                            ->toArray(),
                    ])
                    ->schema([
                        Toggle::make('assign_all_clients')
                            ->label(fn (): string => 'Assign to ALL My Customers & Sub-Resellers (' . User::where('parent_id', auth()->id())->count() . ' Accounts)')
                            ->helperText('Turn on to give this Caller ID to every Customer and Sub-Reseller under your agency.')
                            ->live(),
                        Select::make('client_ids')
                            ->label('Select Specific Customers / Sub-Resellers')
                            ->options(fn (): array => User::where('parent_id', auth()->id())
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (User $u): array => [
                                    $u->id => '[' . ($u->isSp() ? 'Reseller' : 'Customer') . "] {$u->name} (@{$u->username} • #{$u->id})",
                                ])
                                ->toArray())
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->hidden(fn (callable $get): bool => (bool) $get('assign_all_clients')),
                    ])
                    ->action(function (array $data, Caller $record): void {
                        $myClientIds = User::where('parent_id', auth()->id())->pluck('id')->toArray();

                        $selectedClientIds = ! empty($data['assign_all_clients'])
                            ? $myClientIds
                            : array_values(array_intersect($myClientIds, array_map('intval', $data['client_ids'] ?? [])));

                        $otherUserIds = $record->users()
                            ->whereNotIn('users.id', $myClientIds)
                            ->pluck('users.id')
                            ->toArray();

                        $record->users()->sync(array_unique(array_merge($otherUserIds, $selectedClientIds)));

                        Notification::make()
                            ->title('Caller ID Updated!')
                            ->body("Caller ID {$record->caller_number} is now assigned to " . count($selectedClientIds) . ' of your client(s).')
                            ->success()
                            ->send();
                    }),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_assign_to_clients')
                        ->label('Assign Selected Caller IDs to My Customers')
                        ->icon(Tabler::UsersPlus)
                        ->color('primary')
                        ->modalWidth(Width::Large)
                        ->modalHeading('Bulk Assign Selected Caller IDs to Your Customers / Sub-Resellers')
                        ->modalDescription('Assign all selected Caller IDs to one, multiple, or ALL of your Customers & Sub-Resellers.')
                        ->schema([
                            Toggle::make('assign_all_clients')
                                ->label(fn (): string => 'Assign to ALL My Customers & Sub-Resellers (' . User::where('parent_id', auth()->id())->count() . ' Accounts)')
                                ->default(false)
                                ->live(),
                            Select::make('client_ids')
                                ->label('Select Customers / Sub-Resellers')
                                ->options(fn (): array => User::where('parent_id', auth()->id())
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn (User $u): array => [
                                        $u->id => '[' . ($u->isSp() ? 'Reseller' : 'Customer') . "] {$u->name} (@{$u->username} • #{$u->id})",
                                    ])
                                    ->toArray())
                                ->multiple()
                                ->searchable()
                                ->preload()
                                ->required(fn (callable $get): bool => ! $get('assign_all_clients'))
                                ->hidden(fn (callable $get): bool => (bool) $get('assign_all_clients')),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $spAllowedCallerIds = auth()->user()->callers()->pluck('callers.id')->toArray();
                            $callerIds = array_values(array_intersect($spAllowedCallerIds, $records->pluck('id')->toArray()));

                            $myClientIds = User::where('parent_id', auth()->id())->pluck('id')->toArray();
                            $targetClientIds = ! empty($data['assign_all_clients'])
                                ? $myClientIds
                                : array_values(array_intersect($myClientIds, array_map('intval', $data['client_ids'] ?? [])));

                            $clients = User::whereIn('id', $targetClientIds)->get();
                            foreach ($clients as $client) {
                                $client->callers()->syncWithoutDetaching($callerIds);
                            }

                            Notification::make()
                                ->title('Caller IDs Assigned Successfully!')
                                ->body(count($callerIds) . ' Caller ID(s) assigned to ' . $clients->count() . ' client(s).')
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCallers::route('/'),
            'create' => CreateCaller::route('/create'),
            'edit' => EditCaller::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('users', fn (Builder $q) => $q->where('users.id', auth()->id()));
    }
}
