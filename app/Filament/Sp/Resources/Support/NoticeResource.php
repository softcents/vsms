<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support;

use App\Filament\Sp\Resources\Support\Pages\CreateNotice;
use App\Filament\Sp\Resources\Support\Pages\EditNotice;
use App\Filament\Sp\Resources\Support\Pages\ListNotices;
use App\Models\Notice;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static ?string $navigationLabel = 'Notice Board';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Speakerphone;

    protected static string|UnitEnum|null $navigationGroup = 'Support & Notices';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Broadcast Announcement for Your Clients')
                    ->description('Notices published here are displayed on your clients voice portal dashboard, notification bar, and sent via email.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Notice Title / Headline')
                            ->placeholder('e.g. Bkash Wallet Update / Holiday Support Notice')
                            ->required()
                            ->maxLength(255),
                        Select::make('target_audience')
                            ->label('Target Audience')
                            ->options(function () {
                                $user = auth()->user();
                                if ($user?->isDirectSp()) {
                                    return [
                                        'my_customers' => 'All My Customers & Users (সকল ক্লায়েন্ট)',
                                        'my_ssp' => 'Only My Sub-Resellers (শুধুমাত্র সাব-রিসেলার)',
                                    ];
                                }

                                return [
                                    'my_customers' => 'All My Customers (আমার সকল গ্রাহক)',
                                ];
                            })
                            ->default('my_customers')
                            ->required(),
                        Select::make('type')
                            ->label('Alert Theme / Urgency')
                            ->options([
                                'info' => 'Informational (Blue)',
                                'warning' => 'Important Warning (Amber)',
                                'success' => 'Success / Offer (Green)',
                                'danger' => 'Urgent Alert (Red)',
                            ])
                            ->default('info')
                            ->required(),
                        Textarea::make('content')
                            ->label('Notice Body')
                            ->placeholder('Provide full announcement text...')
                            ->rows(5)
                            ->required(),
                        Toggle::make('send_email')
                            ->label('Send Email Notification')
                            ->helperText('Send this announcement to each client’s registered email.')
                            ->default(true),
                        Toggle::make('send_in_app')
                            ->label('Send In-App Notification')
                            ->helperText('Trigger instant notification bell & dashboard banner on user portal.')
                            ->default(true),
                        Toggle::make('is_active')
                            ->label('Active / Published')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->weight('bold')
                    ->limit(50),
                TextColumn::make('type')
                    ->label('Theme')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'danger' => 'danger',
                        'warning' => 'warning',
                        'success' => 'success',
                        default => 'info',
                    }),
                TextColumn::make('target_audience')
                    ->label('Audience')
                    ->badge()
                    ->formatStateUsing(function ($state, Notice $record) {
                        if ($record->creator_id === auth()->id()) {
                            return 'My Customers';
                        }

                        return 'From Super Admin';
                    })
                    ->color(fn (Notice $record) => $record->creator_id === auth()->id() ? 'success' : 'primary'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Published')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        '1' => 'Active Only',
                        '0' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    \Filament\Actions\Action::make('broadcast')
                        ->label('Broadcast Now')
                        ->icon(Tabler::Send)
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Broadcast Notice to Your Clients?')
                        ->modalDescription('This will immediately send in-app bell notifications and emails to all your target users.')
                        ->visible(fn (Notice $record) => $record->creator_id === auth()->id())
                        ->action(function (Notice $record) {
                            $count = $record->broadcastNotifications(true, true);
                            \Filament\Notifications\Notification::make()
                                ->title('Notice Broadcasted Successfully!')
                                ->body("Delivered to {$count} client accounts via in-app alerts and email.")
                                ->success()
                                ->send();
                        }),
                    EditAction::make()->visible(fn (Notice $record) => $record->creator_id === auth()->id()),
                    DeleteAction::make()->visible(fn (Notice $record) => $record->creator_id === auth()->id()),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNotices::route('/'),
            'create' => CreateNotice::route('/create'),
            'edit' => EditNotice::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $userId = auth()->id();

        return parent::getEloquentQuery()
            ->where(function (Builder $q) use ($userId) {
                // Notices published by this SP OR notices sent by Admin to SPs / All
                $q->where('creator_id', $userId)
                    ->orWhereIn('target_audience', ['all', 'resellers']);
            });
    }
}
