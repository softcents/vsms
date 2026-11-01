<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Pages;

use App\Filament\User\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewGateway extends ViewRecord
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
