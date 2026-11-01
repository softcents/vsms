<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Pages;

use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\Customers\CustomerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImpersonateAction::make('/sp/customers'),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
