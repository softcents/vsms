<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans\Pages;

use App\Filament\Sp\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListTariffPlans extends ListRecords
{
    protected static string $resource = TariffPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Create Tariff Plan'),
        ];
    }
}
