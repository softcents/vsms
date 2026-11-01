<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Calls\Tables;

use App\Enums\CallInterface;
use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Filament\Admin\Resources\Calling\Campaigns\CampaignResource;
use App\Filament\Admin\Resources\Customers\CustomerResource;
use App\Models\Call;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use LaraZeus\Tabler\Tabler;

final class CallsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll("10s")
            ->modifyQueryUsing(fn (Builder $query) => $query->with(["campaign:id,title", "user:id,name,username,email", "caller:id,caller_name,caller_number,trunk_name"]))
            ->defaultSort("created_at", direction: "desc")
            ->columns([
                TextColumn::make("user.username")
                    ->label("User (Sender)")
                    ->prefix("@")
                    ->badge()
                    ->color("primary")
                    ->description(fn (Call $record) => ($record->user?->name ?? "User") . ($record->user_id ? " • #" . $record->user_id : ""))
                    ->searchable(["username", "name", "id"])
                    ->sortable()
                    ->url(fn (Call $record) => $record->user_id ? CustomerResource::getUrl("edit", ["record" => $record->user_id]) : null),
                TextColumn::make("phone_number")
                    ->label("Phone Number")
                    ->searchable()
                    ->sortable(),
                TextColumn::make("status")
                    ->label("Status")
                    ->badge()
                    ->color(fn (Call $record): string => match ($record->status) {
                        CallStatus::Completed => "success",
                        CallStatus::Failed => "danger",
                        CallStatus::Processing => match ($record->hangup_cause) {
                            "RECEIVED" => "success",
                            "RINGING" => "warning",
                            default => "info",
                        },
                        CallStatus::Initiated => "info",
                        CallStatus::Pending => "gray",
                        default => "gray",
                    })
                    ->icon(fn (Call $record): ?Tabler => match ($record->status) {
                        CallStatus::Completed => Tabler::CircleCheck,
                        CallStatus::Failed => Tabler::CircleX,
                        CallStatus::Processing => match ($record->hangup_cause) {
                            "RECEIVED" => Tabler::PhoneCheck,
                            "RINGING" => Tabler::BellRinging,
                            default => Tabler::PhoneCalling,
                        },
                        CallStatus::Initiated => Tabler::PlayerPlay,
                        CallStatus::Pending => Tabler::Clock,
                        default => Tabler::Clock,
                    })
                    ->formatStateUsing(fn (Call $record): string => match ($record->status) {
                        CallStatus::Pending => "Pending",
                        CallStatus::Initiated => "Processing",
                        CallStatus::Processing => match ($record->hangup_cause) {
                            "RECEIVED" => "Received",
                            "RINGING" => "Ringing",
                            default => "Processing",
                        },
                        CallStatus::Completed => "Completed",
                        CallStatus::Failed => "Failed",
                        default => $record->status->getLabel(),
                    })
                    ->description(fn (Call $record): ?string => match ($record->status) {
                        CallStatus::Processing => match ($record->hangup_cause) {
                            "RECEIVED" => "In call",
                            "RINGING" => "Phone ringing",
                            default => "Dialing...",
                        },
                        default => null,
                    }),
                TextColumn::make("hangup_cause")
                    ->label("Raw Status / SIP Cause")
                    ->badge()
                    ->copyable()
                    ->color(fn (?string $state, Call $record): string => match ($record->status) {
                        CallStatus::Completed => "success",
                        CallStatus::Failed => "danger",
                        CallStatus::Processing => "warning",
                        default => "gray",
                    })
                    ->formatStateUsing(fn (?string $state) => $state ?: "-")
                    ->description(fn (Call $record) => $record->caller ? ($record->caller->caller_name . " [" . ($record->caller->trunk_name ?? "") . "]") : null)
                    ->placeholder("-"),
                TextColumn::make("type")
                    ->label("Type")
                    ->badge(),
                TextColumn::make("dtmf_digit")
                    ->label("DTMF Key")
                    ->badge()
                    ->color("info")
                    ->placeholder("-")
                    ->formatStateUsing(fn ($record) => $record->dtmf_label ? "{$record->dtmf_digit} ({$record->dtmf_label})" : ($record->dtmf_digit ?? "-")),
                TextColumn::make("interface")
                    ->label("From")
                    ->badge(),
                TextColumn::make("duration")
                    ->label("Duration")
                    ->numeric()
                    ->placeholder("-")
                    ->formatStateUsing(fn (float $state) => secondsToHuman($state))
                    ->sortable(),
                TextColumn::make("cost")
                    ->label("Cost")
                    ->money("BDT", decimalPlaces: 6)
                    ->sortable()
                    ->alignRight(),
                TextColumn::make("campaign.title")
                    ->label("Campaign")
                    ->searchable()
                    ->sortable()
                    ->url(fn (Call $record) => $record->campaign_id ? CampaignResource::getUrl("view", ["record" => $record->campaign_id]) : null)
                    ->toggleable(),
                TextColumn::make("created_at"),
                TextColumn::make("updated_at"),
            ])
            ->filters([
                SelectFilter::make("type")
                    ->label("Type")
                    ->options(CallType::class),
                SelectFilter::make("status")
                    ->label("Status")
                    ->options(CallStatus::class),
                SelectFilter::make("interface")
                    ->label("Interface")
                    ->options(CallInterface::class),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    Action::make("pause")
                        ->icon(Tabler::PlayerPause)
                        ->action(fn (Call $record) => $record->pause())
                        ->successNotificationTitle("Call Paused")
                        ->visible(fn (Call $record) => $record->status->isPausable()),
                    Action::make("resume")
                        ->icon(Tabler::PlayerPlay)
                        ->action(fn (Call $record) => $record->resume())
                        ->successNotificationTitle("Call Resumed")
                        ->visible(fn (Call $record) => $record->status->isPaused()),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make("pause")
                        ->label("Pause Selected")
                        ->icon(Tabler::PlayerPause)
                        ->color("warning")
                        ->requiresConfirmation()
                        ->successNotificationTitle("Pausable calls paused successfully.")
                        ->action(fn (Collection $records) => $records->each(fn (Call $record) => $record->pause())),
                    BulkAction::make("resume")
                        ->label("Resume Selected")
                        ->icon(Tabler::PlayerPlay)
                        ->color("success")
                        ->requiresConfirmation()
                        ->successNotificationTitle("Resumable calls resumed successfully.")
                        ->action(fn (Collection $records) => $records->each(fn (Call $record) => $record->resume())),
                ]),
            ]);
    }
}
