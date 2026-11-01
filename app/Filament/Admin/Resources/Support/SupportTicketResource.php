<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support;

use App\Enums\AdminNavigationGroup;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserType;
use App\Filament\Admin\Resources\Support\Pages\ListSupportTickets;
use App\Filament\Admin\Resources\Support\Pages\ViewSupportTicket;
use App\Models\SupportTicket;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static ?string $navigationLabel = 'Support Tickets';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Headset;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Support;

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
                    ->label('Requester (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable(['username', 'name', 'id'])
                    ->sortable()
                    ->description(fn (SupportTicket $record) => ($record->user?->name ?? '') . ' • #' . $record->user_id . ' • ' . ($record->user?->email ?? '-')),
                TextColumn::make('user.type')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(function ($state, SupportTicket $record) {
                        if ($record->user?->isSp()) {
                            return 'Reseller (SP)';
                        }
                        if ($record->user?->parent_id) {
                            return 'Sub-Client';
                        }
                        return 'Direct Customer';
                    })
                    ->color(fn (SupportTicket $record) => $record->user?->isSp() ? 'warning' : 'info'),
                TextColumn::make('assignedTo.name')
                    ->label('Assigned To')
                    ->default('Super Admin')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('department')
                    ->label('Dept')
                    ->badge(),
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
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(TicketStatus::class),
                SelectFilter::make('priority')
                    ->options(TicketPriority::class),
                SelectFilter::make('role')
                    ->label('Account Type')
                    ->options([
                        'sp' => 'Resellers (Service Providers)',
                        'user' => 'Direct Customers',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] === 'sp') {
                            $query->whereHas('user', fn ($q) => $q->where('type', UserType::Sp));
                        } elseif ($data['value'] === 'user') {
                            $query->whereHas('user', fn ($q) => $q->where('type', UserType::User));
                        }
                    }),
            ])
            ->recordActions([
                ViewAction::make()->label('Open Conversation'),
                Action::make('mark_resolved')
                    ->label('Resolve')
                    ->icon(Tabler::CircleCheck)
                    ->color('success')
                    ->visible(fn (SupportTicket $record) => !in_array($record->status?->value, ['resolved', 'closed']))
                    ->action(function (SupportTicket $record) {
                        $record->update(['status' => TicketStatus::Resolved]);
                        Notification::make()->title('Ticket Marked Resolved')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportTickets::route('/'),
            'view' => ViewSupportTicket::route('/{record}'),
        ];
    }
}
