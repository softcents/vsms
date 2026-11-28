<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Gateways\Pages;

use App\Filament\Admin\Resources\Calling\Gateways\GatewayResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateGateway extends CreateRecord
{
    protected static string $resource = GatewayResource::class;

    protected function afterCreate(): void
    {
        /** @var \App\Models\Gateway $gateway */
        $gateway = $this->record;
        $gateway->syncToFreeSwitch();

        if (! empty($gateway->from_user)) {
            $caller = \App\Models\Caller::where('caller_number', mb_trim((string) $gateway->from_user))->first();
            if ($caller) {
                $caller->update([
                    'trunk_name' => $gateway->name,
                    'is_online' => $gateway->is_online,
                    'enabled' => true,
                ]);
            }
        }
    }
}
