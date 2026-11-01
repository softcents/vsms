<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Actions;

use App\Models\Caller;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Collection;
use LaraZeus\Tabler\Tabler;

final class AssignSenderIdsAction
{
    public static function make(): Action
    {
        return Action::make('assign_caller_ids')
            ->label('Caller IDs')
            ->icon(Tabler::IdBadge)
            ->color('primary')
            ->modalWidth(Width::Large)
            ->modalHeading(fn (User $record): string => "Assign Caller IDs to {$record->name} (@{$record->username})")
            ->modalDescription(function (): string {
                $totalSpCallers = auth()->user()->callers()->where('callers.enabled', true)->count();

                return "You currently have {$totalSpCallers} active Caller ID(s). Select which Caller IDs this account can use for calls.";
            })
            ->fillForm(function (User $record): array {
                $spCallerIds = auth()->user()->callers()->where('callers.enabled', true)->pluck('callers.id')->toArray();
                $currentIds = $record->callers()->whereIn('callers.id', $spCallerIds)->pluck('callers.id')->toArray();

                return [
                    'assign_all' => count($spCallerIds) > 0 && count($currentIds) === count($spCallerIds),
                    'caller_ids' => $currentIds,
                ];
            })
            ->schema([
                Toggle::make('assign_all')
                    ->label(fn (): string => 'Assign ALL My Caller IDs (' . auth()->user()->callers()->where('callers.enabled', true)->count() . ' Caller IDs)')
                    ->helperText('Turn on to give all of your Caller IDs to this account in one click.')
                    ->live(),
                Select::make('caller_ids')
                    ->label('Select Specific Caller IDs')
                    ->options(fn (): array => auth()->user()
                        ->callers()
                        ->where('callers.enabled', true)
                        ->get()
                        ->mapWithKeys(fn (Caller $c): array => [
                            $c->id => "{$c->caller_name} <{$c->caller_number}>",
                        ])
                        ->toArray())
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->helperText('Search by Caller Name or Number.')
                    ->hidden(fn (callable $get): bool => (bool) $get('assign_all')),
            ])
            ->action(function (array $data, User $record): void {
                $spCallerIds = auth()->user()
                    ->callers()
                    ->where('callers.enabled', true)
                    ->pluck('callers.id')
                    ->toArray();

                if (empty($spCallerIds)) {
                    Notification::make()
                        ->title('No Caller IDs Available')
                        ->body('You do not have any active Caller IDs in your Reseller account yet.')
                        ->warning()
                        ->send();

                    return;
                }

                $selectedIds = ! empty($data['assign_all'])
                    ? $spCallerIds
                    : array_values(array_intersect($spCallerIds, array_map('intval', $data['caller_ids'] ?? [])));

                $otherCallerIds = $record->callers()
                    ->whereNotIn('callers.id', $spCallerIds)
                    ->pluck('callers.id')
                    ->toArray();

                $record->callers()->sync(array_unique(array_merge($otherCallerIds, $selectedIds)));

                Notification::make()
                    ->title('Caller IDs Assigned!')
                    ->body(count($selectedIds) . " Caller ID(s) assigned to {$record->name} (@{$record->username}).")
                    ->success()
                    ->send();
            });
    }

    public static function getBulkAction(): BulkAction
    {
        return BulkAction::make('bulk_assign_caller_ids')
            ->label('Assign Caller IDs')
            ->icon(Tabler::IdBadge)
            ->color('primary')
            ->modalWidth(Width::Large)
            ->modalHeading('Bulk Assign Caller IDs to Selected Accounts')
            ->modalDescription('Assign your Caller IDs to all selected Customers / Sub-Resellers at once.')
            ->schema([
                Toggle::make('assign_all')
                    ->label(fn (): string => 'Assign ALL My Caller IDs (' . auth()->user()->callers()->where('callers.enabled', true)->count() . ' Caller IDs)')
                    ->default(true)
                    ->live(),
                Select::make('caller_ids')
                    ->label('Select Specific Caller IDs')
                    ->options(fn (): array => auth()->user()
                        ->callers()
                        ->where('callers.enabled', true)
                        ->get()
                        ->mapWithKeys(fn (Caller $c): array => [
                            $c->id => "{$c->caller_name} <{$c->caller_number}>",
                        ])
                        ->toArray())
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required(fn (callable $get): bool => ! $get('assign_all'))
                    ->hidden(fn (callable $get): bool => (bool) $get('assign_all')),
            ])
            ->action(function (Collection $records, array $data): void {
                $spCallerIds = auth()->user()
                    ->callers()
                    ->where('callers.enabled', true)
                    ->pluck('callers.id')
                    ->toArray();

                $selectedIds = ! empty($data['assign_all'])
                    ? $spCallerIds
                    : array_values(array_intersect($spCallerIds, array_map('intval', $data['caller_ids'] ?? [])));

                foreach ($records as $record) {
                    $record->callers()->syncWithoutDetaching($selectedIds);
                }

                Notification::make()
                    ->title('Bulk Caller IDs Assigned!')
                    ->body(count($selectedIds) . ' Caller ID(s) assigned to ' . $records->count() . ' account(s).')
                    ->success()
                    ->send();
            });
    }
}
