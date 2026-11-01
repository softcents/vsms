<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Pages;

use App\Filament\Admin\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateTariffPlan extends CreateRecord
{
    protected static string $resource = TariffPlanResource::class;
}
