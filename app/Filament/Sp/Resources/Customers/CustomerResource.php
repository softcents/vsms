<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers;

use App\Enums\UserType;
use App\Filament\Sp\Resources\Customers\Pages\CreateCustomer;
use App\Filament\Sp\Resources\Customers\Pages\EditCustomer;
use App\Filament\Sp\Resources\Customers\Pages\ListCustomers;
use App\Filament\Sp\Resources\Customers\Pages\ViewCustomer;
use App\Filament\Sp\Resources\Customers\Schemas\CustomerForm;
use App\Filament\Sp\Resources\Customers\Schemas\CustomerInfolist;
use App\Filament\Sp\Resources\Customers\Tables\CustomersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use LaraZeus\Tabler\Tabler;

final class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Users & Resellers';

    protected static ?string $navigationLabel = 'My Customers';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Users;

    protected static ?string $modelLabel = 'Customer';

    protected static ?string $pluralModelLabel = 'Customers';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $pendingCount = self::getEloquentQuery()
            ->where('status', \App\Enums\UserStatus::Pending)
            ->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Customers waiting for your approval';
    }

    public static function form(Schema $schema): Schema
    {
        return CustomerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CustomerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomers::route('/'),
            'create' => CreateCustomer::route('/create'),
            'view' => ViewCustomer::route('/{record}'),
            'edit' => EditCustomer::route('/{record}/edit'),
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
            ->where('parent_id', auth()->id())
            ->whereIn('type', [UserType::User, UserType::Ssp, UserType::Sp]);
    }
}
