<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans\Pages;

use App\Filament\Sp\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

final class CreateTariffPlan extends CreateRecord
{
    protected static string $resource = TariffPlanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $data['purchase_rate'] = (float) (Auth::user()->pulse_rate ?? 0.10);
        $data['is_default'] = false;

        return $data;
    }
}
