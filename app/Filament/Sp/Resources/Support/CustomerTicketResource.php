<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Filament\Sp\Resources\Support\Pages\ListCustomerTickets;
use App\Filament\Sp\Resources\Support\Pages\ViewCustomerTicket;
use App\Models\SupportTicket;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class CustomerTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationLabel = 'Customer Tickets';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Headset;

    protected static string|UnitEnum|null $navigationGroup = 'Support & Notices';

    protected static ?int $navigationSort = 1;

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
                TextColumn::make('user.username')
                    ->label('Client (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable(['username', 'name', 'id'])
                    ->sortable()
                    ->description(fn (SupportTicket $record) => ($record->user?->name ?? '') . ' • #' . $record->user_id . ' • ' . ($record->user?->phone ?? '-')),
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
                    ->label('Created')
                    ->dateTime('d M Y, h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(TicketStatus::class),
                SelectFilter::make('priority')
                    ->options(TicketPriority::class),
            ])
            ->recordActions([
                ViewAction::make()->label('Open Conversation'),
                Action::make('mark_resolved')
                    ->label('Resolve')
                    ->icon(Tabler::CircleCheck)
                    ->color('success')
                    ->visible(fn (SupportTicket $record) => !in_array($record->status?->value, ['resolved', 'closed']))
                    ->requiresConfirmation()
                    ->action(function (SupportTicket $record) {
                        $record->update(['status' => TicketStatus::Resolved]);
                        Notification::make()->title('Ticket Resolved')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomerTickets::route('/'),
            'view' => ViewCustomerTicket::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('assigned_to_id', auth()->id());
    }
}
