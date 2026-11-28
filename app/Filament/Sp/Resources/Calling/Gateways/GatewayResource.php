<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Gateways;

use App\Filament\Sp\Resources\Calling\Gateways\Pages\CreateGateway;
use App\Filament\Sp\Resources\Calling\Gateways\Pages\EditGateway;
use App\Filament\Sp\Resources\Calling\Gateways\Pages\ListGateways;
use App\Filament\User\Resources\Calling\Gateways\Schemas\GatewayForm;
use App\Filament\User\Resources\Calling\Gateways\Tables\GatewaysTable;
use App\Models\Gateway;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class GatewayResource extends Resource
{
    protected static ?string $model = Gateway::class;

    protected static ?string $slug = 'gateways';

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?string $navigationLabel = 'SIP Gateways';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Router;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'SIP Gateway';

    protected static ?string $pluralModelLabel = 'SIP Gateways';

    public static function form(Schema $schema): Schema
    {
        return GatewayForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GatewaysTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGateways::route('/'),
            'create' => CreateGateway::route('/create'),
            'edit' => EditGateway::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }
}
