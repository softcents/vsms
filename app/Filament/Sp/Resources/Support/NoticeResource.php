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
                    ->description('Notices published here are displayed on your clients dashboard and notice board.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Notice Title / Headline')
                            ->placeholder('e.g. Bkash Wallet Update / Holiday Support Notice')
                            ->required()
                            ->maxLength(255),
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
