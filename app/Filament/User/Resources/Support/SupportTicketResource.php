<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Filament\User\Resources\Support\Pages\CreateSupportTicket;
use App\Filament\User\Resources\Support\Pages\ListSupportTickets;
use App\Filament\User\Resources\Support\Pages\ViewSupportTicket;
use App\Models\SupportTicket;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationLabel = 'Support Tickets';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Headset;

    protected static string|UnitEnum|null $navigationGroup = \App\Enums\UserNavigationGroup::Support;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        $hasReseller = ! empty(auth()->user()?->parent_id);
        $providerName = auth()->user()?->parent?->name ?? 'Helpdesk Team';

        return $schema
            ->components([
                Section::make('Submit a Support Ticket')
                    ->description($hasReseller ? "Your ticket will be handled directly by your Service Provider ({$providerName})." : 'Your ticket will be handled directly by our 24/7 technical operations team.')
                    ->schema([
                        TextInput::make('subject')
                            ->label('Subject')
                            ->placeholder('e.g. Need assistance with balance or audio recording')
                            ->required()
                            ->maxLength(255),
                        Select::make('department')
                            ->label('Department')
                            ->options([
                                'billing' => 'Billing & Wallet Recharge',
                                'audio' => 'Audio Clips & Conversion',
                                'calls' => 'Call Broadcast & Delivery',
                                'caller_id' => 'Caller ID Request / Setup',
                                'general' => 'General Inquiry',
                            ])
                            ->default('billing')
                            ->required(),
                        Select::make('priority')
                            ->label('Priority')
                            ->options(TicketPriority::class)
                            ->default('medium')
                            ->required(),
                        Textarea::make('initial_message')
                            ->label('Message')
                            ->placeholder('Provide all relevant details, numbers, or questions...')
                            ->rows(5)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('last_reply_at', direction: 'desc')
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('Ticket #')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->weight('bold'),
                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('department')
                    ->label('Department')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst((string) $state)),
                TextColumn::make('priority')
                    ->label('Priority')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('last_reply_at')
                    ->label('Last Activity')
                    ->since()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Opened')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(TicketStatus::class),
                SelectFilter::make('priority')
                    ->options(TicketPriority::class),
            ])
            ->recordActions([
                ViewAction::make()->label('View & Reply'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportTickets::route('/'),
            'create' => CreateSupportTicket::route('/create'),
            'view' => ViewSupportTicket::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
