<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Pages;

use App\Filament\User\Resources\Calling\Gateways\GatewayResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditGateway extends EditRecord
{
    protected static string $resource = GatewayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['name'])) {
            $data['name'] = mb_strtolower(mb_trim((string) $data['name']));
        }
        if (isset($data['from_user'])) {
            $data['from_user'] = mb_trim((string) $data['from_user']);
        }

        return $data;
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
