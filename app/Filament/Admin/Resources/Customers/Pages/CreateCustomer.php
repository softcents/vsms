<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Customers\Pages;

use App\Filament\Admin\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = $data['type'] ?? \App\Enums\UserType::User;
        $data['status'] = $data['status'] ?? \App\Enums\UserStatus::Approved;
        $data['auto_approve_audio'] = true;
        $data['auto_approve_campaigns'] = true;
        $data['audio_type'] = $data['audio_type'] ?? 'both';

        if (empty($data['tariff_plan_id'])) {
            $defaultPlan = \App\Models\TariffPlan::where('enabled', true)
                ->orderByDesc('is_default')
                ->first();

            if ($defaultPlan) {
                $data['tariff_plan_id'] = $defaultPlan->id;
                $data['pulse_rate'] = $data['pulse_rate'] ?? $defaultPlan->selling_rate;
                $data['pulse_duration'] = $data['pulse_duration'] ?? $defaultPlan->pulse_duration;
            }
        }

        return $data;
    }
}
