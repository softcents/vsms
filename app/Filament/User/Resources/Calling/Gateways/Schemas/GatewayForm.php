<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;

final class GatewayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("SIP Gateway Connection Details")
                    ->description("Configure your Carrier SIP Trunk / Gateway endpoint.")
                    ->icon(Tabler::Router)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make("name")
                                    ->label("Gateway Name / Slug")
                                    ->placeholder("e.g. carrier_trunk1")
                                    ->required()
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->prefixIcon(Tabler::Tag)
                                    ->helperText("Unique lowercase identifier for this gateway."),

                                TextInput::make("from_user")
                                    ->label("Outbound Caller ID (From User)")
                                    ->placeholder("e.g. 09644551305")
                                    ->prefixIcon(Tabler::IdBadge)
                                    ->helperText("Outbound Caller ID number sent to carrier switch."),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextInput::make("proxy")
                                    ->label("Gateway IP / Proxy Host")
                                    ->placeholder("e.g. 103.234.119.204")
                                    ->required()
                                    ->columnSpan(2)
                                    ->prefixIcon(Tabler::Network)
                                    ->helperText("IP address or FQDN domain of the carrier switch/PBX."),

                                TextInput::make("port")
                                    ->label("Port")
                                    ->numeric()
                                    ->default(5060)
                                    ->required()
                                    ->prefixIcon(Tabler::Adjustments),
                            ]),

                        Section::make("SIP Authentication & Registration")
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make("username")
                                            ->label("SIP Username")
                                            ->placeholder("e.g. 09639228901")
                                            ->prefixIcon(Tabler::User)
                                            ->required(),

                                        TextInput::make("password")
                                            ->label("SIP Password")
                                            ->password()
                                            ->revealable()
                                            ->prefixIcon(Tabler::Key)
                                            ->required(),
                                    ]),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make("realm")
                                            ->label("Auth Realm / Domain")
                                            ->placeholder("Leave empty to use Proxy IP")
                                            ->prefixIcon(Tabler::World),

                                        Select::make("register_transport")
                                            ->label("Transport")
                                            ->options([
                                                "udp" => "UDP (Standard)",
                                                "tcp" => "TCP",
                                                "tls" => "TLS (Secure)",
                                            ])
                                            ->default("udp")
                                            ->native(false)
                                            ->required(),
                                    ]),

                                Grid::make(2)
                                    ->schema([
                                        TextInput::make("ping")
                                            ->label("Options Ping Keepalive (Seconds)")
                                            ->numeric()
                                            ->default(0)
                                            ->helperText("Keep 0 to avoid carrier false-offline drops.")
                                            ->suffix("seconds"),

                                        TextInput::make("expire_seconds")
                                            ->label("Register Expiry")
                                            ->numeric()
                                            ->default(3600)
                                            ->suffix("seconds"),
                                    ]),

                                Toggle::make("register")
                                    ->label("Enable SIP Registration (Register to Carrier)")
                                    ->helperText("Keep enabled for carrier trunks requiring SIP registration (SoftCents, BTCL, AmberIT, etc.).")
                                    ->default(true),

                                Toggle::make("caller_id_in_from")
                                    ->label("Send Caller ID in From field")
                                    ->default(true),

                                Toggle::make("enabled")
                                    ->label("Enable Gateway")
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
