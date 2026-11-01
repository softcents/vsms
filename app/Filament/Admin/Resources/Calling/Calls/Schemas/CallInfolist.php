<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Calls\Schemas;

use App\Filament\Admin\Resources\Audience\Contacts\ContactResource;
use App\Filament\Admin\Resources\Calling\Campaigns\CampaignResource;
use App\Filament\Admin\Resources\Customers\CustomerResource;
use App\Models\Call;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use LaraZeus\Tabler\Tabler;

final class CallInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Group::make()
                    ->poll("10s")
                    ->schema([
                        Grid::make(["md" => 2])
                            ->schema([
                                Section::make("Call Info")
                                    ->schema([
                                        TextEntry::make("user.username")
                                            ->label("User (Sender)")
                                            ->prefix("@")
                                            ->badge()
                                            ->color("primary")
                                            ->url(fn (Call $record) => $record->user_id ? CustomerResource::getUrl("edit", ["record" => $record->user_id]) : null),
                                        TextEntry::make("phone_number")
                                            ->icon(Tabler::Dialpad)
                                            ->label("Phone Number"),
                                        TextEntry::make("type")
                                            ->badge(),
                                        TextEntry::make("status")
                                            ->label("Status")
                                            ->badge()
                                            ->color(fn (Call $record): string => match ($record->status) {
                                                \App\Enums\CallStatus::Completed => "success",
                                                \App\Enums\CallStatus::Failed => "danger",
                                                \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                                                    "RECEIVED" => "success",
                                                    "RINGING" => "warning",
                                                    default => "info",
                                                },
                                                \App\Enums\CallStatus::Initiated => "info",
                                                \App\Enums\CallStatus::Pending => "gray",
                                                default => "gray",
                                            })
                                            ->formatStateUsing(fn (Call $record): string => match ($record->status) {
                                                \App\Enums\CallStatus::Pending => "Pending",
                                                \App\Enums\CallStatus::Initiated => "Processing",
                                                \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                                                    "RECEIVED" => "Received",
                                                    "RINGING" => "Ringing",
                                                    default => "Processing",
                                                },
                                                \App\Enums\CallStatus::Completed => "Completed",
                                                \App\Enums\CallStatus::Failed => "Failed",
                                                default => $record->status->getLabel(),
                                            }),
                                        TextEntry::make("hangup_cause")
                                            ->label("Raw Status / SIP Cause")
                                            ->badge()
                                            ->copyable()
                                            ->color(fn (?string $state, Call $record): string => match ($record->status) {
                                                \App\Enums\CallStatus::Completed => "success",
                                                \App\Enums\CallStatus::Failed => "danger",
                                                \App\Enums\CallStatus::Processing => "warning",
                                                default => "gray",
                                            })
                                            ->placeholder("-"),
                                    ]),
                                Section::make("Billing & Diagnostics")
                                    ->schema([
                                        TextEntry::make("cost")
                                            ->money("BDT", decimalPlaces: 6)
                                            ->label("Cost")
                                            ->weight(FontWeight::Bold)
                                            ->size("lg"),
                                        TextEntry::make("duration")
                                            ->icon("heroicon-m-clock")
                                            ->formatStateUsing(fn ($state) => secondsToHuman($state))
                                            ->label("Duration"),
                                        TextEntry::make("caller.name")
                                            ->label("Caller ID & Trunk")
                                            ->description(fn (Call $record) => $record->caller ? "Trunk: " . ($record->caller->trunk_name ?? "-") : null)
                                            ->placeholder("Not Assigned"),
                                        TextEntry::make("unique_id")
                                            ->label("Channel UUID / Job UUID")
                                            ->copyable()
                                            ->placeholder("-"),
                                    ]),
                            ]),

                        Section::make("Timestamps")
                            ->schema([
                                Group::make()
                                    ->columns(3)
                                    ->schema([
                                        TextEntry::make("scheduled_at")
                                            ->icon(Tabler::Stopwatch)
                                            ->iconColor("gray")
                                            ->label("Scheduled At")
                                            ->dateTime()
                                            ->placeholder("Not Scheduled"),
                                        TextEntry::make("created_at")
                                            ->icon(Tabler::CalendarPlus)
                                            ->label("Created At")
                                            ->dateTime(),
                                        TextEntry::make("updated_at")
                                            ->icon(Tabler::CalendarUp)
                                            ->label("Updated At")
                                            ->dateTime(),
                                    ]),
                            ]),

                        Section::make("Relations")
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make("campaign.title")
                                            ->icon(Tabler::Speakerphone)
                                            ->label("Campaign")
                                            ->placeholder("Not Assigned")
                                            ->url(fn (Call $record) => $record->campaign ? CampaignResource::getUrl("view", ["record" => $record->campaign_id]) : null),
                                        TextEntry::make("contact.nameOrNumber")
                                            ->icon(Tabler::AddressBook)
                                            ->label("Contact")
                                            ->placeholder("Not Assigned")
                                            ->tooltip(fn (Call $record) => $record->phone_number ?? "-")
                                            ->url(fn (Call $record) => $record->contact ? ContactResource::getUrl("view", ["record" => $record->contact_id]) : null),
                                        TextEntry::make("audio.title")
                                            ->label("Audio")
                                            ->placeholder("Not Assigned"),
                                    ]),
                            ]),
                    ]),

            ]);
    }
}
