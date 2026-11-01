<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Filament\Sp\Resources\Support\Pages\CreateAdminTicket;
use App\Filament\Sp\Resources\Support\Pages\ListAdminTickets;
use App\Filament\Sp\Resources\Support\Pages\ViewAdminTicket;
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

final class AdminTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationLabel = 'Admin Support';

    protected static string|BackedEnum|null $navigationIcon = Tabler::ShieldQuestion;

    protected static string|UnitEnum|null $navigationGroup = 'Support & Notices';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Open Support Request to Super Admin')
                    ->description('Contact system administrators regarding wholesale routes, balance top-ups, server issues, or general support.')
                    ->schema([
                        TextInput::make('subject')
                            ->label('Ticket Subject')
                            ->placeholder('e.g. Balance top-up verification or call route inquiry')
                            ->required()
                            ->maxLength(255),
                        Select::make('department')
                            ->label('Department')
                            ->options([
                                'billing' => 'Billing & Balance Top-Up',
                                'telephony' => 'Telephony Routes & Gateways',
                                'technical' => 'Technical Support & API',
                                'general' => 'General Inquiry',
                            ])
                            ->default('billing')
                            ->required(),
                        Select::make('priority')
                            ->label('Priority Level')
                            ->options(TicketPriority::class)
                            ->default('medium')
                            ->required(),
                        Textarea::make('initial_message')
                            ->label('Your Message / Issue Details')
                            ->placeholder('Describe your inquiry or issue clearly...')
                            ->rows(5)
                            ->required()
                            ->helperText('Our Super Admin team monitors tickets continuously and will reply promptly.'),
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
                    ->limit(50),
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
                    ->label('Date')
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
            'index' => ListAdminTickets::route('/'),
            'create' => CreateAdminTicket::route('/create'),
            'view' => ViewAdminTicket::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
