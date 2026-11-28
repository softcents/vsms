<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\Gateways\Pages;

use App\Filament\Admin\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

final class EditGateway extends EditRecord
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        /** @var \App\Models\Gateway $gateway */
        $gateway = $this->record;
        $gateway->syncToFreeSwitch();

        if (! empty($gateway->from_user)) {
            \App\Models\Caller::where('caller_number', mb_trim((string) $gateway->from_user))
                ->orWhereRaw('LOWER(trunk_name) = ?', [mb_strtolower((string) $gateway->name)])
                ->update([
                    'trunk_name' => $gateway->name,
                    'caller_number' => mb_trim((string) $gateway->from_user),
                    'is_online' => $gateway->is_online,
                    'last_synced_at' => now(),
                ]);
        }
    }
}
