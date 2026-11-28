<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\KycApprovals;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Sp\Resources\Customers\Pages\EditCustomer;
use App\Filament\Sp\Resources\Customers\Schemas\CustomerForm;
use App\Filament\Sp\Resources\KycApprovals\Pages\ListKycApprovals;
use App\Filament\Sp\Resources\KycApprovals\Pages\ViewKycApproval;
use App\Filament\Sp\Resources\KycApprovals\Schemas\KycInfolist;
use App\Filament\Sp\Resources\KycApprovals\Tables\KycApprovalsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class KycApprovalResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'kyc-approvals';

    protected static string|UnitEnum|null $navigationGroup = 'Users & Resellers';

    protected static ?string $navigationLabel = 'KYC Approvals';

    protected static string|BackedEnum|null $navigationIcon = Tabler::ShieldCheck;

    protected static ?string $modelLabel = 'KYC Verification';

    protected static ?string $pluralModelLabel = 'KYC Approvals';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $pendingCount = self::getEloquentQuery()
            ->where('status', UserStatus::Pending)
            ->count();

        return $pendingCount > 0 ? (string) $pendingCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Customers waiting for your KYC verification';
    }

    public static function form(Schema $schema): Schema
    {
        return CustomerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KycInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KycApprovalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKycApprovals::route('/'),
            'view' => ViewKycApproval::route('/{record}'),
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
