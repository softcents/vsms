<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\KycApprovals\Pages;

use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\KycApprovals\KycApprovalResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewKycApproval extends ViewRecord
{
    protected static string $resource = KycApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImpersonateAction::make('/sp/kyc-approvals'),
            ApprovalAction::getQuickApproveAction(),
            ApprovalAction::make(),
            EditAction::make(),
        ];
    }
}
