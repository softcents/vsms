<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\IvrCampaigns;

use App\Enums\UserNavigationGroup;
use App\Filament\User\Resources\Calling\IvrCampaigns\Pages\CreateIvrCampaign;
use App\Filament\User\Resources\Calling\IvrCampaigns\Pages\ListIvrCampaigns;
use App\Filament\User\Resources\Calling\IvrCampaigns\Pages\ViewIvrCampaign;
use App\Filament\User\Resources\Calling\IvrCampaigns\Schemas\IvrCampaignForm;
use App\Filament\User\Resources\Calling\IvrCampaigns\Schemas\IvrCampaignInfolist;
use App\Filament\User\Resources\Calling\IvrCampaigns\Tables\IvrCampaignsTable;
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

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Calling;

    protected static ?string $navigationLabel = 'Interactive IVR';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return IvrCampaignForm::configure($schema);
    }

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
            RelationManagers\CallsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIvrCampaigns::route('/'),
            'create' => CreateIvrCampaign::route('/create'),
            'view' => ViewIvrCampaign::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
