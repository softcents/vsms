<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Gateways\Pages;

use App\Filament\Admin\Resources\Calling\Gateways\GatewayResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateGateway extends CreateRecord
{
    protected static string $resource = GatewayResource::class;
}
