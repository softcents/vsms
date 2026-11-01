<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Pages;

use App\Filament\Admin\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\Tabler\Tabler;

final class ListTariffPlans extends ListRecords
{
    protected static string $resource = TariffPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create Tariff Plan')
                ->icon(Tabler::Plus),
        ];
    }
}
