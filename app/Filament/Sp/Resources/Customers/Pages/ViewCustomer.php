<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Pages;

use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\Customers\Actions\TransferBalanceAction;
use App\Filament\Sp\Resources\Customers\CustomerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImpersonateAction::make(),
            ApprovalAction::getQuickApproveAction(),
            ApprovalAction::make(),
            TransferBalanceAction::make(),
            EditAction::make(),
        ];
    }
}
