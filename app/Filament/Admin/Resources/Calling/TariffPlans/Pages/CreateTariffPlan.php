<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Pages;

use App\Filament\Admin\Resources\Calling\TariffPlans\TariffPlanResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateTariffPlan extends CreateRecord
{
    protected static string $resource = TariffPlanResource::class;

    protected function afterCreate(): void
    {
        $selectedIds = (array) ($this->data['assigned_users'] ?? []);
        if (! empty($selectedIds)) {
            \App\Models\User::whereIn('id', $selectedIds)
                ->update([
                    'tariff_plan_id' => $this->record->id,
                    'pulse_rate' => $this->record->selling_rate,
                    'pulse_duration' => $this->record->pulse_duration,
                ]);
        }
    }
}
