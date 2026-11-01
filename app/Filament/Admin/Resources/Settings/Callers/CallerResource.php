<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Callers;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Settings\Callers\Pages\CreateCaller;
use App\Filament\Admin\Resources\Settings\Callers\Pages\EditCaller;
use App\Filament\Admin\Resources\Settings\Callers\Pages\ListCallers;
use App\Filament\Admin\Resources\Settings\Callers\Schemas\CallerForm;
use App\Filament\Admin\Resources\Settings\Callers\Tables\CallersTable;
use App\Models\Caller;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class CallerResource extends Resource
{
    protected static ?string $model = Caller::class;

    protected static ?string $navigationLabel = 'Caller IDs';

    protected static string|BackedEnum|null $navigationIcon = Tabler::IdBadge;

    protected static string|null|UnitEnum $navigationGroup = AdminNavigationGroup::Telephony;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'caller_number';

    protected static ?string $modelLabel = 'Caller ID';

    protected static ?string $pluralModelLabel = 'Caller IDs';

    public static function form(Schema $schema): Schema
    {
        return CallerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallersTable::configure($table);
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
            'index' => ListCallers::route('/'),
            'create' => CreateCaller::route('/create'),
            'edit' => EditCaller::route('/{record}/edit'),
        ];
    }
}
