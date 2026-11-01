<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers;

use App\Enums\UserNavigationGroup;
use App\Filament\User\Resources\Calling\Callers\Pages\CreateCaller;
use App\Filament\User\Resources\Calling\Callers\Pages\EditCaller;
use App\Filament\User\Resources\Calling\Callers\Pages\ListCallers;
use App\Filament\User\Resources\Calling\Callers\Pages\ViewCaller;
use App\Filament\User\Resources\Calling\Callers\Schemas\CallerForm;
use App\Filament\User\Resources\Calling\Callers\Tables\CallersTable;
use App\Models\Caller;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class CallerResource extends Resource
{
    protected static ?string $model = Caller::class;

    protected static ?string $navigationLabel = 'Caller IDs';

    protected static string|BackedEnum|null $navigationIcon = Tabler::IdBadge;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Sip;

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

    public static function getPages(): array
    {
        return [
            'index' => ListCallers::route('/'),
            'create' => CreateCaller::route('/create'),
            'view' => ViewCaller::route('/{record}'),
            'edit' => EditCaller::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('users', fn (Builder $q) => $q->where('users.id', auth()->id()));
    }
}
