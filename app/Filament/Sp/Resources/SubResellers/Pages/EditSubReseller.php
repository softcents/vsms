<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\SubResellers\Pages;

use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\SubResellers\SubResellerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditSubReseller extends EditRecord
{
    protected static string $resource = SubResellerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImpersonateAction::make('/sp/sub-resellers'),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
