<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans;

use App\Filament\Sp\Resources\Calling\TariffPlans\Pages\CreateTariffPlan;
use App\Filament\Sp\Resources\Calling\TariffPlans\Pages\EditTariffPlan;
use App\Filament\Sp\Resources\Calling\TariffPlans\Pages\ListTariffPlans;
use App\Filament\Sp\Resources\Calling\TariffPlans\Schemas\TariffPlanForm;
use App\Filament\Sp\Resources\Calling\TariffPlans\Tables\TariffPlansTable;
use App\Models\TariffPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class TariffPlanResource extends Resource
{
    protected static ?string $model = TariffPlan::class;

    protected static ?string $navigationLabel = 'Tariff & Rate Plans';

    protected static string|BackedEnum|null $navigationIcon = Tabler::ReceiptTax;

    protected static string|UnitEnum|null $navigationGroup = 'Users & Resellers';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Tariff Plan';

    protected static ?string $pluralModelLabel = 'Tariff Plans';

    public static function getEloquentQuery(): Builder
    {
        $spId = Auth::id();

        return parent::getEloquentQuery()
            ->where(function (Builder $query) use ($spId) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $spId);
            });
    }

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
