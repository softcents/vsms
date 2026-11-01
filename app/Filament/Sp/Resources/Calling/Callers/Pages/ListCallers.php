<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Callers\Pages;

use App\Filament\Sp\Resources\Calling\Callers\CallerResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use LaraZeus\Tabler\Tabler;

final class ListCallers extends ListRecords
{
    protected static string $resource = CallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New Caller ID'),
            Action::make('assign_all_my_callers')
                ->label('Assign Caller IDs to Customer / Reseller')
                ->icon(Tabler::IdBadge)
                ->color('gray')
                ->modalWidth(Width::Large)
                ->modalHeading('Assign Your Caller IDs to Customers / Sub-Resellers')
                ->modalDescription('Quickly allocate all or specific Caller IDs from your account to your Customers or Sub-Resellers.')
                ->schema([
                    Toggle::make('all_callers')
                        ->label(fn (): string => 'Select ALL My Caller IDs (' . auth()->user()->callers()->where('callers.enabled', true)->count() . ' Caller IDs)')
                        ->default(true)
                        ->live(),
                    Select::make('caller_ids')
                        ->label('Select Specific Caller IDs')
                        ->options(fn (): array => auth()->user()
                            ->callers()
                            ->where('callers.enabled', true)
                            ->get()
                            ->mapWithKeys(fn ($c): array => [
                                $c->id => "{$c->caller_name} <{$c->caller_number}>",
                            ])
                            ->toArray())
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->required(fn (callable $get): bool => ! $get('all_callers'))
                        ->hidden(fn (callable $get): bool => (bool) $get('all_callers')),
                    Toggle::make('all_clients')
                        ->label(fn (): string => 'Assign to ALL My Customers & Sub-Resellers (' . User::where('parent_id', auth()->id())->count() . ' Accounts)')
                        ->default(false)
                        ->live(),
                    Select::make('client_ids')
                        ->label('Select Target Customer(s) / Sub-Reseller(s)')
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
                        ->required(fn (callable $get): bool => ! $get('all_clients'))
                        ->hidden(fn (callable $get): bool => (bool) $get('all_clients')),
                ])
                ->action(function (array $data): void {
                    $spCallerIds = auth()->user()
                        ->callers()
                        ->where('callers.enabled', true)
                        ->pluck('callers.id')
                        ->toArray();

                    $callerIds = ! empty($data['all_callers'])
                        ? $spCallerIds
                        : array_values(array_intersect($spCallerIds, array_map('intval', $data['caller_ids'] ?? [])));

                    $myClientIds = User::where('parent_id', auth()->id())->pluck('id')->toArray();
                    $targetClientIds = ! empty($data['all_clients'])
                        ? $myClientIds
                        : array_values(array_intersect($myClientIds, array_map('intval', $data['client_ids'] ?? [])));

                    $clients = User::whereIn('id', $targetClientIds)->get();
                    foreach ($clients as $client) {
                        $client->callers()->syncWithoutDetaching($callerIds);
                    }

                    Notification::make()
                        ->title('Caller IDs Assigned!')
                        ->body(count($callerIds) . ' Caller ID(s) assigned to ' . $clients->count() . ' account(s).')
                        ->success()
                        ->send();
                }),
        ];
    }
}
