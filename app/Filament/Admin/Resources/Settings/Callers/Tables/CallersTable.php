<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Callers\Tables;

use App\Filament\Admin\Resources\Settings\Servers\ServerResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

final class CallersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('server.name')
                    ->label('Server')
                    ->searchable()
                    ->url(fn ($record) => ServerResource::getUrl('edit', ['record' => $record->server_id])),
                TextColumn::make('caller_number')
                    ->label('Caller')
                    ->description(fn ($record) => $record->caller_name)
                    ->searchable(),
                TextColumn::make('trunk_name')
                    ->label('SIP Gateway')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                TextColumn::make('max_concurrency')
                    ->label('Max Concurrency')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->alignCenter()
                    ->formatStateUsing(fn (int $state): string => trans_choice(':count Call|:count Calls', $state, ['count' => $state])),
                TextColumn::make('users.name')
                    ->label('Users')
                    ->searchable()
                    ->badge()
                    ->limitList(2),
                IconColumn::make('is_online')
                    ->label('Online')
                    ->sortable()
                    ->boolean()
                    ->alignCenter(),
                ToggleColumn::make('enabled')
                    ->label('Enabled')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    \Filament\Actions\BulkAction::make('assign_to_reseller')
                        ->label('Assign Caller IDs to Reseller / User')
                        ->icon(\LaraZeus\Tabler\Tabler::IdBadge)
                        ->color('primary')
                        ->modalHeading('Assign Selected Caller IDs to Reseller (SP) or User')
                        ->modalDescription('All selected Caller IDs will be added to the chosen Reseller(s) or Customer(s).')
                        ->schema([
                            \Filament\Forms\Components\Select::make('user_ids')
                                ->label('Select Reseller(s) / User(s)')
                                ->options(fn () => \App\Models\User::query()
                                    ->whereIn('type', [\App\Enums\UserType::Sp, \App\Enums\UserType::User])
                                    ->orderByRaw("CASE WHEN type = 'sp' THEN 0 ELSE 1 END")
                                    ->get()
                                    ->mapWithKeys(fn (\App\Models\User $u) => [
                                        $u->id => '[' . ($u->isSp() ? 'Reseller' : 'Customer') . "] {$u->name} (@{$u->username} • #{$u->id})",
                                    ])
                                    ->toArray())
                                ->multiple()
                                ->searchable()
                                ->preload()
                                ->required(),
                        ])
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data): void {
                            $callerIds = $records->pluck('id')->toArray();
                            $users = \App\Models\User::whereIn('id', $data['user_ids'] ?? [])->get();

                            foreach ($users as $user) {
                                $user->callers()->syncWithoutDetaching($callerIds);
                            }

                            \Filament\Notifications\Notification::make()
                                ->title('Caller IDs Assigned Successfully')
                                ->body(count($callerIds) . ' Caller ID(s) assigned to ' . $users->count() . ' account(s).')
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
