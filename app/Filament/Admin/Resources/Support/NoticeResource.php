<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Support\Pages\CreateNotice;
use App\Filament\Admin\Resources\Support\Pages\EditNotice;
use App\Filament\Admin\Resources\Support\Pages\ListNotices;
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
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static ?string $navigationLabel = 'System Notices';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Speakerphone;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Support;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Create Broadcast Notice')
                    ->description('Broadcast notices to all users, all resellers, or specific groups via in-app dashboard & email.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Headline')
                            ->placeholder('e.g. Scheduled Gateway Maintenance / Festival Promotion')
                            ->required()
                            ->maxLength(255),
                        Select::make('target_audience')
                            ->label('Target Audience')
                            ->options([
                                'all' => 'All Users (Resellers, Sub-Resellers & All Customers)',
                                'resellers' => 'Only Resellers / Service Providers',
                                'voice_users' => 'All Voice Call Users',
                                'direct_customers' => 'Only Direct Customers',
                            ])
                            ->default('all')
                            ->required(),
                        Select::make('type')
                            ->label('Alert Theme')
                            ->options([
                                'info' => 'Info (Blue)',
                                'warning' => 'Warning (Amber)',
                                'success' => 'Success / Promo (Green)',
                                'danger' => 'Critical Alert (Red)',
                            ])
                            ->default('info')
                            ->required(),
                        Textarea::make('content')
                            ->label('Notice Content')
                            ->placeholder('Enter full announcement details...')
                            ->rows(5)
                            ->required(),
                        Toggle::make('send_email')
                            ->label('Send Email Notification')
                            ->helperText('Send this notice directly to each user’s registered email address.')
                            ->default(true),
                        Toggle::make('send_in_app')
                            ->label('Send In-App Notification')
                            ->helperText('Trigger instant notification bell & dashboard banner on user portal.')
                            ->default(true),
                        Toggle::make('is_active')
                            ->label('Published')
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
                    ->label('Headline')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('target_audience')
                    ->label('Target Audience')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'resellers' => 'Resellers (SPs)',
                        'direct_customers' => 'Direct Clients',
                        'my_customers' => 'Sub-Clients',
                        default => 'Everyone',
                    })
                    ->color(fn ($state) => match ($state) {
                        'resellers' => 'warning',
                        'direct_customers' => 'info',
                        default => 'primary',
                    }),
                TextColumn::make('type')
                    ->label('Theme')
                    ->badge(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('creator.name')
                    ->label('Creator')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('target_audience')
                    ->options([
                        'all' => 'Everyone',
                        'resellers' => 'Resellers',
                        'direct_customers' => 'Direct Clients',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    \Filament\Actions\Action::make('broadcast')
                        ->label('Broadcast Now')
                        ->icon(Tabler::Send)
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Broadcast Notice to Users?')
                        ->modalDescription('This will immediately send in-app bell notifications and emails to all target users.')
                        ->action(function (Notice $record) {
                            $count = $record->broadcastNotifications(true, true);
                            \Filament\Notifications\Notification::make()
                                ->title('Notice Broadcasted Successfully!')
                                ->body("Delivered to {$count} target accounts via in-app alerts and email.")
                                ->success()
                                ->send();
                        }),
                    EditAction::make(),
                    DeleteAction::make(),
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
}
