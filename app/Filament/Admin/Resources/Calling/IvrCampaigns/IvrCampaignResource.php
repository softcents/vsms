<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\IvrCampaigns;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Calling\IvrCampaigns\Pages\ListIvrCampaigns;
use App\Filament\Admin\Resources\Calling\IvrCampaigns\Pages\ViewIvrCampaign;
use App\Filament\Admin\Resources\Calling\IvrCampaigns\RelationManagers\CallsRelationManager;
use App\Filament\Admin\Resources\Calling\IvrCampaigns\Schemas\IvrCampaignInfolist;
use App\Filament\Admin\Resources\Calling\IvrCampaigns\Tables\IvrCampaignsTable;
use App\Models\IvrCampaign;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class IvrCampaignResource extends Resource
{
    protected static ?string $model = IvrCampaign::class;

    protected static string|BackedEnum|null $navigationIcon = Tabler::PhoneCalling;

    protected static string|null|UnitEnum $navigationGroup = AdminNavigationGroup::Calling;

    protected static ?string $navigationLabel = 'IVR Campaigns';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function infolist(Schema $schema): Schema
    {
        return IvrCampaignInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IvrCampaignsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CallsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIvrCampaigns::route('/'),
            'view' => ViewIvrCampaign::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes();
    }
}
