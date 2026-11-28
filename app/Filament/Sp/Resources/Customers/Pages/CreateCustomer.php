<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Pages;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Sp\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $sp = auth()->user();
        $data['parent_id'] = $sp?->id;
        $data['type'] = $data['type'] ?? UserType::User;
        $data['status'] = $data['status'] ?? UserStatus::Approved;
        $data['auto_approve_audio'] = true;
        $data['auto_approve_campaigns'] = true;
        $data['audio_type'] = $data['audio_type'] ?? 'both';

        if (empty($data['tariff_plan_id']) && $sp) {
            $defaultPlan = \App\Models\TariffPlan::where('enabled', true)
                ->where(fn ($q) => $q->where('user_id', $sp->id)->orWhereNull('user_id'))
                ->orderByRaw('user_id IS NOT NULL DESC')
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
