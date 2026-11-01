<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders;

use App\Enums\AdminNavigationGroup;
use App\Enums\UserType;
use App\Filament\Admin\Resources\ServiceProviders\Pages\CreateSp;
use App\Filament\Admin\Resources\ServiceProviders\Pages\EditSp;
use App\Filament\Admin\Resources\ServiceProviders\Pages\ListSps;
use App\Filament\Admin\Resources\ServiceProviders\Pages\ViewSp;
use App\Filament\Admin\Resources\ServiceProviders\Schemas\SpForm;
use App\Filament\Admin\Resources\ServiceProviders\Schemas\SpInfolist;
use App\Filament\Admin\Resources\ServiceProviders\Tables\SpsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class SpResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Resellers (SP & SSP)';

    protected static string|BackedEnum|null $navigationIcon = Tabler::BuildingStore;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Users;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Reseller';

    protected static ?string $pluralModelLabel = 'Resellers (SP & SSP)';

    public static function form(Schema $schema): Schema
    {
        return SpForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SpInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSps::route('/'),
            'create' => CreateSp::route('/create'),
            'view' => ViewSp::route('/{record}'),
            'edit' => EditSp::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('customers')
            ->whereIn('type', [UserType::Sp, UserType::Ssp]);
    }
}
