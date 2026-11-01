<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Campaigns;

use App\Models\Campaign;
use App\Models\Scopes\OwnedByAuthUser;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

use UnitEnum;

final class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static ?string $navigationLabel = 'Customer Campaigns';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Speakerphone;

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?int $navigationSort = 1;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('user.username')
                    ->label('Customer (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->description(fn ($record) => ($record->user?->name ?? '') . ' • #' . $record->user_id)
                    ->searchable(['username', 'name', 'id'])
                    ->sortable(),
                TextColumn::make('title')->label('Campaign Title')->searchable()->sortable(),
                TextColumn::make('calls_count')->counts('calls')->label('Total Calls')->badge(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('scheduled_at')->label('Scheduled At')->dateTime()->sortable(),
                TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCampaigns::route('/'),
            'view' => Pages\ViewCampaign::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $customerIds = auth()->user()->customers()->pluck('id');

        return parent::getEloquentQuery()
            ->withoutGlobalScope(OwnedByAuthUser::class)
            ->whereIn('user_id', $customerIds);
    }
}
