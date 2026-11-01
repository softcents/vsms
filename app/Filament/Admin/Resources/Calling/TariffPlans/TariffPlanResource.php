<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Calling\TariffPlans\Pages\CreateTariffPlan;
use App\Filament\Admin\Resources\Calling\TariffPlans\Pages\EditTariffPlan;
use App\Filament\Admin\Resources\Calling\TariffPlans\Pages\ListTariffPlans;
use App\Filament\Admin\Resources\Calling\TariffPlans\Schemas\TariffPlanForm;
use App\Filament\Admin\Resources\Calling\TariffPlans\Tables\TariffPlansTable;
use App\Models\TariffPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class TariffPlanResource extends Resource
{
    protected static ?string $model = TariffPlan::class;

    protected static ?string $navigationLabel = 'Tariff Plans';

    protected static string|BackedEnum|null $navigationIcon = Tabler::ReceiptTax;

    protected static string|null|UnitEnum $navigationGroup = AdminNavigationGroup::Users;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tariff Plan';

    protected static ?string $pluralModelLabel = 'Tariff Plans';

    public static function form(Schema $schema): Schema
    {
        return TariffPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TariffPlansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTariffPlans::route('/'),
            'create' => CreateTariffPlan::route('/create'),
            'edit' => EditTariffPlan::route('/{record}/edit'),
        ];
    }
}
