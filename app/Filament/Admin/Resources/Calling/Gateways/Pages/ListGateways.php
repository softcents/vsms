<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Gateways\Pages;

use App\Filament\Admin\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListGateways extends ListRecords
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('New SIP Gateway'),
        ];
    }
}
