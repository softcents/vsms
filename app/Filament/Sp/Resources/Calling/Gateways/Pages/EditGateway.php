<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Gateways\Pages;

use App\Filament\Sp\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

final class EditGateway extends EditRecord
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
