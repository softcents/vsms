<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\SubResellers\Pages;

use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\Customers\Actions\TransferBalanceAction;
use App\Filament\Sp\Resources\SubResellers\SubResellerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewSubReseller extends ViewRecord
{
    protected static string $resource = SubResellerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImpersonateAction::make('/sp/sub-resellers'),
            ApprovalAction::getQuickApproveAction(),
            ApprovalAction::make(),
            TransferBalanceAction::make()->label('Recharge Reseller'),
            EditAction::make(),
        ];
    }
}
