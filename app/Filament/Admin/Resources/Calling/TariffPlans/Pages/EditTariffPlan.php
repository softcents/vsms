<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Pages;

use App\Filament\Admin\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

final class EditTariffPlan extends EditRecord
{
    protected static string $resource = TariffPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
