<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\IvrCampaigns\Schemas;

use App\Models\IvrCampaign;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use LaraZeus\Tabler\Tabler;

final class IvrCampaignInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(2)
                    ->schema([
                        Section::make('Campaign Details')
                            ->icon(Tabler::Ad2)
                            ->schema([
                                TextEntry::make('title')
                                    ->label('Campaign Title')
                                    ->weight(FontWeight::Bold)
                                    ->size(TextSize::Large)
                                    ->columnSpanFull(),

                                TextEntry::make('user.name')
                                    ->label('Customer Account')
                                    ->icon(Tabler::User),

                                TextEntry::make('description')
                                    ->placeholder('No description provided.')
                                    ->columnSpanFull(),

                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('type')
                                            ->label('Campaign Purpose')
                                            ->badge()
                                            ->formatStateUsing(fn (string $state) => match ($state) {
                                                'order_confirm' => 'Order Confirm',
                                                'survey' => 'Survey / Rating',
                                                default => ucfirst($state),
                                            }),

                                        TextEntry::make('caller.caller_number')
                                            ->label('Caller ID')
                                            ->icon(Tabler::Phone),

                                        TextEntry::make('group.name')
                                            ->label('Target Group')
                                            ->icon(Tabler::AddressBook),
                                    ]),
                            ]),

                        Section::make('Voice Prompt & Keypad Actions')
                            ->icon(Tabler::Dialpad)
                            ->schema([
                                TextEntry::make('audio_mode')
                                    ->label('Prompt Method')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state) => $state === 'prompt' ? 'AI Voice (TTS)' : 'Audio File'),

                                TextEntry::make('prompt_text')
                                    ->label('Prompt Text')
                                    ->placeholder('N/A (Audio File Used)')
                                    ->visible(fn (IvrCampaign $record) => ! empty($record->prompt_text)),

                                TextEntry::make('key_actions')
                                    ->label('Configured DTMF Keys')
                                    ->formatStateUsing(function ($state) {
                                        if (empty($state) || ! is_array($state)) {
                                            return 'No keys configured';
                                        }
                                        $lines = [];
                                        foreach ($state as $item) {
                                            $k = $item['key'] ?? '?';
                                            $lbl = $item['label'] ?? '';
                                            $act = $item['action'] ?? '';
                                            $lines[] = "• Key {$k} => {$lbl} ({$act})";
                                        }
                                        return implode("\n", $lines);
                                    })
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Call Statistics')
                            ->icon(Tabler::ChartBar)
                            ->schema([
                                TextEntry::make('total_calls')
                                    ->label('Total Calls')
                                    ->numeric(),

                                TextEntry::make('completed_calls')
                                    ->label('Completed Calls')
                                    ->numeric()
                                    ->color('success'),

                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge(),

                                TextEntry::make('webhook_url')
                                    ->label('Webhook URL')
                                    ->placeholder('None configured')
                                    ->limit(30),
                            ]),

                        Section::make('Timestamps')
                            ->icon(Tabler::Clock)
                            ->collapsible()
                            ->schema([
                                TextEntry::make('scheduled_at')
                                    ->label('Scheduled At')
                                    ->placeholder('Immediate')
                                    ->dateTime(),

                                TextEntry::make('created_at')
                                    ->label('Created At')
                                    ->dateTime(),
                            ]),
                    ]),
            ]);
    }
}
