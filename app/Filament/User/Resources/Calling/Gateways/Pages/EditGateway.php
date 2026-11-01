<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Pages;

use App\Filament\User\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditGateway extends EditRecord
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
