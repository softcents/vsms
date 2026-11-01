<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support;

use App\Filament\User\Resources\Support\Pages\ListNotices;
use App\Filament\User\Resources\Support\Pages\ViewNotice;
use App\Models\Notice;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static ?string $navigationLabel = 'Notice Board';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Speakerphone;

    protected static string|UnitEnum|null $navigationGroup = \App\Enums\UserNavigationGroup::Support;

    protected static ?int $navigationSort = 2;

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Announcement')
                    ->schema([
                        TextEntry::make('title')
                            ->label('Headline')
                            ->weight('bold')
                            ->size('lg'),
                        TextEntry::make('type')
                            ->label('Notice Type')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'danger' => 'danger',
                                'warning' => 'warning',
                                'success' => 'success',
                                default => 'info',
                            }),
                        TextEntry::make('creator.name')
                            ->label('Published By')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('created_at')
                            ->label('Date')
                            ->dateTime('d M Y, h:i A'),
                        TextEntry::make('content')
                            ->label('Details')
                            ->columnSpanFull()
                            ->markdown(),
                    ])
                    ->columns(4),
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
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'danger' => 'danger',
                        'warning' => 'warning',
                        'success' => 'success',
                        default => 'info',
                    }),
                TextColumn::make('creator.name')
                    ->label('From')
                    ->badge()
                    ->formatStateUsing(function ($state, Notice $record) {
                        if ($record->creator?->isSp()) {
                            return 'Your Service Provider';
                        }
                        return 'System Operations';
                    })
                    ->color('primary'),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label('Read Full Notice'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNotices::route('/'),
            'view' => ViewNotice::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        return parent::getEloquentQuery()
            ->active()
            ->forUser($user);
    }
}
