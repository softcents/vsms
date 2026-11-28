<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Servers\Schemas;

use App\Models\Server;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use LaraZeus\Tabler\Tabler;

final class ServerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('General Information')
                    ->description('Voice engine server settings.')
                    ->icon(Tabler::Server)
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('name')
                            ->label('Server Name')
                            ->default('Primary Voice Server')
                            ->required()
                            ->prefixIcon(Tabler::Server),

                        Select::make('server_type')
                            ->label('Telephony Engine')
                            ->options([
                                'freeswitch' => 'SoftSWITCH Voice Engine',
                            ])
                            ->default('freeswitch')
                            ->native(false)
                            ->selectablePlaceholder(false)
                            ->required()
                            ->prefixIcon(Tabler::Server),

                        TextInput::make('max_concurrency')
                            ->label('Max Channels (Concurrency)')
                            ->placeholder('e.g. 1000')
                            ->numeric()
                            ->default(1000)
                            ->required()
                            ->prefixIcon(Tabler::Users),

                        Select::make('enabled')
                            ->label('Status')
                            ->boolean()
                            ->default(true)
                            ->native(false)
                            ->selectablePlaceholder(false)
                            ->required()
                            ->prefixIcon(Tabler::Activity),
                    ]),

                Tabs::make()
                    ->columnSpan(2)
                    ->id('server-settings-tabs')
                    ->persistTab()
                    ->tabs([
                        Tabs\Tab::make('Core Engine Connection')
                            ->icon(Tabler::PlugConnected)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('esl_host')
                                            ->label('ESL Host IP')
                                            ->placeholder('e.g. 127.0.0.1')
                                            ->default('127.0.0.1')
                                            ->required()
                                            ->prefixIcon(Tabler::Network),

                                        TextInput::make('esl_port')
                                            ->label('ESL Port')
                                            ->placeholder('e.g. 8021')
                                            ->numeric()
                                            ->default(8021)
                                            ->required()
                                            ->prefixIcon(Tabler::Adjustments),
                                    ]),

                                TextInput::make('esl_password')
                                    ->label('ESL Secret Password')
                                    ->placeholder('Enter ESL password')
                                    ->default('ClueCon')
                                    ->password()
                                    ->revealable()
                                    ->formatStateUsing(fn (?Server $record) => $record?->getPlainEslPassword() ?? 'ClueCon')
                                    ->required()
                                    ->prefixIcon(Tabler::Key),

                                Placeholder::make('docker_info')
                                    ->label('Engine Service Details')
                                    ->content(new HtmlString(
                                        '<div class="p-3 bg-gray-50 dark:bg-gray-800 rounded-lg text-sm space-y-1">
                                            <div class="flex items-center gap-2"><strong class="text-primary-600">Service:</strong> <code>voice-pro-engine</code></div>
                                            <div class="flex items-center gap-2"><strong class="text-primary-600">Network Mode:</strong> <code>Host</code> (Direct access on 127.0.0.1:8021)</div>
                                            <div class="flex items-center gap-2"><strong class="text-primary-600">SIP Port:</strong> <code>5060 (UDP/TCP)</code></div>
                                        </div>'
                                    )),
                            ]),

                        Tabs\Tab::make('Live Health & Status')
                            ->icon(Tabler::ActivityHeartbeat)
                            ->schema([
                                Placeholder::make('esl_live_status')
                                    ->label('Voice Engine Live Status')
                                    ->content(function (?Server $record) {
                                        if (! $record) {
                                            return new HtmlString('<span class="text-gray-500">Save server to test live ESL connection.</span>');
                                        }

                                        $res = $record->testEslConnection();
                                        if ($res['success']) {
                                            return new HtmlString(
                                                '<div class="p-3 bg-green-50 dark:bg-green-950 text-green-700 dark:text-green-300 rounded-lg">
                                                    <div class="font-semibold flex items-center gap-2">✓ ESL Connected Successfully</div>
                                                    <pre class="mt-2 text-xs font-mono whitespace-pre-wrap">'.e($res['status'] ?? 'Ready').'</pre>
                                                </div>'
                                            );
                                        }

                                        return new HtmlString(
                                            '<div class="p-3 bg-red-50 dark:bg-red-950 text-red-700 dark:text-red-300 rounded-lg">
                                                <div class="font-semibold">✗ Connection Failed</div>
                                                <div class="text-xs mt-1">'.e($res['message']).'</div>
                                            </div>'
                                        );
                                    }),
                            ]),
                    ]),
            ]);
    }
}
