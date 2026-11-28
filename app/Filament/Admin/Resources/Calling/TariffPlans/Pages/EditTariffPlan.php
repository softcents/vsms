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

    protected function afterSave(): void
    {
        $selectedIds = (array) ($this->data['assigned_users'] ?? []);

        // Unassign users who were removed from this plan
        \App\Models\User::where('tariff_plan_id', $this->record->id)
            ->whereNotIn('id', $selectedIds)
            ->update(['tariff_plan_id' => null]);

        // Assign users to this plan and sync their pulse rates & duration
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
